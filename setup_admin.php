<?php
// تضمين ملف الاتصال بقاعدة البيانات
include 'config.php';

$full_name = 'Dina';
$email = 'dina@techshop.com'; // يجب أن يكون البريد فريداً 
$password = 'Dina'; 
// تشفير كلمة المرور كما تطلب المواصفات 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin'; // تحديد الدور كمسؤول 

// استعلام الإضافة باستخدام Prepared Statements لمنع SQL Injection 
$sql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);

if ($stmt->execute()) {
    echo "✅ تم إضافة Dina كمسؤول بنجاح! يمكنك الآن تسجيل الدخول.";
} else {
    echo "❌ خطأ في الإضافة: " . $conn->error;
}
?>