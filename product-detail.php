<?php 
include 'config.php'; 
session_start(); 

// جلب رقم المنتج من الرابط (URL)
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// استعلام لجلب بيانات هذا المنتج تحديداً
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("المنتج غير موجود!");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?> - TechShop</title>
    <style>
        :root {
            --navy: #001f3f;
            --gold: #fbc02d;
            --soft-yellow: #fff9c4;
        }
        body { font-family: Arial; background-color: #f8f9fa; margin: 0; }
        header { background: var(--navy); color: white; padding: 1rem; text-align: center; }
        .container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; display: flex; gap: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .product-image { flex: 1; }
        .product-image img { width: 100%; border-radius: 10px; }
        .product-info { flex: 1; }
        .price { font-size: 1.5rem; color: var(--navy); font-weight: bold; margin: 20px 0; }
        .btn-add { background: var(--gold); color: var(--navy); border: none; padding: 15px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        input[type="number"] { width: 60px; padding: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>

<header>
    <h1>TechShop</h1>
    <a href="index.php" style="color:white; text-decoration:none;">← العودة للرئيسية</a>
</header>

<div class="container">
    <div class="product-image">
        <!-- جلب الصورة من المسار المخزن في قاعدة البيانات [71، 76] -->
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    <div class="product-info">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <div class="price">السعر: <?php echo $product['price']; ?> $</div>
        
        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <label>الكمية:</label>
            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
            <button type="submit" class="btn-add">إضافة إلى السلة 🛒</button>
        </form>
        
        <p style="margin-top:20px; font-size:0.9rem; color:#666;">الكمية المتوفرة: <?php echo $product['stock_quantity']; ?></p>
    </div>
</div>

</body>
</html>