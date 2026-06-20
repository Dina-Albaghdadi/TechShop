<?php
include 'config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

$p_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$o_count = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$u_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$m_count = $conn->query("SELECT COUNT(*) as total FROM contacts WHERE is_read=0")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - Admin</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #001f3f; color: white; min-height: 100vh; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; border-bottom: 1px solid #003366; }
        .main { flex: 1; padding: 30px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { color: #001f3f; margin: 0; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TechShop Admin</h2>
        <a href="admin_dashboard.php">الرئيسية</a>
        <a href="admin_products.php">إدارة المنتجات</a>
        <a href="admin_orders.php">إدارة الطلبات</a>
        <a href="admin_users.php">إدارة المستخدمين</a>
        <a href="admin_messages.php">الرسائل (<?php echo $m_count; ?>)</a>
        <a href="logout.php">تسجيل الخروج</a>
    </div>
    <div class="main">
        <h1>مرحباً، <?php echo $_SESSION['full_name']; ?> 👋</h1>
        <div class="stats">
            <div class="card"><h3>المنتجات</h3><h2><?php echo $p_count; ?></h2></div>
            <div class="card"><h3>الطلبات</h3><h2><?php echo $o_count; ?></h2></div>
            <div class="card"><h3>المستخدمين</h3><h2><?php echo $u_count; ?></h2></div>
            <div class="card"><h3>رسائل جديدة</h3><h2 style="color:red;"><?php echo $m_count; ?></h2></div>
        </div>
    </div>
</body>
</html>