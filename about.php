<?php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - GLOW BEAUTY</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-banner">
    <div class="container">
        <h1>About Glow Beauty</h1>
        <p>Your Beauty, Your Glow!</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="details-grid" style="align-items:center;">
            <div class="details-image">
                <img src="images/products/perfume.svg" alt="Glow Beauty Elegance">
            </div>
            <div>
                <h2 style="font-size:1.9rem; margin-bottom:14px;">Our Story</h2>
                <p style="margin-bottom:14px; color:#555;">
                    Founded as a passion project for modern beauty lovers, <strong>GLOW BEAUTY</strong> began with a simple idea: every person deserves access to elegant, safe, and high-quality cosmetics without compromise.
                </p>
                <p style="color:#555;">
                    From everyday essentials like lightweight foundations and hydrating lip glosses to luxurious fragrances and skincare serums, we carefully select products that celebrate individuality and confidence.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section section-pink">
    <div class="container">
        <div class="about-grid">
            <div class="info-box">
                <h3>Our Mission</h3>
                <p>To empower beauty enthusiasts with carefully curated, skin-friendly cosmetics and seamless online shopping at fair prices.</p>
            </div>
            <div class="info-box">
                <h3>Our Vision</h3>
                <p>To become the most trusted and loved online beauty destination, inspiring self-expression and natural radiance everywhere.</p>
            </div>
            <div class="info-box">
                <h3>Why Choose Us?</h3>
                <p>100% authentic curated products, fast local delivery, elegant packaging, and dedicated customer support you can rely on.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
