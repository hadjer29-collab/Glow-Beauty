<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$result = $conn->query("SELECT c.*, COUNT(p.id) AS product_count 
                        FROM categories c 
                        LEFT JOIN products p ON c.id = p.category_id 
                        GROUP BY c.id 
                        ORDER BY c.id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Shop by Category</h1>
        <p>Find exactly what your beauty routine needs.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="category-grid">
            <?php while ($cat = $result->fetch_assoc()): ?>
                <a href="products.php?category=<?php echo (int)$cat['id']; ?>" class="category-card">
                    <img src="images/categories/cat-<?php echo (int)$cat['id']; ?>.svg" alt="<?php echo e($cat['name']); ?>">
                    <div class="category-card-body">
                        <h3><?php echo e($cat['name']); ?></h3>
                        <p><?php echo e($cat['description']); ?></p>
                        <span class="btn btn-outline-sm"><?php echo (int)$cat['product_count']; ?> Products</span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
