<?php
include 'config.php';
session_start();

// 1. منطق التصفية والترتيب الأصلي من قاعدة البيانات
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'default';

$query = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE 1";

if ($category_filter > 0) {
    $query .= " AND p.category_id = $category_filter";
}

if ($sort_order == 'price_low') {
    $query .= " ORDER BY p.price ASC";
} elseif ($sort_order == 'price_high') {
    $query .= " ORDER BY p.price DESC";
}

$result = $conn->query($query);
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - كافة المنتجات</title>
    <style>
        :root {
            --navy-dark: #001f3f;
            --navy-med: #003366;
            --light-yellow: #fff9c4;
            --gold-accent: #fbc02d;
            --bg-color: #f4f7f6;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 0; 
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

        /* تنسيقات المحتوى */
        .filter-section { 
            background: white; 
            padding: 20px 5%; 
            display: flex; 
            gap: 20px; 
            border-bottom: 2px solid var(--gold-accent); 
        }
        .product-grid { display: flex; flex-wrap: wrap; justify-content: center; padding: 2rem; }
        .card { 
            background: white; 
            margin: 15px; 
            padding: 20px; 
            width: 250px; 
            border-radius: 12px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
            text-align: center; 
            transition: 0.3s; 
        }
        .card:hover { transform: translateY(-5px); }
        .card img { width: 100%; height: 180px; object-fit: contain; border-radius: 8px; }
        .btn-add { 
            background: var(--navy-dark); 
            color: white; 
            border: none; 
            padding: 10px; 
            width: 100%; 
            cursor: pointer; 
            font-weight: bold; 
            border-radius: 5px; 
            margin-top: 10px; 
        }
        select { padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        footer { background: var(--navy-dark); color: white; text-align: center; padding: 1.2rem; margin-top: 30px; }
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
            <a href="contact.php">اتصل بنا</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">خروج</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">تسجيل الدخول</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="filter-section">
    <form method="GET" style="display: flex; gap: 15px; align-items: center;">
        <label>تصفية حسب الفئة:</label>
        <select name="category" onchange="this.form.submit()">
            <option value="0">كل الفئات</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['category_id']; ?>" <?php if($category_filter == $cat['category_id']) echo 'selected'; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>ترتيب حسب:</label>
        <select name="sort" onchange="this.form.submit()">
            <option value="default">الافتراضي</option>
            <option value="price_low" <?php if($sort_order == 'price_low') echo 'selected'; ?>>السعر: من الأقل للأعلى</option>
            <option value="price_high" <?php if($sort_order == 'price_high') echo 'selected'; ?>>السعر: من الأعلى للأقل</option>
        </select>
    </form>
</div>

<div class="product-grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="منتج">
                <p style="color: #666; font-size: 0.9rem; margin: 5px 0;"><?php echo $row['cat_name']; ?></p>
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p style="font-weight: bold; color: var(--navy-dark);"><?php echo $row['price']; ?> $</p>
                
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-add">أضف إلى السلة</button>
                </form>
                <a href="product-detail.php?id=<?php echo $row['product_id']; ?>" style="display:block; margin-top:10px; color:var(--navy-dark); font-size:0.9rem; text-decoration:none;">عرض التفاصيل</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; width:100%; padding: 50px;">لا توجد منتجات تطابق خيارات البحث حالياً.</p>
    <?php endif; ?>
</div>

<footer>
    <p>© 2026 TechShop - جميع الحقوق محفوظة لمتجر التكنولوجيا</p>
</footer>

</body>
</html>