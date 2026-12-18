<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/categories-functions.php';

// require_once __DIR__ . '/../includes/auth.php';
// requireAdmin();

$errors = [];
$success = '';$editingCategory = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action =$_POST['action'] ?? '';

    if ($action === 'save') {$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $validation = validateCategoryData($_POST);
        $errors =$validation['errors'];

        if (empty($errors)) {
            if ($id) {
                if (updateCategory($pdo,$id, $validation['clean'])) {$success = 'Category updated successfully.';
                } else {
                    $errors[] = 'Failed to update category.';
                }
            } else {
                if (createCategory($pdo, $validation['clean'])) {$success = 'Category created successfully.';
                } else {
                    $errors[] = 'Failed to create category.';
                }
            }
        }
    } elseif ($action === 'delete') {$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id && deleteCategory($pdo, $id)) {$success = 'Category deleted successfully.';
        } else {
            $errors[] = 'Failed to delete category.';
        }
    }
}

if (isset($_GET['edit'])) {$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
    if ($editId) {$editingCategory = getCategoryById($pdo,$editId);
    }
}

$categories = getAllCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - GLOW BEAUTY</title>
</head>
<body>
    <h1>Manage Categories</h1>

    <?php if ($success): ?>
        <p style="color: green;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as$error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <h2><?= $editingCategory ? 'Edit Category' : 'Add Category' ?></h2>
    <form method="POST">
        <input type="hidden" name="action" value="save">
        <?php if ($editingCategory): ?>
            <input type="hidden" name="id" value="<?= (int) $editingCategory['id'] ?>">
        <?php endif; ?>

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" required value="<?= htmlspecialchars($editingCategory['name'] ?? '') ?>">
        </div>

        <div>
            <label>Description:</label><br>
            <textarea name="description" rows="3"><?= htmlspecialchars($editingCategory['description'] ?? '') ?></textarea>
        </div>

        <br>
        <button type="submit"><?= $editingCategory ? 'Save Changes' : 'Add Category' ?></button>
        <?php if ($editingCategory): ?>
            <a href="categories.php">Cancel</a>
        <?php endif; ?>
    </form>

    <hr>

    <h2>Categories List</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as$cat): ?>
                <tr>
                    <td><?= (int) $cat['id'] ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                    <td>
                        <a href="categories.php?edit=<?= (int) $cat['id'] ?>">Edit</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>