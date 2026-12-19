<?php

// =========================
// PRODUCTS DATA
// =========================

$products = [
  // Lip Products
    ["name" => "Matte Lipstick", "price" => "2,500 DA", "image" => "lipstick.jpg"],
    ["name" => "Liquid Lipstick", "price" => "2,800 DA", "image" => "liquid-lipstick.jpg"],
    ["name" => "Lip Gloss", "price" => "1,800 DA", "image" => "lip-gloss.jpg"],
    ["name" => "Lip Liner", "price" => "1,200 DA", "image" => "lip-liner.jpg"],
    ["name" => "Lip Balm", "price" => "1,000 DA", "image" => "lip-balm.jpg"],

    // Face Products
    ["name" => "Foundation", "price" => "3,800 DA", "image" => "foundation.jpg"],
    ["name" => "Concealer", "price" => "2,500 DA", "image" => "concealer.jpg"],
    ["name" => "Face Powder", "price" => "2,200 DA", "image" => "powder.jpg"],
    ["name" => "Blush", "price" => "2,000 DA", "image" => "blush.jpg"],
    ["name" => "Highlighter", "price" => "2,500 DA", "image" => "highlighter.jpg"],
    ["name" => "Bronzer", "price" => "2,700 DA", "image" => "bronzer.jpg"],
    ["name" => "Makeup Primer", "price" => "3,000 DA", "image" => "primer.jpg"],
    ["name" => "Setting Spray", "price" => "2,800 DA", "image" => "setting-spray.jpg"],
    ["name" => "Contour Palette", "price" => "3,500 DA", "image" => "contour.jpg"],

    // Eye Products
    ["name" => "Mascara", "price" => "2,200 DA", "image" => "mascara.jpg"],
    ["name" => "Eyeliner", "price" => "1,800 DA", "image" => "eyeliner.jpg"],
    ["name" => "Eyeshadow Palette", "price" => "4,500 DA", "image" => "palette.jpg"],
    ["name" => "Eyebrow Pencil", "price" => "1,500 DA", "image" => "eyebrow-pencil.jpg"],
    ["name" => "Eyebrow Gel", "price" => "1,900 DA", "image" => "eyebrow-gel.jpg"],
    ["name" => "False Eyelashes", "price" => "2,000 DA", "image" => "false-eyelashes.jpg"],
    ["name" => "Eye Primer", "price" => "2,300 DA", "image" => "eye-primer.jpg"],

    // Makeup Tools
    ["name" => "Makeup Brushes Set", "price" => "3,500 DA", "image" => "brushes.jpg"],
    ["name" => "Beauty Blender", "price" => "1,200 DA", "image" => "beauty-blender.jpg"],
    ["name" => "Makeup Sponge Set", "price" => "1,500 DA", "image" => "sponges.jpg"],
    ["name" => "Eyelash Curler", "price" => "1,300 DA", "image" => "eyelash-curler.jpg"],
    ["name" => "Makeup Bag", "price" => "2,500 DA", "image" => "makeup-bag.jpg"],

    // Makeup Sets
    ["name" => "Complete Makeup Set", "price" => "8,500 DA", "image" => "makeup-set.jpg"],
    ["name" => "Eyeshadow Gift Set", "price" => "5,500 DA", "image" => "eyeshadow-set.jpg"],
    ["name" => "Lipstick Collection", "price" => "6,000 DA", "image" => "lipstick-set.jpg"]

];



?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- META INFORMATION -->

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- PAGE TITLE -->

    <title>Glow Beauty | Online Makeup Store</title>

    <!-- CSS FILE -->

    <link rel="stylesheet" href="css/home.css">

</head>

<body>

    <!-- =========================
         HEADER AND NAVBAR
    ========================= -->

    <?php include 'includes/navbar.php'; ?>
<!-- =========================
     PROMOTIONAL SLIDER
========================= -->

