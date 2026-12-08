# ShopEase — Online Shopping Website

A PHP + MySQL online shopping project for a student/developer portfolio. It uses HTML, CSS and JavaScript for the interface, PHP for server-side logic, and MySQL for data storage.

## Features

- Responsive product catalogue with category filters and search
- Product detail pages
- Shopping cart (session-based)
- Customer registration and login
- Password hashing with PHP `password_hash()`
- Checkout with delivery details and cash-on-delivery demo option
- Orders and order items stored in MySQL
- Stock validation and stock reduction when an order is placed
- Admin dashboard to add/edit products and view recent orders
- Prepared SQL statements, output escaping and CSRF form tokens

## Requirements

- XAMPP (Apache + MySQL + PHP 8.0 or newer recommended)
- Web browser
- phpMyAdmin (included with XAMPP)

## Installation using XAMPP

1. Extract the `online-shopping-website` folder.
2. Copy it into `C:\xampp\htdocs\`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select this project's `database.sql`, then click **Import** or **Go**.
6. Open `config.php`. The default XAMPP database settings are:
   - Host: `localhost`
   - Database: `online_store`
   - Username: `root`
   - Password: blank
   Change these if your local MySQL setup is different.
7. Visit `http://localhost/online-shopping-website/`.

## Create an admin account

1. Register a normal account through the website.
2. Open phpMyAdmin and select the `online_store` database.
3. Open the SQL tab and run this query, replacing the email with the account you registered:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

4. Log out and log back in. The **Admin** link will appear in the navigation.
5. Open the Admin dashboard to add/edit products and view orders.

## Project structure

```text
online-shopping-website/
├── admin/
│   ├── index.php
│   └── product-form.php
├── assets/
│   ├── app.js
│   └── style.css
├── includes/
│   ├── header.php
│   └── footer.php
├── config.php
├── database.sql
├── index.php
├── product.php
├── cart.php
├── checkout.php
├── register.php
├── login.php
├── logout.php
├── order-success.php
└── README.md
```

## Important notes

- Checkout is a **demo** and does not process real card payments.
- Product demo photos load from Unsplash, so an internet connection is needed for those images. You can replace image URLs in the database or admin product form.
- Before deploying publicly, use HTTPS, set secure cookie/session settings, move database credentials outside the public web root, add rate limiting and email verification, and arrange proper payment-provider integration.
- This is a learning/portfolio starter project. Test it locally before publishing.
