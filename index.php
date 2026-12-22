<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Fetch 4 featured products
$featured_sql = "SELECT p.*, c.name AS category_name 
                 FROM products p 
                 JOIN categories c ON p.category_id = c.id 
                 ORDER BY p.id ASC LIMIT 4";
$featured_result = $conn->query($featured_sql);

// Fetch popular categories (limit 4 for homepage)
$cat_sql = "SELECT * FROM categories ORDER BY id ASC LIMIT 4";
$cat_result = $conn->query($cat_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLOW BEAUTY - Your Beauty, Your Glow!</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Promotional Hero Slider (3 Slides, Auto-changes every 4s) -->
<section class="hero-slider">
    <div class="slide slide-1 active">
        <div class="slide-content">
            <div class="slide-text">
                <span class="slide-tag">New Collection 2026</span>
                <h1>Your Beauty, Your Glow!</h1>
                <p>Discover elegant, cruelty-free cosmetics and skincare crafted to highlight your natural radiance every day.</p>
                <a href="products.php" class="btn btn-primary">Shop Now</a>
            </div>
            <div class="slide-image">
                <img src="images/products/foundation.svg" alt="Silk Glow Liquid Foundation">
            </div>
        </div>
    </div>

    <div class="slide slide-2">
        <div class="slide-content">
            <div class="slide-text">
                <span class="slide-tag">Limited Offer - 20% Off</span>
                <h1>Velvet Lips &amp; Rose Eyes</h1>
                <p>Upgrade your makeup routine with our bestselling satin lipsticks and rose gold eyeshadow palettes.</p>
                <a href="categories.php" class="btn btn-primary">Explore Categories</a>
            </div>
            <div class="slide-image">
                <img src="images/products/lipstick.svg" alt="Satin Velvet Lipstick">
            </div>
        </div>
    </div>

    <div class="slide slide-3">
        <div class="slide-content">
            <div class="slide-text">
                <span class="slide-tag">Skincare Essentials</span>
                <h1>Radiant Skin Starts Here</h1>
                <p>Hydrating serums and soothing rose moisturizers designed for a fresh, luminous, healthy complexion.</p>
                <a href="products.php?category=4" class="btn btn-primary">Shop Skincare</a>
            </div>
            <div class="slide-image">
                <img src="images/products/serum.svg" alt="Vitamin C Glow Serum">
            </div>
        </div>
    </div>

    <button class="slider-arrow slider-prev" id="sliderPrev" aria-label="Previous slide">&#10094;</button>
    <button class="slider-arrow slider-next" id="sliderNext" aria-label="Next slide">&#10095;</button>

    <div class="slider-dots">
        <span class="dot active" aria-label="Slide 1"></span>
        <span class="dot" aria-label="Slide 2"></span>
        <span class="dot" aria-label="Slide 3"></span>
    </div>
</section>

<!-- Popular Categories -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Popular Categories</h2>
            <p>Explore our curated beauty collections tailored to every step of your routine.</p>
        </div>

        <div class="category-grid">
            <?php while ($cat = $cat_result->fetch_assoc()): ?>
                <a href="products.php?category=<?php echo (int)$cat['id']; ?>" class="category-card">
                    <img src="images/categories/cat-<?php echo (int)$cat['id']; ?>.svg" alt="<?php echo e($cat['name']); ?>">
                    <div class="category-card-body">
                        <h3><?php echo e($cat['name']); ?></h3>
                        <p><?php echo e(substr($cat['description'], 0, 75)); ?>...</p>
                        <span class="btn btn-outline-sm">View Products</span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Customer favorites loved for their quality, elegance, and lasting finish.</p>
        </div>

        <div class="product-grid">
            <?php while ($product = $featured_result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="images/products/<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">
                    </div>
                    <div class="product-body">
                        <span class="product-category-label"><?php echo e($product['category_name']); ?></span>
                        <h3><?php echo e($product['name']); ?></h3>
                        <p class="product-desc"><?php echo e(substr($product['description'], 0, 70)); ?>...</p>
                        <div class="product-price"><?php echo number_format($product['price'], 2); ?> DA</div>
                        <div class="product-actions">
                            <a href="product-details.php?id=<?php echo (int)$product['id']; ?>" class="btn btn-outline">View Details</a>
                            <form action="cart.php" method="POST" style="flex:1;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary" style="width:100%;">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div style="text-align:center; margin-top:34px;">
            <a href="products.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Special Offers Section -->
<section class="section">
    <div class="container">
        <div class="offer-banner">
            <div>
                <h2>Special Beauty Offer</h2>
                <p>Get free delivery on all orders over <strong>5,000 DA</strong> across Algeria. Treat yourself to your favorite glow essentials today!</p>
            </div>
            <a href="products.php" class="btn btn-primary" style="background:#333333;">Shop Now</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="js/products.js"></script>
</body>
</html>
