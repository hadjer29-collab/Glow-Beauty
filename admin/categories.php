<?php
$is_admin = true;
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once 'includes/categories-functions.php';
requireAdmin('../login.php');

$msg = '';
$edit_cat = null;

if (isset($_GET['edit'])) {
    $edit_cat = getCategoryById($conn, (int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        addCategory($conn, trim($_POST['name']), trim($_POST['description']));
        $msg = "Category added successfully!";
    } elseif ($action === 'update') {
        updateCategory($conn, (int)$_POST['id'], trim($_POST['name']), trim($_POST['description']));
        $msg = "Category updated successfully!";
        $edit_cat = null;
    } elseif ($action === 'delete') {
        deleteCategory($conn, (int)$_POST['id']);
        $msg = "Category deleted successfully!";
    }
}

$categories = getAllCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Manage Categories</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-nav">
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
            <a href="products.php" class="btn btn-outline">Manage Products</a>
            <a href="categories.php" class="btn btn-primary">Manage Categories</a>
            <a href="orders.php" class="btn btn-outline">Manage Orders</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?php echo e($msg); ?></div>
        <?php endif; ?>

        <div class="form-card" style="margin-bottom:32px;">
            <h2 style="margin-bottom:16px;"><?php echo $edit_cat ? 'Edit Category' : 'Add New Category'; ?></h2>
            <form method="POST" action="categories.php">
                <input type="hidden" name="action" value="<?php echo $edit_cat ? 'update' : 'add'; ?>">
                <?php if ($edit_cat): ?>
                    <input type="hidden" name="id" value="<?php echo (int)$edit_cat['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="name" value="<?php echo e($edit_cat['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="2" required><?php echo e($edit_cat['description'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo $edit_cat ? 'Update Category' : 'Add Category'; ?></button>
                <?php if ($edit_cat): ?>
                    <a href="categories.php" class="btn btn-outline">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$c['id']; ?></td>
                            <td><strong><?php echo e($c['name']); ?></strong></td>
                            <td><?php echo e($c['description']); ?></td>
                            <td style="display:flex; gap:8px;">
                                <a href="categories.php?edit=<?php echo (int)$c['id']; ?>" class="btn btn-outline-sm">Edit</a>
                                <form method="POST" action="categories.php">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                                    <button type="submit" class="btn-danger-sm confirm-delete" data-confirm="Delete this category?">Delete</button>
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
