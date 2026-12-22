<?php
require_once __DIR__ . '/auth.php';
$current_page = basename($_SERVER['PHP_SELF']);
$base_path = isset($is_admin) && $is_admin ? '../' : '';
?>
<header class="navbar">
    <div class="container nav-container">
        <a href="<?php echo $base_path; ?>index.php" class="logo">
            <img src="<?php echo $base_path; ?>images/logo/logo.svg" alt="Glow Beauty Logo" class="logo-img">
            <span>GLOW BEAUTY</span>
        </a>

        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation">
            &#9776;
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="<?php echo $base_path; ?>index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="<?php echo $base_path; ?>about.php" class="<?php echo $current_page === 'about.php' ? 'active' : ''; ?>">About</a>
            <a href="<?php echo $base_path; ?>products.php" class="<?php echo $current_page === 'products.php' ? 'active' : ''; ?>">Products</a>
            <a href="<?php echo $base_path; ?>categories.php" class="<?php echo $current_page === 'categories.php' ? 'active' : ''; ?>">Categories</a>
            <a href="<?php echo $base_path; ?>contact.php" class="<?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">Contact</a>

            <div class="nav-actions">
                <a href="<?php echo $base_path; ?>cart.php" class="cart-link <?php echo $current_page === 'cart.php' ? 'active' : ''; ?>" title="Shopping Cart">
                    &#128722; <span class="cart-badge" id="cartBadge"><?php echo getCartCount(); ?></span>
                </a>

                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?php echo $base_path; ?>admin/dashboard.php" class="btn btn-outline-sm">Admin</a>
                    <?php endif; ?>
                    <a href="<?php echo $base_path; ?>orders.php" class="btn btn-outline-sm <?php echo $current_page === 'orders.php' ? 'active' : ''; ?>">My Orders</a>
                    <a href="<?php echo $base_path; ?>logout.php" class="btn btn-primary-sm">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $base_path; ?>login.php" class="btn btn-outline-sm">Login</a>
                    <a href="<?php echo $base_path; ?>register.php" class="btn btn-primary-sm">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
