<?php

function validateCategoryData(array $data): array
{
    $errors = [];
    $name = trim($data['name'] ?? '');
    $description = trim($data['description'] ?? '');

    if ($name === '') {$errors[] = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {$errors[] = 'Category name must not exceed 100 characters.';
    }

    if (mb_strlen($description) > 500) {$errors[] = 'Category description must not exceed 500 characters.';
    }

    return [
        'errors' => $errors,
        'clean'  => [
            'name'        => $name,
            'description' => $description,
        ],
    ];
}

function getAllCategories(PDO $pdo): array
{
    $stmt =$pdo->query('SELECT id, name, description FROM categories ORDER BY id DESC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCategoryById(PDO $pdo, int$id): ?array
{
    $stmt =$pdo->prepare('SELECT id, name, description FROM categories WHERE id = :id');
    $stmt->execute([':id' =>$id]);
    $category =$stmt->fetch(PDO::FETCH_ASSOC);
    return $category ?: null;
}

function createCategory(PDO $pdo, array$cleanData): bool
{
    $stmt =$pdo->prepare(
        'INSERT INTO categories (name, description) VALUES (:name, :description)'
    );
    return $stmt->execute([
        ':name'        => $cleanData['name'],
        ':description' => $cleanData['description'],
    ]);
}

function updateCategory(PDO $pdo, int $id, array$cleanData): bool
{
    $stmt =$pdo->prepare(
        'UPDATE categories SET name = :name, description = :description WHERE id = :id'
    );
    return $stmt->execute([
        ':id'          => $id,
        ':name'        => $cleanData['name'],
        ':description' => $cleanData['description'],
    ]);
}

function deleteCategory(PDO $pdo, int$id): bool
{
    $stmt =$pdo->prepare('DELETE FROM categories WHERE id = :id');
    return $stmt->execute([':id' =>$id]);
}
