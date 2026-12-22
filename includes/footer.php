<?php
$base_path = isset($is_admin) && $is_admin ? '../' : '';
?>
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h3 class="footer-logo">GLOW BEAUTY</h3>
            <p class="footer-slogan">Your Beauty, Your Glow!</p>
            <p>Your trusted online destination for modern, elegant, and affordable cosmetics, skincare, and fragrances.</p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?php echo $base_path; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base_path; ?>about.php">About Us</a></li>
                <li><a href="<?php echo $base_path; ?>products.php">Products</a></li>
                <li><a href="<?php echo $base_path; ?>categories.php">Categories</a></li>
                <li><a href="<?php echo $base_path; ?>contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Information</h4>
            <ul>
                <li>&#128205; Algiers, Algeria</li>
                <li>&#128222; +213 (0) 555 123 456</li>
                <li>&#9993; support@glowbeauty.com</li>
                <li>&#128336; Sun - Thu: 9:00 AM - 6:00 PM</li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Follow Us</h4>
            <div class="social-links">
                <a href="#" aria-label="Instagram" title="Instagram">&#128247; Instagram</a>
                <a href="#" aria-label="Facebook" title="Facebook">&#128172; Facebook</a>
                <a href="#" aria-label="TikTok" title="TikTok">&#127925; TikTok</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> GLOW BEAUTY. All Rights Reserved. | University Web Development Project</p>
    </div>
</footer>
<script src="<?php echo $base_path; ?>js/cart.js"></script>
