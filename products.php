<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/categories-functions.php';
require_once __DIR__ . '/includes/products-functions.php';

// require_once __DIR__ . '/../includes/auth.php';
// requireAdmin();

$errors = [];
$success = '';$editingProduct = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action =$_POST['action'] ?? '';

    if ($action === 'save') {$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $existingProduct =$id ? getProductById($pdo,$id) : null;
        $existingImage =$existingProduct['image'] ?? null;

        $validation = validateProductData($pdo,$_POST, $_FILES['image'] ?? [],$existingImage);
        $errors =$validation['errors'];

        if (empty($errors)) {
            if ($id &&$existingProduct) {
                if (updateProduct($pdo,$id, $validation['clean'])) {$success = 'Product updated successfully.';
                } else {
                    $errors[] = 'Failed to update product.';
                }
            } else {
                if (createProduct($pdo, $validation['clean'])) {$success = 'Product created successfully.';
                } else {
                    $errors[] = 'Failed to create product.';
                }
            }
        }
    } elseif ($action === 'delete') {$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id && deleteProduct($pdo, $id)) {$success = 'Product deleted successfully.';
        } else {
            $errors[] = 'Failed to delete product.';
        }
    }
}

if (isset($_GET['edit'])) {$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
    if ($editId) {$editingProduct = getProductById($pdo,$editId);
    }
}

$categories = getAllCategories($pdo);
$products = getAllProducts($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - GLOW BEAUTY</title>
</head>
<body>
    <h1>Manage Products</h1>

    <?php if ($success): ?>
        <p style="color: green;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as$error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <h2><?= $editingProduct ? 'Edit Product' : 'Add Product' ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save">
        <?php if ($editingProduct): ?>
            <input type="hidden" name="id" value="<?= (int) $editingProduct['id'] ?>">
        <?php endif; ?>

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" required value="<?= htmlspecialchars($editingProduct['name'] ?? '') ?>">
        </div>

        <div>
            <label>Category:</label><br>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as$cat): ?>
                    <?php $selected = ((int) ($editingProduct['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : ''; ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Price:</label><br>
            <input type="number" step="0.01" min="0.01" name="price" required value="<?= htmlspecialchars((string) ($editingProduct['price'] ?? '')) ?>">
        </div>

        <div>
            <label>Stock:</label><br>
            <input type="number" min="0" name="stock" required value="<?= htmlspecialchars((string) ($editingProduct['stock'] ?? '0')) ?>">
        </div>

        <div>
            <label>Description:</label><br>
            <textarea name="description" rows="3" required><?= htmlspecialchars($editingProduct['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label>Image:</label><br>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($editingProduct['image'])): ?>
                <br><img src="../images/products/<?= htmlspecialchars($editingProduct['image']) ?>" alt="" width="80">
            <?php endif; ?>
        </div>

        <br>
        <button type="submit"><?= $editingProduct ? 'Save Changes' : 'Add Product' ?></button>
        <?php if ($editingProduct): ?>
            <a href="products.php">Cancel</a>
        <?php endif; ?>
    </form>

    <hr>

    <h2>Products List</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as$prod): ?>
                <tr>
                    <td><?= (int) $prod['id'] ?></td>
                    <td>
                        <?php if (!empty($prod['image'])): ?>
                            <img src="../images/products/<?= htmlspecialchars($prod['image']) ?>" alt="" width="60">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($prod['name']) ?></td>
                    <td><?= htmlspecialchars($prod['category_name'] ?? 'Uncategorized') ?></td>
                    <td><?= htmlspecialchars((string) $prod['price']) ?></td>
                    <td><?= (int) $prod['stock'] ?></td>
                    <td>
                        <a href="products.php?edit=<?= (int) $prod['id'] ?>">Edit</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $prod['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>