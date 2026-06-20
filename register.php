<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // التأكد من تطابق كلمتي المرور 
    if ($password !== $confirm_password) {
        $error = "كلمات المرور غير متطابقة!";
    } else {
        // التحقق من وجود الإيميل مسبقاً 
        $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        if ($checkEmail->get_result()->num_rows > 0) {
            $error = "هذا البريد الإلكتروني مسجل بالفعل!";
        } else {
            // تشفير كلمة المرور 
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'customer')");
            $stmt->bind_param("sssss", $full_name, $email, $hashed_password, $phone, $address);
            
            if ($stmt->execute()) {
                echo "<script>alert('تم التسجيل بنجاح!'); window.location='login.php';</script>";
            } else {
                $error = "حدث خطأ أثناء التسجيل.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب - TechShop</title>
    <style>
        body { font-family: 'Segoe UI'; background: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 450px; }
        h2 { color: #001f3f; text-align: center; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { background: #fbc02d; color: #001f3f; border: none; padding: 12px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>إنشاء حساب جديد</h2>
        <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="full_name" placeholder="الاسم الكامل" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
            <input type="text" name="phone" placeholder="رقم الهاتف">
            <textarea name="address" placeholder="العنوان بالتفصيل" rows="3"></textarea>
            <button type="submit" class="btn">سجل الآن</button>
        </form>
        <p style="text-align:center;">لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
    </div>
</body>
</html>