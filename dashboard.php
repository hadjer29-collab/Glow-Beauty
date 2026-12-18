<?php
require_once  '../includes/auth.php';

// Only admins can access this page
requireAdmin();

$adminName = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Glow Beauty</title>

    <style>
        body {
            font-family: Arial;
            background-color: #FFF8FA;
            text-align: center;
            margin: 0;
        }

        header {
            background-color: #E8AFC0;
            padding: 25px;
            color: #292329;
        }

        .container {
            padding: 30px;
        }

        .card {
            display: inline-block;
            background: white;
            padding: 25px;
            margin: 15px;
            width: 200px;
            border-radius: 15px;
        }

        a {
            color: #9B526B;
            text-decoration: none;
            font-weight: bold;
        }

        .logout {
            display: inline-block;
            background: #E8AFC0;
            padding: 12px 25px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Glow Beauty - Admin Dashboard</h1>
    <h3>Welcome, <?php echo htmlspecialchars($adminName); ?></h3>
</header>

<div class="container">

    <h2>Management Panel</h2>

    <div class="card">
        <h3>Products</h3>
        <p>Manage beauty products</p>
        <a href="products.php">Manage Products</a>
    </div>

    <div class="card">
        <h3>Categories</h3>
        <p>Manage categories</p>
        <a href="categories.php">Manage Categories</a>
    </div>

    <div class="card">
        <h3>Orders</h3>
        <p>View customer orders</p>
        <a href="orders.php">Manage Orders</a>
    </div>

    <br><br>

    <a class="logout" href="../logout.php">
        Logout
    </a>

</div>

</body>
</html>