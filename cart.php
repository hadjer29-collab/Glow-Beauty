<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions (add, update, remove)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    if ($action === 'add' && $product_id > 0) {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
        header("Location: cart.php");
        exit();
    }

    if ($action === 'update' && isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $pid => $qty) {
            $pid = (int)$pid;
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $qty;
            }
        }
        header("Location: cart.php");
        exit();
    }

    if ($action === 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
        header("Location: cart.php");
        exit();
    }
}

// Load cart product details from MySQL
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review your selected beauty items before checkout.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($cart_items)): ?>
            <form method="POST" action="cart.php">
                <input type="hidden" name="action" value="update">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td style="display:flex; align-items:center; gap:12px;">
                                        <img src="images/products/<?php echo e($item['image']); ?>" alt="" style="width:55px; height:55px; object-fit:contain; background:#FCEEF3; border-radius:8px; padding:4px;">
                                        <a href="product-details.php?id=<?php echo (int)$item['id']; ?>" style="font-weight:600;"><?php echo e($item['name']); ?></a>
                                    </td>
                                    <td><?php echo number_format($item['price'], 2); ?> DA</td>
                                    <td>
                                        <input type="number" name="quantities[<?php echo (int)$item['id']; ?>]" value="<?php echo (int)$item['qty']; ?>" min="1" max="<?php echo (int)$item['stock']; ?>" class="qty-input">
                                    </td>
                                    <td><strong><?php echo number_format($item['subtotal'], 2); ?> DA</strong></td>
                                    <td>
                                        <button type="submit" name="action" value="remove" formaction="cart.php" onclick="this.form.product_id.value='<?php echo (int)$item['id']; ?>'" class="btn-danger-sm confirm-delete" data-confirm="Remove this item from cart?">Remove</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="product_id" value="0">

                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-top:26px;">
                    <button type="submit" name="action" value="update" class="btn btn-outline">Update Quantities</button>
                    <div style="text-align:right;">
                        <p style="font-size:1.3rem; margin-bottom:12px;">Total: <strong style="color:#d48fa4;"><?php echo number_format($total, 2); ?> DA</strong></p>
                        <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-info" style="text-align:center;">
                Your shopping cart is currently empty. <a href="products.php" style="text-decoration:underline; font-weight:600;">Start shopping now!</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
