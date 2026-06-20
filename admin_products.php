<?php
include 'config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

// إضافة منتج جديد
if (isset($_POST['add_product'])) {
    $name = $_POST['name']; $price = $_POST['price']; $qty = $_POST['stock']; 
    $img = $_POST['image']; $cat = $_POST['category'];
    $stmt = $conn->prepare("INSERT INTO products (name, price, stock_quantity, image_url, category_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdisi", $name, $price, $qty, $img, $cat);
    $stmt->execute();
}

// حذف منتج
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE product_id = $id");
}

$prods = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id");
$cats = $conn->query("SELECT * FROM categories");
?>
<?php
include 'config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

if (isset($_POST['change_role'])) {
    $uid = $_POST['user_id']; $new_role = $_POST['role'];
    $conn->query("UPDATE users SET role='$new_role' WHERE user_id=$uid");
}

$users = $conn->query("SELECT * FROM users");
?>
<!-- جدول يعرض المستخدمين مع Dropdown لتغيير الرتبة بين customer و admin -->
