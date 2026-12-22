<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin('login.php');

$user_id = (int)$_SESSION['user_id'];

// Fetch only the logged-in user's orders (protection against unauthorized access)
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>My Orders</h1>
        <p>Track your order history and current status.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Your order has been placed successfully! Thank you for shopping with Glow Beauty.</div>
        <?php endif; ?>

        <?php if ($orders->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <?php
                            $oid = (int)$order['id'];
                            $item_stmt = $conn->prepare("SELECT oi.quantity, oi.price, p.name 
                                                         FROM order_items oi 
                                                         JOIN products p ON oi.product_id = p.id 
                                                         WHERE oi.order_id = ?");
                            $item_stmt->bind_param("i", $oid);
                            $item_stmt->execute();
                            $items_res = $item_stmt->get_result();
                            ?>
                            <tr>
                                <td><strong>#<?php echo $oid; ?></strong></td>
                                <td><?php echo e(date('Y-m-d H:i', strtotime($order['created_at']))); ?></td>
                                <td>
                                    <?php while ($it = $items_res->fetch_assoc()): ?>
                                        <div><?php echo e($it['name']); ?> &times; <?php echo (int)$it['quantity']; ?></div>
                                    <?php endwhile; ?>
                                </td>
                                <td><strong><?php echo number_format($order['total_price'], 2); ?> DA</strong></td>
                                <td><span class="status-badge status-<?php echo e($order['status']); ?>"><?php echo e($order['status']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info" style="text-align:center;">
                You haven't placed any orders yet. <a href="products.php" style="text-decoration:underline; font-weight:600;">Explore our products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
