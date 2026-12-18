<?php
// GLOW BEAUTY - Student 3: Customer Orders

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error.");
}

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

function gb_orders_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Get customer orders
$stmt = $conn->prepare(
    "SELECT id, total_price, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Glow Beauty</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fa;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #c45b83;
        }

        .success {
            background: #e8f5e9;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .order {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .items {
            list-style: none;
            padding: 0;
        }

        .items li {
            padding: 9px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .status {
            color: #c45b83;
            font-weight: bold;
        }

        .total {
            text-align: right;
            font-weight: bold;
        }

        a {
            display: inline-block;
            background: #c45b83;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Orders</h1>

    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="success">
            Your order has been placed successfully.
            <?php if (isset($_GET['order_id'])): ?>
                Order number: #<?= (int)$_GET['order_id'] ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>

        <div class="empty">
            <p>You have not placed any orders yet.</p>
            <a href="products.php">Browse Products</a>
        </div>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <section class="order">

                <h2>Order #<?= (int)$order['id'] ?></h2>

                <p>
                    Date:
                    <?= gb_orders_escape($order['created_at']) ?>
                </p>

                <p>
                    Status:
                    <span class="status">
                        <?= gb_orders_escape($order['status']) ?>
                    </span>
                </p>

                <h3>Products</h3>

                <ul class="items">

                    <?php
                    $order_id = (int)$order['id'];

                    $items_stmt = $conn->prepare(
                        "SELECT products.name,order_items.quantity,
                                order_items.price
                         FROM order_items
                         INNER JOIN products
                            ON products.id = order_items.product_id
                         WHERE order_items.order_id = ?"
                    );

                    $items_stmt->bind_param("i", $order_id);
                    $items_stmt->execute();

                    $items_result = $items_stmt->get_result();
                    $items = $items_result->fetch_all(MYSQLI_ASSOC);

                    $items_stmt->close();
                    ?>

                    <?php foreach ($items as $item): ?>

                        <li>
                            <span>
                                <?= gb_orders_escape($item['name']) ?>
                                × <?= (int)$item['quantity'] ?>
                            </span>

                            <span>
                                <?= number_format(
                                    (float)$item['price'] * (int)$item['quantity'],
                                    2
                                ) ?>
                            </span>
                        </li>

                    <?php endforeach; ?>

                </ul>

                <p class="total">
                    Total:
                    <?= number_format((float)$order['total_price'], 2) ?>
                </p>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="products.php">Continue Shopping</a>

</div>

</body>
</html>