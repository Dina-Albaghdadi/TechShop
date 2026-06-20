<?php
include 'config.php';
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('يرجى تسجيل الدخول أولاً'); window.location='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    
    // إصلاح: التحقق من وجود الكمية لتجنب التحذير (Warning) [2]
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // 2. استخدام الاستعلامات المحضرة لمنع SQL Injection [3]
    // التحقق إذا كان المنتج موجوداً مسبقاً في سلة المستخدم [7، 21]
    $check_stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // إذا وجد المنتج، نقوم بتحديث الكمية فقط
        $update_stmt = $conn->prepare("UPDATE cart_items SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $update_stmt->bind_param("iii", $quantity, $user_id, $product_id);
        $update_stmt->execute();
    } else {
        // إذا لم يوجد، نقوم بإدراج سجل جديد [4]
        $insert_stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
        $insert_stmt->execute();
    }

    // 3. التوجيه لصفحة السلة بعد النجاح
    header("Location: cart.php");
    exit();
}
?>