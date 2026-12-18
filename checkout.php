<?php
// GLOW BEAUTY - Student 3: Checkout

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__. '/config/database.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error.");
}

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

function gb_checkout_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Place order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die("Invalid security token.");
    }

    $user_id = (int)$_SESSION['user_id'];
    $cart = $_SESSION['cart'];

    try {
        $conn->begin_transaction();

        $total_price = 0;
        $products = [];

        // Check every product and its stock
        foreach ($cart as $product_id => $quantity) {

            $product_id = (int)$product_id;
            $quantity = (int)$quantity;

            if ($product_id < 1 || $quantity < 1) {
                throw new Exception("Invalid cart information.");
            }

            $stmt = $conn->prepare(
                "SELECT id, name, price, stock
                 FROM products
                 WHERE id = ?
                 FOR UPDATE"
            );

            $stmt->bind_param("i", $product_id);
            $stmt->execute();

            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            if (!$product) {
                throw new Exception("A product in your cart no longer exists.");
            }

            if ($quantity > (int)$product['stock']) {
                throw new Exception(
                    "Not enough stock for " . $product['name']
                );
            }

            $product['quantity'] = $quantity;
            $products[] = $product;

            $total_price += (float)$product['price'] * $quantity;
        }

        if (empty($products)) {
            throw new Exception("Your cart is empty.");
        }

        // Create order
        $status = "Pending";

        $stmt = $conn->prepare(
            "INSERT INTO orders (user_id, total_price, status)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("ids", $user_id, $total_price, $status);
        $stmt->execute();

        $order_id = $conn->insert_id;
        $stmt->close();

        // Insert order items and update stock
        foreach ($products as $product) {

            $product_id = (int)$product['id'];
            $quantity = (int)$product['quantity'];
            $price = (float)$product['price'];

            $stmt = $conn->prepare(
                "INSERT INTO order_items
                 (order_id, product_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iiid",
                $order_id,
                $product_id,
                $quantity,
                $price
            );

            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "UPDATE products
                 SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );

            $stmt->bind_param(
                "iii",
                $quantity,
                $product_id,
                $quantity
            );

            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                $stmt->close();
                throw new Exception("Could not update product stock.");
            }

            $stmt->close();
        }

        $conn->commit();

        // Empty cart after successful order
        $_SESSION['cart'] = [];

        header("Location: orders.php?success=1&order_id=" . $order_id);
        exit;

    } catch (Throwable $e) {$conn->rollback();
        $message = $e->getMessage();
    }
}

// Display checkout summary
$total_price = 0;
$checkout_items = [];

foreach ($_SESSION['cart'] as $product_id => $quantity) {

    $product_id = (int)$product_id;
    $quantity = (int)$quantity;

    $stmt = $conn->prepare(
        "SELECT id, name, price, stock
         FROM products
         WHERE id = ?"
    );

    $stmt->bind_param("i", $product_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if (!$product || $quantity < 1 || $quantity > (int)$product['stock']) {
        $message = "One or more products are unavailable. Please check your cart.";
        continue;
    }

    $product['quantity'] = $quantity;
    $product['subtotal'] = (float)$product['price'] * $quantity;

    $total_price += $product['subtotal'];
    $checkout_items[] = $product;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Glow Beauty</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fa;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #c45b83;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin: 20px 0;
        }

        button, a {
            display: inline-block;
            background: #c45b83;
            color: white;
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .message {
            background: #fce4ec;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Checkout</h1>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= gb_checkout_escape($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($checkout_items)): ?>

        <h3>Order Summary</h3>

        <?php foreach ($checkout_items as $item): ?>

            <div class="item">
                <span>
                    <?= gb_checkout_escape($item['name']) ?>
                    × <?= (int)$item['quantity'] ?>
                </span>

                <span>
                    <?= number_format((float)$item['subtotal'], 2) ?>
                </span>
            </div>

        <?php endforeach; ?>

        <div class="total">
            Total: <?= number_format($total_price, 2) ?>
        </div>

        <form method="POST" action="checkout.php">
            <input type="hidden" name="csrf_token"
                   value="<?= gb_checkout_escape($_SESSION['csrf_token']) ?>">

            <button type="submit">Confirm Order</button>
            <a href="cart.php">Back to Cart</a>
        </form>

    <?php else: ?>

        <p>Your cart is empty or contains unavailable products.</p>
        <a href="cart.php">Return to Cart</a>

    <?php endif; ?>

</div>

</body>
</html>