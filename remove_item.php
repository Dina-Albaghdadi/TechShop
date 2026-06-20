<?php
include 'config.php';
session_start();

if (isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];
    
    // حذف المنتج الخاص بالمستخدم الحالي فقط للأمان
    $conn->query("DELETE FROM cart_items WHERE cart_id = $cart_id AND user_id = $user_id");
}
header("Location: cart.php");
exit();
?>