<?php
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - عالم التكنولوجيا</title>
    <style>
        /* تعريف لوحة الألوان    */
        :root {
            --navy-dark: #001f3f;
            --navy-med: #003366;
            --light-yellow: #fff9c4;
            --gold-accent: #fbc02d;
            --bg-color: #f4f7f6;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: var(--bg-color); 
            color: #333; 
        }

        header {
            background: var(--navy-dark);
            color: white;
            padding: 0.6rem 5%; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #fff9c4;
        }

        .header-right { 
            flex: 1; 
            text-align: right; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
        }

        .cart-icon, .profile-icon {
            font-size: 1.8rem;
            text-decoration: none;
            color: white !important; 
            transition: 0.3s;
        }

        .cart-icon:hover, .profile-icon:hover { 
            color: var(--gold-accent) !important; 
        }

        .header-center { flex: 1; text-align: center; }
        .header-center h1 { 
            margin: 0; 
            color: var(--light-yellow); 
            letter-spacing: 2px; 
            font-size: 1.5rem; 
        }

        .header-left { flex: 1; text-align: left; }
        nav a { 
            color: white; 
            margin: 0 10px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.3s; 
            font-size: 0.9rem; 
        }

        nav a:hover { color: var(--gold-accent); }

        .login-btn {
            border: 2px solid var(--gold-accent);
            padding: 5px 20px;
            border-radius: 50px;
            text-decoration: none;
            color: white;
        }

        .hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-med));
            color: white;
            padding: 2.4rem 2rem;
            text-align: center;
        }

        .hero h2 { 
            color: var(--light-yellow); 
            font-size: 1.5rem; 
            margin-bottom: 10px; 
        }

        .hero p { font-size: 1.1rem; opacity: 0.9; }

        .btn-shop {
            background: var(--gold-accent);
            color: var(--navy-dark);
            border: none;
            padding: 10px 25px;
            cursor: pointer;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1rem;
            margin-top: 15px;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-shop:hover { 
            transform: scale(1.05); 
            background: var(--light-yellow); 
        }

        .product-grid { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: center; 
            padding: 1.8rem 1rem; 
        }

        .product-card {
            background: white;
            margin: 15px;
            padding: 20px;
            width: 250px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            border: 1px solid #eee;
            transition: 0.3s;
        }

        footer { 
            background: var(--navy-dark); 
            color: white; 
            text-align: center; 
            padding: 1.2rem; 
            margin-top: 30px; 
        }

        footer p { color: var(--light-yellow); margin: 0; font-size: 0.9rem; }
    </style>
</head>
<body>
    <header>
        <div class="header-right">
            <a href="profile.php" class="profile-icon" title="الملف الشخصي">👤</a>
            <a href="cart.php" class="cart-icon" title="السلة">🛒</a>
        </div>
        <div class="header-center">
            <h1>TechShop</h1>
        </div>
        <div class="header-left">
            <nav class="nav-links">
                <a href="index.php">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="contact.php">اتصل بنا</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="logout.php">خروج</a>
                <?php else: ?>
                    <a href="login.php" class="login-btn">تسجيل الدخول</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="hero">
        <h2>أهلاً بك في TechShop</h2>
        <p>بوابتك لأحدث الأجهزة الذكية والحلول التقنية المبتكرة</p>
        <a href="products.php"><button class="btn-shop">تصفح المنتجات الآن ←</button></a>
    </section>

    <h2 style="text-align:center; margin-top:30px; color: var(--navy-dark); position: relative;">
        منتجاتنا المميزة
        <span style="display:block; width:50px; height:3px; background:var(--gold-accent); margin:10px auto;"></span>
    </h2>

    <div class="product-grid">
        <?php
        $result = $conn->query("SELECT * FROM products LIMIT 6");
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                echo "<img src='".htmlspecialchars($row['image_url'])."' alt='منتج' style='width:100%; height:180px; object-fit:contain; border-radius:8px; background:#f9f9f9;'>";
                echo "<h3>".htmlspecialchars($row['name'])."</h3>";
                echo "<p>".$row['price']." $</p>";
                echo "<form action='add_to_cart.php' method='POST'>";
                echo "<input type='hidden' name='product_id' value='".$row['product_id']."'>";
                echo "<button type='submit' class='btn-add' style='background: var(--navy-dark); color: white; border: none; padding: 10px; cursor: pointer; border-radius: 6px; width: 100%; font-weight: bold;'>أضف إلى السلة</button>";
                echo "</form>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; width:100%; padding:20px;'>لا توجد منتجات حالياً.</p>";
        }
        ?>
    </div>

    <footer>
        <p>© 2026 TechShop - جميع الحقوق محفوظة لمتجر التكنولوجيا</p>
    </footer>
</body>
</html>