<section class="promo-slider">

    <div class="slides">

        <!-- SLIDE 1 -->

        <div class="slide active">

            <div class="slide-content">

                <span class="slide-tag">SPECIAL OFFER</span>

                <h2>Beauty Sale ♡</h2>

                <p>Enjoy up to 50% OFF on selected makeup products!</p>

                <a href="products.php" class="slide-btn">
                    Shop Now →
                </a>

            </div>

            <div class="slide-image">

                <img src="images/slide1.jpg" alt="Beauty Sale">

            </div>

        </div>


        <!-- SLIDE 2 -->

        <div class="slide">

            <div class="slide-content">

                <span class="slide-tag">NEW COLLECTION</span>

                <h2>New Arrivals ♡</h2>

                <p>Discover our latest makeup collection.</p>

                <a href="products.php" class="slide-btn">
                    Discover Now →
                </a>

            </div>

            <div class="slide-image">

                <img src="images/slide2.jpg" alt="New Makeup Collection">

            </div>

        </div>


        <!-- SLIDE 3 -->

        <div class="slide">

            <div class="slide-content">

                <span class="slide-tag">GLOW BEAUTY</span>

                <h2>Find Your Glow ✨</h2>

                <p>Your favorite beauty products are waiting for you!</p>

                <a href="products.php" class="slide-btn">
                    Explore Products →
                </a>

            </div>

            <div class="slide-image">

                <img src="images/slide3.jpg" alt="Makeup Products">

            </div>

        </div>

    </div>


    <!-- PREVIOUS BUTTON -->

    <button class="slider-arrow prev" type="button">
        &#10094;
    </button>


    <!-- NEXT BUTTON -->

    <button class="slider-arrow next" type="button">
        &#10095;
    </button>


    <!-- DOTS -->

    <div class="slider-dots">

        <button class="dot active" type="button"></button>

        <button class="dot" type="button"></button>

        <button class="dot" type="button"></button>

    </div>

</section>

    <!-- =========================
         HERO SECTION
    ========================= -->

    <section class="hero">

        <div class="hero-content">

            <span class="hero-tag">
                WELCOME TO GLOW BEAUTY
            </span>

            <h2>Glow Beauty ♡</h2>

            <h3>Be Your Own Kind of Beautiful ♡</h3>

            <p>
                Discover your favorite makeup products
                and let your beauty shine.
            </p>

            <a href="products.php" class="shop-btn">
                Shop Now →
            </a>

        </div>

        <div class="hero-image">

            <img
                src="images/hero.jpg"
                alt="Makeup Collection"
            >

        </div>

    </section>

<!-- =========================
     SERVICES SECTION
========================= -->

<section class="services">

    <!-- SERVICE 1 -->
    <div class="service">
        <span>🚚</span>
        <h3>Free Shipping</h3>
        <p>Free delivery on selected orders.</p>
    </div>

    <!-- SERVICE 2 -->
    <div class="service">
        <span>💗</span>
        <h3>Premium Quality</h3>
        <p>Discover high-quality beauty products.</p>
    </div>

    <!-- SERVICE 3 -->
    <div class="service">
        <span>🎁</span>
        <h3>Special Offers</h3>
        <p>Enjoy exclusive beauty deals.</p>
    </div>

    <!-- SERVICE 4 -->
    <div class="service">
        <span>💬</span>
        <h3>Customer Support</h3>
        <p>We are here to help you.</p>
    </div>

</section>

<!-- END SERVICES -->


    <!-- =========================
         SERVICES SECTION
    ========================= -->

    <section class="services">

        <!-- SERVICE 1 -->

        <div class="service">

            <span>🚚</span>

            <h3>Free Shipping</h3>

            <p>For orders over 2000 DA</p>

        </div>


        <!-- SERVICE 2 -->

        <div class="service">

            <span>🎁</span>

            <h3>Special Offers</h3>

            <p>Up to 50% Off</p>

        </div>


        <!-- SERVICE 3 -->

        <div class="service">

            <span>🛡️</span>

            <h3>Secure Payment</h3>

            <p>100% Secure</p>

        </div>


        <!-- SERVICE 4 -->

        <div class="service">

            <span>🎧</span>

            <h3>Customer Support</h3>

            <p>Always here for you</p>

        </div>

    </section>


    <!-- =========================
         POPULAR PRODUCTS SECTION
    ========================= -->

    <section class="products-section">

        <!-- SECTION TITLE -->

        <div class="section-title">

            <h2>♡ Popular Products ♡</h2>

            <a href="products.php">
                View All →
            </a>

        </div>


        <!-- PRODUCTS CONTAINER -->

        <div class="products-container">

            <?php foreach ($products as $product): ?>

                <!-- PRODUCT CARD -->

                <div class="product-card">

                    <!-- FAVORITE BUTTON -->

                    <span class="favorite">
                        ♡
                    </span>


                    <!-- PRODUCT IMAGE -->

                    <img
                        src="images/<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >


                    <!-- PRODUCT NAME -->

                    <h3>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>


                    <!-- PRODUCT PRICE -->

                    <p class="price">
                        <?php echo htmlspecialchars($product['price']); ?>
                    </p>


                    <!-- ADD TO CART BUTTON -->

                    <button class="add-cart" type="button">
                        🛒 Add to Cart
                    </button>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- =========================
         FOOTER
    ========================= -->

    <?php include 'includes/footer.php'; ?>
<script src="js/slider.js"></script>

</body>

</html>
