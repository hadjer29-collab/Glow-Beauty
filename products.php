<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Retrieve filter parameters
$search = trim($_GET['search'] ?? '');
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : 0;
$sort = $_GET['sort'] ?? 'newest';

// Build dynamic prepared statement
$sql = "SELECT p.*, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND p.name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if ($category_id > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

if ($max_price > 0) {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

if ($sort === 'price_asc') {
    $sql .= " ORDER BY p.price ASC";
} elseif ($sort === 'price_desc') {
    $sql .= " ORDER BY p.price DESC";
} else {
    $sql .= " ORDER BY p.id DESC";
}

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Fetch categories for dropdown filter
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Our Products</h1>
        <p>Browse our full collection of makeup, skincare, brushes, and perfumes.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Search, Filter & Sort Bar -->
        <form method="GET" action="products.php" class="filter-bar">
            <input type="text" name="search" placeholder="Search by product name..." value="<?php echo e($search); ?>">

            <select name="category">
                <option value="0">All Categories</option>
                <?php while ($c = $categories->fetch_assoc()): ?>
                    <option value="<?php echo (int)$c['id']; ?>" <?php echo $category_id === (int)$c['id'] ? 'selected' : ''; ?>>
                        <?php echo e($c['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="number" name="max_price" placeholder="Max Price (DA)" min="0" step="100" value="<?php echo $max_price > 0 ? e($max_price) : ''; ?>">

            <select name="sort">
                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <!-- Product Grid -->
        <?php if ($result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <img src="images/products/<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">
                        </div>
                        <div class="product-body">
                            <span class="product-category-label"><?php echo e($product['category_name']); ?></span>
                            <h3><?php echo e($product['name']); ?></h3>
                            <p class="product-desc"><?php echo e(substr($product['description'], 0, 75)); ?>...</p>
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
        <?php else: ?>
            <div class="alert alert-info" style="text-align:center;">
                No products found matching your search criteria. <a href="products.php" style="text-decoration:underline; font-weight:600;">Reset filters</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
