-- =========================================================
-- GLOW BEAUTY - Online Cosmetics and Makeup Store
-- Database Schema & Sample Data
-- Compatible with MySQL / MariaDB (XAMPP phpMyAdmin)
-- =========================================================

CREATE DATABASE IF NOT EXISTS `glow_beauty` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `glow_beauty`;

-- ---------------------------------------------------------
-- Table 1: users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Table 2: categories
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Table 3: products
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255) NOT NULL DEFAULT 'default.svg',
    `category_id` INT NOT NULL,
    `stock` INT NOT NULL DEFAULT 0,
    CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Table 4: orders
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `total_price` DECIMAL(10,2) NOT NULL,
    `status` ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Table 5: order_items
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Sample Data: users
-- Default Admin:    admin@glowbeauty.com / admin123
-- Default Customer: customer@glowbeauty.com / customer123
-- ---------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin Glow', 'admin@glowbeauty.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Sara Benali', 'customer@glowbeauty.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');
-- Note: The bcrypt hash above is for password "password".
-- For testing convenience, we also provide a PHP script note in README, or register a new account!

-- ---------------------------------------------------------
-- Sample Data: categories (7 required categories)
-- ---------------------------------------------------------
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Face Makeup', 'Foundations, concealers, powders, and blushes for a flawless radiant complexion.'),
(2, 'Eye Makeup', 'Mascaras, eyeshadow palettes, eyeliners, and brow essentials to define your gaze.'),
(3, 'Lip Makeup', 'Matte lipsticks, hydrating glosses, lip liners, and tints for every occasion.'),
(4, 'Skincare', 'Gentle cleansers, vitamin C serums, moisturizers, and face masks for glowing skin.'),
(5, 'Makeup Tools', 'Beauty sponges, eyelash curlers, mirrors, and precision applicators.'),
(6, 'Brushes and Accessories', 'Cruelty-free soft makeup brush sets, cosmetic bags, and organizers.'),
(7, 'Perfumes', 'Elegant floral, vanilla, and woody fragrances crafted for lasting allure.');

-- ---------------------------------------------------------
-- Sample Data: products
-- ---------------------------------------------------------
INSERT INTO `products` (`name`, `description`, `price`, `image`, `category_id`, `stock`) VALUES
('Silk Glow Liquid Foundation', 'Lightweight, buildable medium-to-full coverage foundation with a natural satin finish. Infused with hyaluronic acid for 24-hour hydration.', 3200.00, 'foundation.svg', 1, 25),
('Velvet Matte Blush', 'Silky pressed powder blush that blends effortlessly for a soft, rosy flush that lasts all day.', 1850.00, 'blush.svg', 1, 30),
('Luminous Setting Powder', 'Ultra-fine translucent powder that blurs pores, sets makeup, and leaves a soft radiant finish.', 2400.00, 'powder.svg', 1, 18),
('Rose Gold Eyeshadow Palette', '12 highly pigmented warm nude, rose gold, and shimmer shades for both everyday and evening looks.', 4100.00, 'eyeshadow.svg', 2, 15),
('Volume Lash Mascara', 'Smudge-proof lengthening and volumizing mascara that lifts and separates every single lash.', 1650.00, 'mascara.svg', 2, 40),
('Precision Liquid Eyeliner', 'Waterproof matte black felt-tip eyeliner for effortless sharp wings in one smooth stroke.', 1200.00, 'eyeliner.svg', 2, 35),
('Satin Velvet Lipstick', 'Rich, creamy matte lipstick enriched with shea butter for comfortable all-day color.', 1500.00, 'lipstick.svg', 3, 50),
('Crystal Shine Lip Gloss', 'Non-sticky hydrating lip gloss with a mirror-like shine and delicate peach-vanilla scent.', 1350.00, 'lipgloss.svg', 3, 42),
('Vitamin C Glow Serum', 'Brightening facial serum formulated with 15% Vitamin C and niacinamide to even skin tone and boost radiance.', 3800.00, 'serum.svg', 4, 20),
('Hydra Rose Moisturizer', 'Soothing daily gel-cream moisturizer infused with rose water and ceramides for plump, soft skin.', 2900.00, 'moisturizer.svg', 4, 22),
('Pro Blending Sponge Duo', 'Latex-free super soft makeup sponges for seamless liquid foundation and concealer application.', 950.00, 'sponge.svg', 5, 60),
('12-Piece Luxury Brush Set', 'Complete vegan brush set with rose gold ferrules for face, eyes, and brows, including a travel pouch.', 4500.00, 'brushes.svg', 6, 14),
('Blush Elegance Eau de Parfum', 'Captivating floral fragrance with top notes of bergamot, heart of damask rose, and warm vanilla base. 50ml.', 6500.00, 'perfume.svg', 7, 12),
('Soft Amber Mist', 'Light, refreshing body mist with notes of white jasmine, soft musk, and sweet amber. 100ml.', 2600.00, 'mist.svg', 7, 28);

-- ---------------------------------------------------------
-- Sample Data: orders & order_items
-- ---------------------------------------------------------
INSERT INTO `orders` (`user_id`, `total_price`, `status`) VALUES
(2, 4700.00, 'Delivered'),
(2, 3800.00, 'Pending');

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 3200.00),
(1, 7, 1, 1500.00),
(2, 9, 1, 3800.00);
