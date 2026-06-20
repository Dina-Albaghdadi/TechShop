<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // 1. حساب المجموع الكلي 
    $cart_res = $conn->query("SELECT c.*, p.price FROM cart_items c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = $user_id");
    $total = 0;
    $items = [];
    while($r = $cart_res->fetch_assoc()){ 
        $total += ($r['price'] * $r['quantity']); 
        $items[] = $r; 
    }

    if(empty($items)) { header("Location: cart.php"); exit(); }

    // 2. جلب العنوان من جدول users 
    $user_data = $conn->query("SELECT address FROM users WHERE user_id = $user_id")->fetch_assoc();
    $address = $user_data['address'];

    // 3. إدراج الطلب في جدول orders (مع حالة 'paid' لأن الدفع تم محاكاته) 
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, status) VALUES (?, ?, ?, 'paid')");
    $stmt->bind_param("ids", $user_id, $total, $address);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // 4. نقل العناصر لجدول order_items 
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    foreach($items as $i) {
        $item_stmt->bind_param("iiid", $order_id, $i['product_id'], $i['quantity'], $i['price']);
        $item_stmt->execute();
    }

    // 5. تفريغ السلة 
    $conn->query("DELETE FROM cart_items WHERE user_id = $user_id");

    echo "<script>alert('تم الدفع بنجاح! رقم طلبك: #$order_id'); window.location='profile.php';</script>";
}
?>