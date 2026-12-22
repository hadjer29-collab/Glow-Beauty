<?php
$is_admin = true;
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin('../login.php');

$total_products = $conn->query("SELECT COUNT(*) AS cnt FROM products")->fetch_assoc()['cnt'];
$total_categories = $conn->query("SELECT COUNT(*) AS cnt FROM categories")->fetch_assoc()['cnt'];
$total_customers = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE role = 'customer'")->fetch_assoc()['cnt'];
$total_orders = $conn->query("SELECT COUNT(*) AS cnt FROM orders")->fetch_assoc()['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GLOW BEAUTY</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo e($_SESSION['user_name']); ?>! Manage your store efficiently.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-nav">
            <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <a href="products.php" class="btn btn-outline">Manage Products</a>
            <a href="categories.php" class="btn btn-outline">Manage Categories</a>
            <a href="orders.php" class="btn btn-outline">Manage Orders</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Products</h3>
                <div class="stat-number"><?php echo (int)$total_products; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Categories</h3>
                <div class="stat-number"><?php echo (int)$total_categories; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Customers</h3>
                <div class="stat-number"><?php echo (int)$total_customers; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="stat-number"><?php echo (int)$total_orders; ?></div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>
