# 🌸 GLOW BEAUTY — Online Cosmetics & Makeup Store

**Slogan:** Your Beauty, Your Glow!  
**Academic Level:** Third-Year Computer Science Engineering  
**Project Type:** Group Project in Web Development  
**University:** University of Laghouat – Computer Science Department  
**Academic Year:** 2026/2027

## 1. Project Description

GLOW BEAUTY is an online store that I worked on with my group as part of our Web Development project.

The website is designed to sell cosmetics, skincare products, makeup tools, brushes, accessories, and perfumes.

Our goal was to create a simple and attractive website where customers can browse products, search for what they need, add products to their cart, and place orders.

We also created an admin dashboard where the administrator can manage products, categories, and customer orders.

We used PHP, MySQL, HTML, CSS, and JavaScript to build the application without using any frameworks.

## 2. Project Objectives

Through this project, we wanted to:

- Practice what we learned in front-end and back-end development.
- Create an attractive website that works on computers and mobile phones.
- Allow users to create accounts and log in.
- Display products and organize them into categories.
- Add search, filtering, and sorting features.
- Create a shopping cart and checkout system.
- Allow customers to place and view their orders.
- Create an admin dashboard to manage products and categories.
- Use a database to store and manage information.

## 3. Technologies Used

During the development of this project, we used the following technologies:

| Technology | How We Used It |
|---|---|
| HTML5 | To create the structure of the pages |
| CSS3 | To design and style the website |
| JavaScript | To add interactive features |
| PHP | To handle the back-end operations |
| MySQL / MariaDB | To store and manage data |
| MySQLi | To connect PHP with the database |
| XAMPP | To run the project locally |
| Git and GitHub | To manage and share the project files |

### Security Features

We also paid attention to the security of our application. We used:

- `password_hash()` to securely hash user passwords.
- `password_verify()` to check passwords during login.
- Prepared Statements to help prevent SQL Injection.
- `htmlspecialchars()` to protect against unsafe HTML output.
- PHP Sessions to manage logged-in users.
- Access permissions to protect the admin pages.

## 4. Main Features

### A. Customer Features

When using the website, customers can:

- Browse available products.
- View different product categories.
- See product details.
- Search for products.
- Filter and sort products.
- Create a new account.
- Log in and log out.
- Add products to the shopping cart.
- Complete their purchases.
- Place orders.
- View their previous orders.

### B. Administrator Features

The administrator can:

- Access the admin dashboard.
- Add, view, edit, and delete products.
- Manage product categories.
- View and manage customer orders.
- Follow the store's activities.

## 5. Database Description

**Database Name:** `glow_beauty`

We used MySQL to create and manage the database of our online store.

The database contains five main tables:

| Table Name | Description |
|---|---|
| users | Stores customer and administrator information |
| categories | Stores product categories |
| products | Stores product names, prices, images, and stock |
| orders | Stores customer orders and their status |
| order_items | Stores the products and quantities in each order |

### Database Relationships

The database tables are connected as follows:

- Each product belongs to a category.
- Each order belongs to one user.
- One order can contain several items.
- Each order item is linked to a product.

## 6. Project Structure

I organized the project files into different folders to make the code easier to understand and manage.

```text
Glow-Beauty/
│
├── admin/
│   ├── categories.php
│   ├── dashboard.php
│   ├── orders.php
│   ├── products.php
│   └── includes/
│
├── config/
│   └── database.php
│
├── database/
│   └── glow_beauty.sql
│
├── css/
│   ├── login.css
│   ├── register.css
│   ├── style.css
│   └── theme.css
│
├── images/
│   ├── categories/
│   ├── logo/
│   └── products/
│
├── includes/
│   ├── auth.php
│   ├── footer.php
│   └── navbar.php
│
├── js/
│   ├── cart.js
│   └── products.js
│
├── about.php
├── cart.php
├── categories.php
├── checkout.php
├── contact.php
├── index.php
├── login.php
├── logout.php
├── orders.php
├── product-details.php
├── products.php
├── register.php
│
└── README.md
```

## 7. Installation and Execution

### Requirements

To run the project on my computer, I used:

- Ubuntu Linux.
- XAMPP.
- PHP.
- MySQL or MariaDB.
- A web browser.

### Step 1: Starting XAMPP

First, I opened the Terminal and started XAMPP using this command:

```bash
sudo /opt/lampp/xampp start
```

### Step 2: Placing the Project Files

I placed the project folder inside the XAMPP directory:

```text
/opt/lampp/htdocs/Glow-Beauty
```

### Step 3: Creating and Importing the Database

After starting XAMPP, I opened my browser and went to:

`http://localhost/phpmyadmin`

Then I followed these steps:

1. I created a new database called `glow_beauty`.
2. I selected the database.
3. I opened the Import tab.
4. I selected the file `database/glow_beauty.sql`.
5. I clicked on Go to import the database tables and data.

### Step 4: Configuring the Database Connection

Next, I opened the file:

`config/database.php`

I checked the database connection information and made sure that it matched my local MySQL settings.

### Step 5: Running the Website

After preparing the database and starting the server, I opened the following address in my browser:

`http://localhost/Glow-Beauty/`

The homepage of my GLOW BEAUTY project appeared, and I could start exploring the website.

### Step 6: Accessing the Admin Dashboard

To test the administrator section, I used an administrator account available in the database.

After logging in successfully, I accessed the dashboard through:

`http://localhost/Glow-Beauty/admin/dashboard.php`

From there, the administrator can manage products, categories, and customer orders.

## 8. User Interface

For the user interface, I worked on creating a simple, modern, and attractive design.

I chose soft pink colors because they match the theme of cosmetics and beauty products.

I also focused on the homepage, navigation bar, product cards, categories, and page organization to make the website easy to use.

I made sure that the design was responsive so that customers could use the website on both computers and mobile phones.

## 9. Project Team

This project was completed as a group assignment for the Web Development module.

Each member worked on different tasks according to their responsibilities.

We shared our work, helped each other solve problems, and combined the different parts to complete the application.

## 10. Conclusion

Working on GLOW BEAUTY was a good opportunity for me to practice what I learned in Web Development.

During this project, I gained experience in using HTML, CSS, JavaScript, PHP, and MySQL to build a complete web application.

I also learned more about database management, user authentication, product management, and connecting the front-end with the back-end.

Besides the technical part, this project helped me improve my teamwork and problem-solving skills.

I enjoyed working on this project because it allowed me to turn what I learned in class into a real application.

**GLOW BEAUTY — Your Beauty, Your Glow! 🌸**
