<?php
include 'db.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Products - Glow Beauty</title>

    <style>
        body {
            background-color: #F8DDE5;
            font-family: Arial;
            text-align: center;
        }

        h1 {
            color: #9B526B;
            margin-top: 30px;
        }

        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px;
        }

        .product {
            background: white;
            width: 220px;
            padding: 20px;
            border-radius: 15px;
        }

        .product img {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .price {
            color: #D16B91;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h1>Our Beauty Products</h1>

<div class="container">

<?php
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
?>

    <div class="product">

        
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>

        <p><?php echo htmlspecialchars($row['description']); ?></p>

        <p class="price">
            <?php echo htmlspecialchars($row['price']); ?> DA
        </p>

        <p>Stock: <?php echo htmlspecialchars($row['stock']); ?></p>

    </div>

<?php
    }

} else {
    echo "No products available.";
}
?>

</div>

</body>
</html>