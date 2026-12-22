<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin('login.php');

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Fetch cart items & calculate total
$cart_items = [];
$total = 0;

$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$types = str_repeat('i', count($ids));

$stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->bind_param($types, ...$ids);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $pid = (int)$row['id'];
    $qty = $_SESSION['cart'][$pid];
    $subtotal = $row['price'] * $qty;
    $total += $subtotal;
    $row['qty'] = $qty;
    $row['subtotal'] = $subtotal;
    $cart_items[] = $row;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($address === '' || $phone === '') {
        $error = "Please provide your delivery address and phone number.";
    } else {
        // Save order in database
        $user_id = (int)$_SESSION['user_id'];
        $status = 'Pending';

        $order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)");
        $order_stmt->bind_param("ids", $user_id, $total, $status);

        if ($order_stmt->execute()) {
            $order_id = $conn->insert_id;

            // Insert order items & reduce stock
            $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

            foreach ($cart_items as $item) {
                $pid = (int)$item['id'];
                $qty = (int)$item['qty'];
                $price = (float)$item['price'];

                $item_stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
                $item_stmt->execute();

                $stock_stmt->bind_param("iii", $qty, $pid, $qty);
                $stock_stmt->execute();
            }

            // Clear cart session
            unset($_SESSION['cart']);
            header("Location: orders.php?success=1");
            exit();
        } else {
            $error = "Could not place your order. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Checkout</h1>
        <p>Cash on Delivery &mdash; Fast and safe local delivery.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <div class="details-grid">
            <div class="form-card">
                <h2 style="margin-bottom:18px;">Delivery Information</h2>
                <form method="POST" action="checkout.php">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" value="<?php echo e($_SESSION['user_name']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" placeholder="0555 123 456" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Full Delivery Address</label>
                        <textarea id="address" name="address" rows="3" placeholder="Street, City, Wilaya..." required></textarea>
                    </div>

                    <p style="font-size:0.88rem; color:#666; margin-bottom:16px;">
                        Payment Method: <strong>Cash on Delivery</strong> (No online payment required).
                    </p>

                    <button type="submit" class="btn btn-primary" style="width:100%;">Place Order (<?php echo number_format($total, 2); ?> DA)</button>
                </form>
            </div>

            <div class="form-card">
                <h2 style="margin-bottom:18px;">Order Summary</h2>
                <?php foreach ($cart_items as $item): ?>
                    <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #ece0e4;">
                        <span><?php echo e($item['name']); ?> &times; <?php echo (int)$item['qty']; ?></span>
                        <strong><?php echo number_format($item['subtotal'], 2); ?> DA</strong>
                    </div>
                <?php endforeach; ?>
                <div style="display:flex; justify-content:space-between; padding-top:16px; font-size:1.2rem;">
                    <strong>Total:</strong>
                    <strong style="color:#d48fa4;"><?php echo number_format($total, 2); ?> DA</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
