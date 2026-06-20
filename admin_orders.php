<?php
include 'config.php';
session_start();

// 1. التحقق من أن المستخدم admin 
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. معالجة تحديث حالة الطلب 
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    echo "<script>alert('تم تحديث حالة الطلب بنجاح');</script>";
}

// 3. جلب كافة الطلبات مع أسماء المستخدمين 
$sql = "SELECT o.*, u.full_name FROM orders o 
        JOIN users u ON o.user_id = u.user_id 
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الطلبات - TechShop Admin</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; margin: 0; padding: 20px; }
        header { background: #001f3f; color: white; padding: 1rem; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #001f3f; color: white; }
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.85rem; font-weight: bold; }
        .pending { background: #ffeeba; color: #856404; }
        .shipped { background: #b8daff; color: #004085; }
        .delivered { background: #c3e6cb; color: #155724; }
        select { padding: 5px; border-radius: 4px; }
        .btn-view { background: #fbc02d; color: #001f3f; border: none; padding: 5px 10px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<header>
    <h1>لوحة تحكم المسؤول - إدارة الطلبات 📦</h1>
    <nav>
        <a href="admin_dashboard.php" style="color:white; margin-left:20px;">الرئيسية</a>
        <a href="logout.php" style="color:white;">خروج</a>
    </nav>
</header>

<table>
    <thead>
        <tr>
            <th>رقم الطلب</th>
            <th>اسم العميل</th>
            <th>التاريخ</th>
            <th>الإجمالي</th>
            <th>الحالة الحالية</th>
            <th>تغيير الحالة</th>
            <th>التفاصيل</th>
        </tr>
    </thead>
    <tbody>
        <?php while($order = $result->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $order['order_id']; ?></td>
            <td><?php echo htmlspecialchars($order['full_name']); ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><?php echo $order['total_amount']; ?> $</td>
            <td>
                <span class="status-badge <?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </td>
            <td>
                <!-- نموذج لتغيير الحالة  -->
                <form method="POST" style="display:inline-flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                    <select name="status">
                        <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="paid" <?php if($order['status']=='paid') echo 'selected'; ?>>Paid</option>
                        <option value="shipped" <?php if($order['status']=='shipped') echo 'selected'; ?>>Shipped</option>
                        <option value="delivered" <?php if($order['status']=='delivered') echo 'selected'; ?>>Delivered</option>
                        <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn-view">حفظ</button>
                </form>
            </td>
            <td>
                <!-- رابط لعرض العناصر داخل الطلب  -->
                <a href="admin_order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-view">عرض العناصر</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>