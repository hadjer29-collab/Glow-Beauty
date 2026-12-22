<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT p.*, c.name AS category_name 
                        FROM products p 
                        JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($product['name']); ?> - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="section">
    <div class="container">
        <p style="margin-bottom:20px; font-size:0.9rem; color:#666;">
            <a href="products.php" style="color:#d48fa4;">&larr; Back to Products</a>
        </p>

        <div class="details-grid">
            <div class="details-image">
                <img src="images/products/<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">
            </div>

            <div class="details-info">
                <span class="product-category-label"><?php echo e($product['category_name']); ?></span>
                <h1><?php echo e($product['name']); ?></h1>
                <div class="details-price"><?php echo number_format($product['price'], 2); ?> DA</div>

                <?php if ($product['stock'] > 0): ?>
                    <span class="stock-badge in-stock">In Stock (<?php echo (int)$product['stock']; ?> available)</span>
                <?php else: ?>
                    <span class="stock-badge out-stock">Out of Stock</span>
                <?php endif; ?>

                <p style="color:#555; line-height:1.7; margin-bottom:20px;">
                    <?php echo nl2br(e($product['description'])); ?>
                </p>

                <?php if ($product['stock'] > 0): ?>
                    <form action="cart.php" method="POST" class="qty-form">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <label for="quantity" style="font-weight:600;">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" class="qty-input" value="1" min="1" max="<?php echo (int)$product['stock']; ?>">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
