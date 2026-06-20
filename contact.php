<?php
include 'config.php';
session_start();

// منطق معالجة إرسال الرسالة الأصلي 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    if ($stmt->execute()) {
        $msg = "تم إرسال رسالتك بنجاح! شكراً لتواصلك معنا.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechShop - تواصل معنا</title>
<style>
/* تعريف لوحة الألوان الموحدة  */
:root {
--navy-dark: #001f3f;
--navy-med: #003366;
--light-yellow: #fff9c4;
--gold-accent: #fbc02d;
--bg-color: #f4f7f6;
}

body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: var(--bg-color); color: #333; }

header {
background: var(--navy-dark);
color: white;
padding: 0.6rem 5%; /* الحجم المصغر بنسبة 40% من صفحة index */
display: flex;
justify-content: space-between;
align-items: center;
border-bottom: 2px solid #fff9c4;
}

/* تنسيق الجانب الأيمن للأيقونات باللون الأبيض  */
.header-right { flex: 1; text-align: right; display: flex; align-items: center; gap: 15px; }
.cart-icon, .profile-icon { 
    font-size: 1.8rem; 
    text-decoration: none; 
    color: white !important; 
    transition: 0.3s; 
}
.cart-icon:hover, .profile-icon:hover { color: var(--gold-accent) !important; }


.header-center { flex: 1; text-align: center; }
.header-center h1 {
    margin: 0;
    color: var(--light-yellow);
    letter-spacing: 2px;
    font-size: 1.5rem;
}

.header-left { flex: 1; text-align: left; }
nav a { color: white; margin: 0 10px; text-decoration: none; font-weight: bold; transition: 0.3s; font-size: 0.9rem; }
nav a:hover { color: var(--gold-accent); }

.container { max-width: 900px; margin: 30px auto; display: flex; gap: 20px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.form-area { flex: 2; }
.info-area { flex: 1; background: var(--navy-dark); color: white; padding: 20px; border-radius: 10px; }
input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
.btn-send { background: var(--gold-accent); color: var(--navy-dark); border: none; padding: 12px 25px; cursor: pointer; font-weight: bold; border-radius: 5px; width: 100%; transition: 0.3s; }
.btn-send:hover { background: var(--light-yellow); }

footer { background: var(--navy-dark); color: white; text-align: center; padding: 1.2rem; margin-top: 50px; }
footer p { color: var(--light-yellow); margin: 0; font-size: 0.9rem; }
</style>
</head>
<body>

<header>
<div class="header-right">
    <!--  إضافة أيقونة الملف الشخصي التي تتوجه لـ profile.php  -->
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
    <?php if(isset($_SESSION['user_id'])): ?>
    <a href="logout.php">خروج</a>
    <?php else: ?>
    <a href="login.php" style="border: 2px solid var(--gold-accent); padding: 5px 15px; border-radius: 50px; text-decoration: none; color: white;">تسجيل الدخول</a>
    <?php endif; ?>
</nav>
</div>
</header>

<div class="container">
<div class="form-area">
    <h2>أرسل لنا رسالة</h2>
    <?php if(isset($msg)) echo "<p style='color:green; font-weight:bold;'>$msg</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="بريدك الإلكتروني" required>
        <select name="subject">
            <option value="استفسار">استفسار عن منتج</option>
            <option value="شكوى">شكوى</option>
            <option value="اقتراح">اقتراح</option>
        </select>
        <textarea name="message" placeholder="نص الرسالة..." rows="5" required></textarea>
        <button type="submit" class="btn-send">إرسال الرسالة</button>
    </form>
</div>

<div class="info-area">
    <h3>معلومات التواصل</h3>
    <p>📍 العنوان: فلسطين، غزة</p>
    <p>📞 جوال: 972569977749+</p>
    <p>📧 الإيميل: info@techshop.com</p>
    <p>⏰ ساعات العمل: على مدار الساعة</p>
</div>
</div>

<footer>
<p>© 2026 TechShop - جميع الحقوق محفوظة لمتجر التكنولوجيا</p>
</footer>

</body>
</html>