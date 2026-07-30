# 🛒 TechShop E-Commerce Project

A comprehensive **Full-Stack E-Commerce** website built with **PHP** and **MySQL**, featuring a professional responsive design and two distinct interfaces for customers and administrators .

---

## 👤 Admin Demo Credentials
To explore the administrative features, use the following test account:
*   **Email:** `dina@techshop.com`
*   **Password:** `Dina1234`
![Login page](Project-preview/Login-page.png)
---

## 💻 Customer Interface & Pages

### 🏠 1. Home Page (`index.php`)
- **Description:** The landing page featuring a professional hero section to welcome users .
- **Features:** Dynamically displays **6 featured products** directly from the database .
- **Buttons:** 
    - `Shop Now`: Redirects users to the product catalog.
    - `Add to Cart`: Quick action to add featured items to the cart.
  ![Home page](Project-preview/Home-page.png)

### 📦 2. Products Catalog (`products.php`)
- **Description:** A responsive grid displaying the entire product inventory .
- **Features:** Shows images, names, and prices for all items stored in the database .
- **Buttons:** 
    - `View Details`: Links to the dynamic product-specific page.
  ![Products catalog](Project-preview/Products-catalog.png)

### 🔍 3. Product Details (`product-detail.php`)
- **Description:** A dynamic page using a **Query String (?id=...)** to fetch specific item data .
- **Features:** Displays full descriptions, high-quality images, and **real-time stock availability** .
- **Buttons:** 
    - `Add to Cart 🛒`: Includes a quantity selector validated against stock limits .
  ![Product details](Project-preview/Product-details.png)

### 🛍️ 4. Shopping Cart (`cart.php`)
- **Description:** Manages selected items by joining `cart_items` with the `products` table .
- **Features:** Automatically calculates **subtotals and the grand total** .
- **Buttons:** 
    - `Remove`: Deletes a specific item from the cart .
    - `Proceed to Checkout`: Links to the payment simulation .
 ![Shopping cart](Project-preview/Shopping-cart.png)

### 👤 5. User Profile (`profile.php`)
- **Description:** A private dashboard for registered customers .
- **Features:** Shows an **Order History** table with detailed statuses (Paid/Pending) and user info .
- **Buttons:** 
    - `Update Profile`: To edit name, phone, and shipping address .
 ![User profile](Project-preview/User-profile.png)

### 📧 6. Contact Us (`contact.php`)
- **Description:** A professional contact form for user inquiries .
- **Features:** Stores messages in the `contacts` table for admin review .
 ![Contact us](Project-preview/Contact-us.png)

---

## 🔐 Admin Features (`admin_dashboard.php`)
- **Summary Cards:** Real-time statistics showing total products, orders, users, and unread messages .
- **Management Tools:** Full CRUD (Create, Read, Update, Delete) for products and user role management .
 ![Admin features](Project-preview/Admin-features.png)

---

## 🛡️ Technical & Security Highlights
- **Password Hashing:** All passwords are encrypted using `password_hash()` for maximum security .
- **Prepared Statements:** Protects the system from **SQL Injection** attacks .
- **XSS Protection:** Uses `htmlspecialchars()` to sanitize all data outputs .
- **Session Management:** Secures admin-only pages and maintains user login states .
