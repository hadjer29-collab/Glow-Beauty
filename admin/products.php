<?php
$is_admin = true;
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once 'includes/products-functions.php';
require_once 'includes/categories-functions.php';
requireAdmin('../login.php');

$msg = '';
$edit_product = null;

if (isset($_GET['edit'])) {
    $edit_product = getProductById($conn, (int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'update') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $image = trim($_POST['image'] ?? 'default.svg') ?: 'default.svg';
        $category_id = (int)($_POST['category_id'] ?? 1);
        $stock = (int)($_POST['stock'] ?? 0);

        if ($action === 'add') {
            addProduct($conn, $name, $description, $price, $image, $category_id, $stock);
            $msg = "Product added successfully!";
        } else {
            $id = (int)$_POST['id'];
            updateProduct($conn, $id, $name, $description, $price, $image, $category_id, $stock);
            $msg = "Product updated successfully!";
            $edit_product = null;
        }
    } elseif ($action === 'delete') {
        deleteProduct($conn, (int)$_POST['id']);
        $msg = "Product deleted successfully!";
    }
}

$products = getAllProducts($conn);
$categories = getAllCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Manage Products</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-nav">
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
            <a href="products.php" class="btn btn-primary">Manage Products</a>
            <a href="categories.php" class="btn btn-outline">Manage Categories</a>
            <a href="orders.php" class="btn btn-outline">Manage Orders</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?php echo e($msg); ?></div>
        <?php endif; ?>

        <div class="form-card" style="margin-bottom:32px;">
            <h2 style="margin-bottom:16px;"><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
            <form method="POST" action="products.php">
                <input type="hidden" name="action" value="<?php echo $edit_product ? 'update' : 'add'; ?>">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="id" value="<?php echo (int)$edit_product['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" value="<?php echo e($edit_product['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="2" required><?php echo e($edit_product['description'] ?? ''); ?></textarea>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px;">
                    <div class="form-group">
                        <label>Price (DA)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo e($edit_product['price'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?php echo e($edit_product['stock'] ?? 10); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Image Filename</label>
                        <input type="text" name="image" value="<?php echo e($edit_product['image'] ?? 'default.svg'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <?php while ($c = $categories->fetch_assoc()): ?>
                                <option value="<?php echo (int)$c['id']; ?>" <?php echo isset($edit_product['category_id']) && (int)$edit_product['category_id'] === (int)$c['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($c['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_product ? 'Update Product' : 'Add Product'; ?></button>
                <?php if ($edit_product): ?>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$p['id']; ?></td>
                            <td><strong><?php echo e($p['name']); ?></strong></td>
                            <td><?php echo e($p['category_name']); ?></td>
                            <td><?php echo number_format($p['price'], 2); ?> DA</td>
                            <td><?php echo (int)$p['stock']; ?></td>
                            <td style="display:flex; gap:8px;">
                                <a href="products.php?edit=<?php echo (int)$p['id']; ?>" class="btn btn-outline-sm">Edit</a>
                                <form method="POST" action="products.php">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                    <button type="submit" class="btn-danger-sm confirm-delete" data-confirm="Delete this product?">Delete</button>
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
