<?php
/**
 * Admin Product CRUD Helper Functions
 */

function getAllProducts($conn) {
    $sql = "SELECT p.*, c.name AS category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC";
    return $conn->query($sql);
}

function addProduct($conn, $name, $description, $price, $image, $category_id, $stock) {
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category_id, stock) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsii", $name, $description, $price, $image, $category_id, $stock);
    return $stmt->execute();
}

function updateProduct($conn, $id, $name, $description, $price, $image, $category_id, $stock) {
    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category_id=?, stock=? WHERE id=?");
    $stmt->bind_param("ssdsiii", $name, $description, $price, $image, $category_id, $stock, $id);
    return $stmt->execute();
}

function deleteProduct($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function getProductById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>
