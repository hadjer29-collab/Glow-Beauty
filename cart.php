<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error. Check config/database.php");
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

function gb_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Get one product from database
function gb_get_product($conn, $product_id) {
    $stmt = $conn->prepare(
        "SELECT id, name, price, image, stock
         FROM products
         WHERE id = ?"
    );

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $product_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    $stmt->close();

    return $product ?: null;
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die("Invalid security token. Please refresh the page.");
    }

    $action = $_POST['action'] ?? '';
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if (!in_array($action, ['add', 'update', 'remove'], true)) {
        $message = "Invalid action.";
    } elseif (!$product_id || $product_id < 1) {
        $message = "Invalid product.";
    } else {

        $product = gb_get_product($conn, $product_id);

        if ($action === 'remove') {

            unset($_SESSION['cart'][$product_id]);
            $message = "Product removed from cart.";

        } elseif (!$product) {

            $message = "Product not found.";

        } elseif ($action === 'add') {

            $quantity = filter_input(
                INPUT_POST,
                'quantity',
                FILTER_VALIDATE_INT
            );

            $quantity = ($quantity && $quantity > 0) ? $quantity : 1;

            $current_quantity = (int)($_SESSION['cart'][$product_id] ?? 0);
            $new_quantity = $current_quantity + $quantity;

            if ((int)$product['stock'] < 1) {
                $message = "This product is out of stock.";
            } elseif ($new_quantity > (int)$product['stock']) {
                $message = "The available stock is only " .
                           (int)$product['stock'] . ".";
            } else {
                $_SESSION['cart'][$product_id] = $new_quantity;
                $message = "Product added to cart successfully.";
            }

        } elseif ($action === 'update') {

            $quantity = filter_input(
                INPUT_POST,
                'quantity',
                FILTER_VALIDATE_INT
            );

            if (!$quantity || $quantity < 1) {
                $message = "Please enter a valid quantity.";
            } elseif ($quantity > (int)$product['stock']) {
                $message = "The available stock is only " .
                           (int)$product['stock'] . ".";
            } else {
                $_SESSION['cart'][$product_id] = $quantity;
                $message = "Cart updated successfully.";
            }
        }
    }
}

// Load cart products from database
$cart_items = [];
$total_price = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {

    $id = (int)$id;
    $quantity = (int)$quantity;

    if ($id < 1 || $quantity < 1) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $product = gb_get_product($conn, $id);

    if (!$product) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    if ($quantity > (int)$product['stock']) {
        $quantity = (int)$product['stock'];

        if ($quantity < 1) {
            unset($_SESSION['cart'][$id]);
            continue;
        }

        $_SESSION['cart'][$id] = $quantity;
    }
    $product['quantity'] = $quantity;
    $product['subtotal'] = (float)$product['price'] * $quantity;

    $total_price += $product['subtotal'];
    $cart_items[] = $product;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Glow Beauty</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fa;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #c45b83;
        }

        .message {
            background: #fce4ec;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid #eee;
            padding: 18px 0;
            flex-wrap: wrap;
        }

        .cart-item img {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border-radius: 8px;
        }

        .details {
            flex: 1;
            min-width: 130px;
        }

        input[type="number"] {
            width: 65px;
            padding: 8px;
        }

        button, .checkout-link, .back-link {
            display: inline-block;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            background: #c45b83;
            color: white;
        }

        .remove-button {
            background: #777;
        }

        .total {
            text-align: right;
            font-size: 21px;
            font-weight: bold;
            margin-top: 20px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            padding: 35px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Shopping Cart</h1>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= gb_escape($message) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cart_items)): ?>

        <div class="empty">
            <p>Your shopping cart is empty.</p>
            <a class="back-link" href="products.php">Continue Shopping</a>
        </div>

    <?php else: ?>

        <?php foreach ($cart_items as $product): ?>

            <div class="cart-item">

                <?php
                $image_name = basename((string)$product['image']);
                $image_path = 'images/products/' . $image_name;
                ?>

                <img
                    src="<?= gb_escape($image_path) ?>"
                    alt="<?= gb_escape($product['name']) ?>"
                >

                <div class="details">
                    <h3><?= gb_escape($product['name']) ?></h3>

                    <p>
                        Price:
                        <?= number_format((float)$product['price'], 2) ?>
                    </p>

                    <p>
                        Subtotal:
                        <?= number_format((float)$product['subtotal'], 2) ?>
                    </p>
                </div>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="csrf_token"
                           value="<?= gb_escape($_SESSION['csrf_token']) ?>">

                    <input type="hidden" name="action" value="update">

                    <input type="hidden" name="product_id"
                           value="<?= (int)$product['id'] ?>">
  <input type="number" name="quantity"
                           value="<?= (int)$product['quantity'] ?>"
                           min="1"
                           max="<?= (int)$product['stock'] ?>"
                           required>

                    <button type="submit">Update</button>
                </form>

                <form method="POST" action="cart.php" class="remove-form">
                    <input type="hidden" name="csrf_token"
                           value="<?= gb_escape($_SESSION['csrf_token']) ?>">

                    <input type="hidden" name="action" value="remove">

                    <input type="hidden" name="product_id"
                           value="<?= (int)$product['id'] ?>">

                    <button type="submit" class="remove-button">
                        Remove
                    </button>
                </form>

            </div>

        <?php endforeach; ?>

        <div class="total">
            Total:
            <?= number_format($total_price, 2) ?>
        </div>

        <div class="actions">
            <a class="back-link" href="products.php">
                Continue Shopping
            </a>

            <a class="checkout-link" href="checkout.php">
                Proceed to Checkout
            </a>
        </div>

    <?php endif; ?>

</div>

<script src="js/cart.js"></script>

</body>
</html>                         