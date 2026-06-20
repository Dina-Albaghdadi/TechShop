<?php
include 'config.php';
session_start();

// 1. التحقق من تسجيل الدخول للوصول للملف الشخصي [13، 18]
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$update_msg = "";

// 2. معالجة تحديث البيانات الشخصية (الاسم، الجوال، العنوان) [2]
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $full_name = htmlspecialchars($_POST['full_name']);
    $phone     = htmlspecialchars($_POST['phone']);
    $address   = htmlspecialchars($_POST['address']);
    
    $update_stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE user_id = ?");
    $update_stmt->bind_param("sssi", $full_name, $phone, $address, $user_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['full_name'] = $full_name; // تحديث الاسم في الجلسة أيضاً
        $update_msg = "✅ تم تحديث بياناتك بنجاح!";
    }
}

// 3. جلب بيانات المستخدم الحالية
$user_query = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - ملفي الشخصي</title>
    <style>
        :root {
            --navy-dark: #001f3f;
            --navy-med: #003366;
            --light-yellow: #fff9c4;
            --gold-accent: #fbc02d;
            --bg-color: #f4f7f6;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: var(--bg-color); color: #333; }

        /* الهيدر الموحد المصغر بنسبة 40% كما في index.php [29، 30] */
        header {
            background: var(--navy-dark);
            color: white;
            padding: 0.6rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #fff9c4;
        }

        .header-right { flex: 1; text-align: right; display: flex; align-items: center; gap: 15px; }
        .cart-icon, .profile-icon { font-size: 1.8rem; text-decoration: none; color: white !important; transition: 0.3s; }
        .cart-icon:hover { color: var(--gold-accent) !important; }

        .header-center { flex: 1; text-align: center; }
        .header-center h1 { margin: 0; color: var(--light-yellow); font-size: 1.5rem; letter-spacing: 2px; }

        .header-left { flex: 1; text-align: left; }
        nav a { color: white; margin: 0 10px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }

        .container { padding: 40px 5%; max-width: 1100px; margin: auto; }
        
        /* تنسيق بطاقة المعلومات الشخصية [3] */
        .profile-section { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 40px; }
        .profile-form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 8px; font-weight: bold; color: var(--navy-dark); }
        .form-group input { padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .btn-update { grid-column: span 2; background: var(--navy-dark); color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }

        /* تنسيق جدول تاريخ الطلبات [3] */
        .order-history h3 { color: var(--navy-dark); border-right: 4px solid var(--gold-accent); padding-right: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        th { background: var(--navy-dark); color: white; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
        .status-paid { background: #e8f5e9; color: #2e7d32; }
        .status-pending { background: #fff3e0; color: #ef6c00; }

        footer { background: var(--navy-dark); color: white; text-align: center; padding: 1.2rem; margin-top: 50px; }
    </style>
</head>
<body>

<header>
    <div class="header-right">
        <!-- إخفاء أيقونة البروفايل للحفاظ على مكان السلة الدقيق [طلب سابق] -->
        <a href="#" class="profile-icon" style="visibility: hidden;">👤</a>
        <a href="cart.php" class="cart-icon" title="السلة">🛒</a>
    </div>
    <div class="header-center"><h1>TechShop</h1></div>
    <div class="header-left">
        <nav>
            <a href="index.php">الرئيسية</a>
            <a href="products.php">المنتجات</a>
            <a href="logout.php">خروج</a>
        </nav>
    </div>
</header>

<div class="container">
    <?php if($update_msg) echo "<p style='color: green; font-weight: bold; text-align: center;'>$update_msg</p>"; ?>

    <!-- قسم تعديل البيانات الشخصية [13، 21] -->
    <div class="profile-section">
        <h3>👤 معلومات الحساب</h3>
        <form class="profile-form" method="POST">
            <div class="form-group">
                <label>الاسم الكامل:</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني (لا يمكن تعديله):</label>
                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: #f0f0f0;">
            </div>
            <div class="form-group">
                <label>رقم الهاتف:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>
            <div class="form-group">
                <label>عنوان الشحن:</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
            </div>
            <button type="submit" name="update_profile" class="btn-update">حفظ التعديلات</button>
        </form>
    </div>

    <!-- قسم تاريخ الطلبات [13، 21] -->
    <div class="order-history">
        <h3>📦 سجل طلباتك</h3>
        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>التاريخ</th>
                    <th>المجموع الكلي</th>
                    <th>الحالة</th>
                    <th>تفاصيل</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // جلب الطلبات الخاصة بالمستخدم الحالي مرتبة من الأحدث [2]
                $orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
                $orders_result = $conn->query($orders_query);
                
                if ($orders_result && $orders_result->num_rows > 0):
                    while($order = $orders_result->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?php echo $order['order_id']; ?></td>
                    <td><?php echo date('Y-m-d', strtotime($order['order_date'])); ?></td>
                    <td><strong><?php echo number_format($order['total_amount'], 2); ?> $</strong></td>
                    <td>
                        <span class="status-badge <?php echo ($order['status'] == 'paid') ? 'status-paid' : 'status-pending'; ?>">
                            <?php echo ($order['status'] == 'paid') ? 'تم الدفع' : 'قيد الانتظار'; ?>
                        </span>
                    </td>
                    <td>
                        <a href="order-details.php?id=<?php echo $order['order_id']; ?>" style="color: var(--navy-med); text-decoration: none; font-weight: bold;">عرض ←</a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5">ليس لديك أي طلبات سابقة حتى الآن.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    <p>© 2026 TechShop - جميع الحقوق محفوظة لمتجر التكنولوجيا</p>
</footer>

</body>
</html>