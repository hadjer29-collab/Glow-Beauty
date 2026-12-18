<?php
// GLOW BEAUTY - Student 3: Admin Orders

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error.");
}

// Only admin can access this page
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

function gb_admin_orders_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$allowed_statuses = [
    'Pending',
    'Processing',
    'Shipped',
    'Delivered',
    'Cancelled'
];

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die("Invalid security token.");
    }

    $order_id = filter_input(
        INPUT_POST,
        'order_id',
        FILTER_VALIDATE_INT
    );

    $status = $_POST['status'] ?? '';

    if (!$order_id || $order_id < 1) {
        $message = "Invalid order number.";
    } elseif (!in_array($status, $allowed_statuses, true)) {
        $message = "Invalid order status.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE orders
             SET status = ?
             WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $order_id);

        if ($stmt->execute()) {
            $message = "Order status updated successfully.";
        } else {
            $message = "Could not update order status.";
        }

        $stmt->close();
    }
}

// Get all orders and customer information
$result = $conn->query(
    "SELECT orders.id,
            orders.user_id,
            orders.total_price,
            orders.status,
            orders.created_at,
            users.name,
            users.email
     FROM orders
     INNER JOIN users ON users.id = orders.user_id
     ORDER BY orders.created_at DESC"
);

if (!$result) {
    die("Could not load orders. Check your database tables.");
}

$orders = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Glow Beauty</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff7fa;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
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

        .order {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        select, button {
            padding: 9px;
            border-radius: 5px;
        }

        button {
            background: #c45b83;
            color: white;
            border: none;
            cursor: pointer;
        }

        .item-list {
            padding-left: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Manage Customer Orders</h1>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?= gb_admin_orders_escape($message) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>

        <p>No orders found.</p>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <section class="order">

                <h2>Order #<?= (int)$order['id'] ?></h2>

                <p>
                    Customer:
                    <?= gb_admin_orders_escape($order['name']) ?>
                </p>

                <p>
                    Email:
                    <?= gb_admin_orders_escape($order['email']) ?>
                </p>
                <p>
                    Date:
                    <?= gb_admin_orders_escape($order['created_at']) ?>
                </p>

                <p>
                    Total:
                    <?= number_format((float)$order['total_price'], 2) ?>
                </p>

                <p>
                    Current status:
                    <strong>
                        <?= gb_admin_orders_escape($order['status']) ?>
                    </strong>
                </p>

                <h3>Ordered Products</h3>

                <ul class="item-list">

                    <?php
                    $order_id = (int)$order['id'];

                    $items_stmt = $conn->prepare(
                        "SELECT products.name,
                                order_items.quantity,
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
                            <?= gb_admin_orders_escape($item['name']) ?>
                            — Quantity: <?= (int)$item['quantity'] ?>
                            — Price:
                            <?= number_format((float)$item['price'], 2) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

                <form method="POST" action="orders.php">

                    <input type="hidden" name="csrf_token"
                           value="<?= gb_admin_orders_escape($_SESSION['csrf_token']) ?>">

                    <input type="hidden" name="order_id"
                           value="<?= (int)$order['id'] ?>">

                    <label for="status-<?= (int)$order['id'] ?>">
                        Change status:
                    </label>

                    <select
                        name="status"
                        id="status-<?= (int)$order['id'] ?>"
                        required
                    >

                        <?php foreach ($allowed_statuses as $status): ?>

                            <option
                                value="<?= gb_admin_orders_escape($status) ?>"
                                <?= $order['status'] === $status ? 'selected' : '' ?>
                            >
                                <?= gb_admin_orders_escape($status) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button type="submit">Update Status</button>

                </form>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>