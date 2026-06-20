<?php
include 'config.php';
session_start();

// 1. التحقق من تسجيل الدخول للوصول للسلة 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. جلب عناصر السلة مع تفاصيل المنتجات 
$query = "SELECT c.cart_id, c.quantity, p.name, p.price, p.image_url
          FROM cart_items c
          JOIN products p ON c.product_id = p.product_id
          WHERE c.user_id = $user_id";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - سلة المشتريات</title>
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
            margin: 0; 
            padding: 0; 
            background-color: var(--bg-color); 
        }


        header {
            background: var(--navy-dark);
            color: white;
            padding: 0.6rem 5%; /* الحجم المصغر المعتمد لضمان عدم تحرك الأيقونات  */
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #fff9c4;
        }
        .header-right { 
            flex: 1; 
            display: flex; 
            align-items: center; 
            gap: 15px;
        }

        .profile-icon, .cart-icon { 
            font-size: 1.8rem; 
            text-decoration: none; 
            color: white !important; 
            transition: 0.3s; 
        }

        .profile-icon:hover { color: var(--gold-accent) !important; }

        /* الجانب الأوسط    */
        .header-center { flex: 1; text-align: center; }
        .header-center h1 {
            margin: 0;
            color: var(--light-yellow);
            letter-spacing: 2px;
            font-size: 1.5rem; /* الحجم الموحد المصغر  */
        }

        /* الجانب الأيسر ] */
        .header-left { flex: 1; text-align: left; }
        nav a { 
            color: white; 
            margin: 0 15px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.3s; 
            font-size: 0.9rem;
        }
        nav a:hover { color: var(--gold-accent); }

        /* تنسيقات محتوى السلة  */
        .container { padding: 40px 5%; }
        .cart-title { color: var(--navy-dark); margin-bottom: 25px; text-align: right; font-weight: bold; }
        .cart-table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            border-radius: 10px; 
            overflow: hidden; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
        }
        .cart-table th { background: var(--navy-dark); color: white; padding: 15px; text-align: center; }
        .cart-table td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        .product-img { width: 60px; height: 60px; object-fit: contain; border-radius: 5px; }
        .btn-remove { color: #d32f2f; text-decoration: none; font-weight: bold; }
        
        .cart-summary { 
            background: white; 
            padding: 25px; 
            margin-top: 20px; 
            border-radius: 10px; 
            text-align: left; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        .total-price { font-size: 1.6rem; color: var(--navy-dark); font-weight: bold; }
        .btn-checkout { 
            background: var(--gold-accent); 
            color: var(--navy-dark); 
            padding: 12px 35px; 
            text-decoration: none; 
            border-radius: 25px; 
            font-weight: bold; 
            display: inline-block; 
            transition: 0.3s; 
            margin-top: 15px; 
        }
        .btn-checkout:hover { background: var(--navy-dark); color: white; }

        footer { background: var(--navy-dark); color: white; text-align: center; padding: 1.2rem; margin-top: 50px; }
    </style>
</head>
<body>

    <header>
        <div class="header-right">
            <!-- أيقونة البروفايل   -->
            <a href="profile.php" class="profile-icon" title="الملف الشخصي">👤</a>
            
            <!-- إبقاء أيقونة السلة محجوزة المساحة ولكن مخفية تماماً لضمان عدم تحرك أيقونة البروفايل -->
            <a href="#" class="cart-icon" style="visibility: hidden; pointer-events: none;">🛒</a>
        </div>
        <div class="header-center">
            <h1>TechShop</h1>
        </div>
        <div class="header-left">
            <nav class="nav-links">
                <a href="index.php">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="contact.php">اتصل بنا</a>
                <a href="logout.php">خروج</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="cart-title">🛍️ سلة المشتريات الخاصة بك</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الاسم</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>المجموع</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $grand_total = 0;
                    while($item = $result->fetch_assoc()):
                        $subtotal = $item['price'] * $item['quantity'];
                        $grand_total += $subtotal;
                    ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="product-img"></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> $</td>
                        <td>
                            <form action="update_cart.php" method="POST">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" 
                                       style="width: 55px; padding: 5px; text-align: center; border: 1px solid #ccc; border-radius: 4px;" 
                                       onchange="this.form.submit()">
                            </form>
                        </td>
                        <td><strong><?php echo number_format($subtotal, 2); ?> $</strong></td>
                        <td>
                            <a href="remove-item.php?id=<?php echo $item['cart_id']; ?>" 
                               class="btn-remove" 
                               onclick="return confirm('هل تريد حذف المنتج؟')">حذف</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <p style="margin: 0; color: #666;">إجمالي المبلغ المستحق:</p>
                <span class="total-price"><?php echo number_format($grand_total, 2); ?> $</span>
                <br>
                <a href="payment.php" class="btn-checkout">إتمام عملية الشراء ←</a>
            </div>

        <?php else: ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 12px;">
                <h3>سلتك فارغة حالياً 🧐</h3>
                <p>يمكنك العودة للمتجر وإضافة بعض المنتجات الرائعة.</p>
                <a href="products.php" class="btn-checkout">تصفح المنتجات</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p style="color: var(--light-yellow); margin: 0;">© 2026 TechShop - جميع الحقوق محفوظة لمتجر التكنولوجيا</p>
    </footer>

</body>
</html>