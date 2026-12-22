# GLOW BEAUTY — Online Cosmetics & Makeup Store

**Slogan:** *Your Beauty, Your Glow!*  
**Academic Level:** Third-Year Computer Science Engineering Group Project

---

## 1. Project Description
GLOW BEAUTY is a responsive, full-stack e-commerce web application for cosmetics, skincare, makeup tools, brushes, and perfumes built with native PHP, MySQL, HTML5, CSS3, and JavaScript.

## 2. Project Objectives
- Demonstrate practical knowledge of front-end and back-end web development.
- Implement secure user authentication (`password_hash`, `password_verify`, session regeneration).
- Build dynamic database-driven product browsing, filtering, sorting, shopping cart, and order management.
- Provide a clean, role-protected Admin Dashboard with full CRUD functionality.

## 3. Technologies Used
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Backend:** Native PHP (no frameworks)
- **Database:** MySQL / MariaDB (via XAMPP)
- **Security:** Prepared statements (`MySQLi`), `htmlspecialchars()`, PHP sessions, role-based access control

## 4. Database Description (`glow_beauty`)
- `users` (`id`, `name`, `email`, `password`, `role`, `created_at`)
- `categories` (`id`, `name`, `description`)
- `products` (`id`, `name`, `description`, `price`, `image`, `category_id`, `stock`)
- `orders` (`id`, `user_id`, `total_price`, `status`, `created_at`)
- `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`)

### Default Test Accounts
- **Admin:** `admin@glowbeauty.com` / `password`
- **Customer:** `customer@glowbeauty.com` / `password`

## 5. Installation & XAMPP Execution on Ubuntu Linux

1. **Start XAMPP:**
   ```bash
   sudo /opt/lampp/lampp start
   ```
2. **Copy the Project Folder:**
   Extract and copy `Glow-Beauty` into `/opt/lampp/htdocs/`:
   ```bash
   sudo cp -r Glow-Beauty /opt/lampp/htdocs/Glow-Beauty
   ```
3. **Import the Database:**
   - Open `http://localhost/phpmyadmin` in your browser.
   - Click **Import** → choose `Glow-Beauty/database/glow_beauty.sql` → click **Go**.
4. **Run the Website:**
   - Open your browser and visit: `http://localhost/Glow-Beauty/`
5. **Test the Admin Panel:**
   - Click **Login** and sign in with `admin@glowbeauty.com` / `password`.
   - You will be redirected to `http://localhost/Glow-Beauty/admin/dashboard.php`.

## 6. Uploading to GitHub
```bash
cd /opt/lampp/htdocs/Glow-Beauty
git init
git add .
git commit -m "Initial commit - Glow Beauty web project"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/Glow-Beauty.git
git push -u origin main
```

## 7. Team Contributions
- **Member 1:** Homepage, About, Contact, shared Navbar/Footer, CSS visual identity.
- **Member 2:** Products, Product Details, Categories, search/filter/sort, JavaScript slider.
- **Member 3:** Authentication (Login, Register, Logout), Database schema & connection.
- **Member 4:** Shopping Cart, Checkout, Order History, Admin Dashboard & CRUD.
