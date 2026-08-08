# ShoppingHub — Modern E-Commerce Platform

> A responsive, full-featured e-commerce system built with PHP and MySQL, featuring a dual-portal architecture: a dynamic customer shopping experience and a robust administrative dashboard.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=flat-square&logo=jquery&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## Overview

**ShoppingHub** is a clean, responsive web application that streamlines online shopping and store management. It separates operations into a customer-facing **User Panel** (for catalog browsing, wishlist bookmarking, cart management, and order placement) and a secure **Admin Panel** (for inventory tracking, category definitions, staff authorization, order dispatch, and shipping coordination).

---

## Features

### 🛒 User Portal (Customer Facing)
- **Interactive Home Page** — dynamic image carousels, custom promo banners, and services overview.
- **Product Catalog & Filters** — paginated search results, brand filtering, and category navigation.
- **AJAX Shopping Cart** — asynchronous quantity updates, real-time subtotal calculations, and item removals.
- **Security & Accounts** — secure signup, password hashing (`bcrypt`), and profile/address editors.
- **Wishlist Manager** — bookmark favorite items for later purchasing.
- **Order & Shipping Tracking** — monitor order history, order items, and shipping status (e.g., Shipped, Out for Delivery, Failed) with tracking numbers.

### ⚙️ Admin Portal (Store Management)
- **Live Metrics Dashboard** — visual overview of orders, bounce rates, registrations, and unique traffic metrics.
- **Inventory CRUD Manager** — list, create, edit, and delete products, manage multi-image uploads, adjust pricing/stock, and toggle display states.
- **Categories Manager** — organize products by customizing category structures.
- **Carousel Configuration** — dynamic upload and activation of homepage banner slides.
- **Staff Operations** — register and manage administrative/staff accounts with specific login credentials.
- **Order & Fulfillment Directory** — update customer order status, payment status (Paid, Unpaid, Refunded), and shipping schedules.
- **Logistics Coordinator** — assign logistics carriers (e.g., E-kart), set estimated delivery dates, and track dispatch details.

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.x (Session-based, Object-Oriented Prepared Statements) |
| **Frontend** | HTML5, CSS3, Bootstrap 5, JavaScript, AJAX, Swiper.js, jQuery |
| **Database** | MySQL 10.4 (MariaDB) |
| **Server Environment** | Apache (XAMPP / WAMP) |
| **Assets & Styling** | Custom Golden Theme, Bootstrap Icons, Font Awesome |

---

## Project Structure

```
ShoppingHub/
├── admin/                     # Admin Dashboard Portal
│   ├── includes/              # Sidebar, Header, Navbar, and Footer layouts
│   ├── uploads/               # Product images and banner carousel uploads
│   ├── connection.php         # Admin Database Connection file
│   ├── index.php              # Admin Dashboard landing page
│   ├── categories.php         # Category management controller
│   ├── products.php           # Inventory management controller
│   ├── orders.php             # Customer order tracking
│   ├── shipping.php           # Logistics and carrier operations
│   ├── staffs.php             # Staff registration and profile manager
│   └── users.php              # Customer directory and status controller
├── db/                        # Database Assets
│   └── shoppinghub.sql        # Database schema and mock data sql dump
└── user_pannel/               # Customer Facing Portal
    ├── assets/                # CSS templates, Swiper/jQuery vendors, and static icons
    ├── include/               # Header, Footer, and Database Connection files
    ├── index.php              # Customer home page (Dynamic Slider & Promo)
    ├── products.php           # Product listing, search, and category filter
    ├── productDetails.php     # Detailed specifications and image zoom page
    ├── cart.php               # AJAX-driven shopping cart controller
    ├── checkout.php           # Shipping & Billing form and Order placement
    ├── order-tracking.php     # Live package status lookup page
    ├── my_account.php         # Address book, password changer, and profile panel
    └── wishlist.php           # Bookmarked items collection
```

---

## Database Schema (Relational)

Below is an overview of the key tables in the database:
- **`users`** — User account details, primary address, secondary address, status (Active/Inactive), and timestamps.
- **`admin`** — Administrator and staff profiles, roles, and profile pictures.
- **`products`** — Store inventory containing details, pricing (MRP vs. actual), stock level, status, and 4 product images.
- **`categories`** — Product categories supporting inventory categorization.
- **`carts`** & **`cart_items`** — Relational database tables managing active customer shopping carts.
- **`orders`** & **`order_items`** — Persistent order history, billing info, totals, and purchased item logs.
- **`payments`** — Tracks payment methods (e.g., Credit Card, PayPal, COD, UPI) and status (Paid/Unpaid).
- **`shipping`** — Logistics tracking linking carrier details, tracking numbers, and delivery date records.
- **`wishlists`** — Links user profiles to bookmarked product IDs.

---

## Installation & Setup

### Prerequisites
* **Local Web Server**: [XAMPP](https://www.apachefriends.org/) (PHP 8.x, Apache, MySQL/MariaDB) or similar.
* **Web Browser**: Chrome, Firefox, Edge, etc.

### Step-by-Step Installation
1. **Clone/Copy the Project**
   Place the project directory into your web server's root folder (e.g., `C:\xampp\htdocs\` for XAMPP):
   ```bash
   cd c:\xampp\htdocs\
   git clone https://github.com/devsubhamroy/ShoppingHub.git my-project-ShoppingHub
   ```

2. **Configure the Database**
   * Open XAMPP Control Panel and start **Apache** and **MySQL**.
   * Navigate to your browser and open **phpMyAdmin**: `http://localhost/phpmyadmin/`.
   * Create a new database named **`shoppinghub`**.
   * Select the `shoppinghub` database, go to the **Import** tab, upload the SQL file located at:
     `c:\xampp\htdocs\my-project-ShoppingHub\db\shoppinghub.sql`
   * Click **Import** to populate the schema and sample data.

3. **Verify Database Connections**
   Ensure database credentials (host, username, password, database) are correct in both files:
   * [user_pannel/include/connection.php](file:///c:/xampp/htdocs/my-project-ShoppingHub/user_pannel/include/connection.php)
   * [admin/connection.php](file:///c:/xampp/htdocs/my-project-ShoppingHub/admin/connection.php)

4. **Launch the Application**
   * Visit the **User Portal**: `http://localhost/my-project-ShoppingHub/user_pannel/index.php`
   * Visit the **Admin Portal**: `http://localhost/my-project-ShoppingHub/admin/index.php`

---
<!--
## Screenshots

| Customer Home Page | Dynamic Product Page | Admin Dashboard |
|---|---|---|
| ![User Portal](user_pannel/assets/images/screenshot_home.png) | ![Product Catalog](user_pannel/assets/images/screenshot_catalog.png) | ![Admin Dashboard](admin/dist/assets/img/screenshot_admin.png) |

---
-->
## Roadmap

- [ ] Integrate external payment gateways (Stripe, PayPal, UPI).
- [ ] Implement PDF and Excel invoice generation for orders.
- [ ] Add product review ratings and comment feedback widgets on product details page.
- [ ] Integrate email notifications (PHPMailer) for order confirmations.

---

## Author

**Subham Roy** — [LinkedIn](https://linkedin.com/in/subhamroyavi) · [Portfolio](https://devsubhamroy.github.io/subham-roy/) · [devsubhamroy@gmail.com](mailto:devsubhamroy@gmail.com)

---

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for details.
