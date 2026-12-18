<?php

function uploadProductImage(array $file, string $uploadDir, ?string $oldImage = null): array
{
    if (!isset($file['error']) \vert{}\vert{}$file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => null, 'filename' => $oldImage];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Failed to upload product image.', 'filename' => $oldImage];
    }

    $maxSize = 2 * 1024 * 1024;
    if (($file['size'] ?? 0) >$maxSize) {
        return ['error' => 'Image size must not exceed 2 MB.', 'filename' => $oldImage];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);$mimeType = finfo_file($finfo,$file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedMime[$mimeType])) {
        return ['error' => 'Unsupported image format (allowed: JPG, PNG, WEBP).', 'filename' => $oldImage];
    }

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = $allowedMime[$mimeType];
    $newFilename = 'prod_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $destination = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($file['tmp_name'],$destination)) {
        return ['error' => 'Could not save product image.', 'filename' => $oldImage];
    }

    if ($oldImage) {$oldPath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . basename($oldImage);
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return ['error' => null, 'filename' => $newFilename];
}

function validateProductData(PDO $pdo, array$data, array $file, ?string $existingImage = null): array
{
    $errors = [];
    $name = trim($data['name'] ?? '');
    $description = trim($data['description'] ?? '');
    $priceRaw =$data['price'] ?? '';
    $categoryId = filter_var($data['category_id'] ?? null, FILTER_VALIDATE_INT);
    $stock = filter_var($data['stock'] ?? null, FILTER_VALIDATE_INT);

    if ($name === '') {$errors[] = 'Product name is required.';
    } elseif (mb_strlen($name) > 150) {$errors[] = 'Product name must not exceed 150 characters.';
    }

    if ($description === '') {$errors[] = 'Product description is required.';
    }

    if (!is_numeric($priceRaw) || (float) $priceRaw <= 0) {$errors[] = 'Price must be a number greater than 0.';
    }
    $price = round((float)$priceRaw, 2);

    if ($categoryId === false || $categoryId <= 0) {$errors[] = 'Please select a valid category.';
    } else {
        $stmt =$pdo->prepare('SELECT id FROM categories WHERE id = :id');
        $stmt->execute([':id' =>$categoryId]);
        if (!$stmt->fetchColumn()) {$errors[] = 'Selected category does not exist.';
        }
    }

    if ($stock === false || $stock < 0) {$errors[] = 'Stock must be 0 or greater.';
    }

    $uploadDir = dirname(__DIR__, 2) . '/images/products';
    $imageResult = uploadProductImage($file, $uploadDir,$existingImage);
    if ($imageResult['error'] !== null) {
        $errors[] =$imageResult['error'];
    }

    return [
        'errors' => $errors,
        'clean'  => [
            'name'        => $name,
            'description' => $description,
            'price'       => $price,
            'image'       => $imageResult['filename'],
            'category_id' => $categoryId ?: null,
            'stock'       => $stock !== false ? $stock : 0,
        ],
    ];
}

function getAllProducts(PDO $pdo): array
{
    $sql = 'SELECT p.id, p.name, p.description, p.price, p.image, p.category_id, p.stock, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.id DESC';
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById(PDO $pdo, int$id): ?array
{
    $stmt =$pdo->prepare(
        'SELECT id, name, description, price, image, category_id, stock FROM products WHERE id = :id'
    );
    $stmt->execute([':id' =>$id]);
    $product =$stmt->fetch(PDO::FETCH_ASSOC);
    return $product ?: null;
}

function createProduct(PDO $pdo, array$cleanData): bool
{
    $stmt =$pdo->prepare(
        'INSERT INTO products (name, description, price, image, category_id, stock)
         VALUES (:name, :description, :price, :image, :category_id, :stock)'
    );
    return $stmt->execute([
        ':name'        => $cleanData['name'],
        ':description' => $cleanData['description'],
        ':price'       => $cleanData['price'],
        ':image'       => $cleanData['image'],
        ':category_id' => $cleanData['category_id'],
        ':stock'       => $cleanData['stock'],
    ]);
}

function updateProduct(PDO $pdo, int $id, array$cleanData): bool
{
    $stmt =$pdo->prepare(
        'UPDATE products
         SET name = :name, description = :description, price = :price,
             image = :image, category_id = :category_id, stock = :stock
         WHERE id = :id'
    );
    return $stmt->execute([
        ':id'          => $id,
        ':name'        => $cleanData['name'],
        ':description' => $cleanData['description'],
        ':price'       => $cleanData['price'],
        ':image'       => $cleanData['image'],
        ':category_id' => $cleanData['category_id'],
        ':stock'       => $cleanData['stock'],
    ]);
}

function deleteProduct(PDO $pdo, int$id): bool
{
    $product = getProductById($pdo,$id);
    if (!$product) {
        return false;
    }

    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');$deleted = $stmt->execute([':id' =>$id]);

    if ($deleted && !empty($product['image'])) {
        $imgPath = dirname(__DIR__, 2) . '/images/products/' . basename($product['image']);
        if (is_file($imgPath)) {
            @unlink($imgPath);
        }
    }

    return $deleted;
}
