<?php
$is_admin = true;
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin('../login.php');

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $oid = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $oid);
        $stmt->execute();
        $msg = "Order #$oid status updated to $status.";
    }
}

$orders = $conn->query("SELECT o.*, u.name AS customer_name, u.email AS customer_email 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Manage Orders</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-nav">
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
            <a href="products.php" class="btn btn-outline">Manage Products</a>
            <a href="categories.php" class="btn btn-outline">Manage Categories</a>
            <a href="orders.php" class="btn btn-primary">Manage Orders</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?php echo e($msg); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($o = $orders->fetch_assoc()): ?>
                        <?php
                        $oid = (int)$o['id'];
                        $item_res = $conn->query("SELECT oi.quantity, p.name 
                                                  FROM order_items oi 
                                                  JOIN products p ON oi.product_id = p.id 
                                                  WHERE oi.order_id = $oid");
                        ?>
                        <tr>
                            <td><strong>#<?php echo $oid; ?></strong></td>
                            <td>
                                <?php echo e($o['customer_name']); ?><br>
                                <small style="color:#666;"><?php echo e($o['customer_email']); ?></small>
                            </td>
                            <td><?php echo e(date('Y-m-d', strtotime($o['created_at']))); ?></td>
                            <td>
                                <?php while ($it = $item_res->fetch_assoc()): ?>
                                    <div><?php echo e($it['name']); ?> &times; <?php echo (int)$it['quantity']; ?></div>
                                <?php endwhile; ?>
                            </td>
                            <td><strong><?php echo number_format($o['total_price'], 2); ?> DA</strong></td>
                            <td><span class="status-badge status-<?php echo e($o['status']); ?>"><?php echo e($o['status']); ?></span></td>
                            <td>
                                <form method="POST" action="orders.php" style="display:flex; gap:6px;">
                                    <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
                                    <select name="status" style="padding:5px; border-radius:6px; border:1px solid #ccc;">
                                        <?php foreach (['Pending','Processing','Shipped','Delivered','Cancelled'] as $st): ?>
                                            <option value="<?php echo $st; ?>" <?php echo $o['status'] === $st ? 'selected' : ''; ?>><?php echo $st; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>
