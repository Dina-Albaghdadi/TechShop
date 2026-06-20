<?php
include 'config.php';
session_start();

// 1. فحص الصلاحية: يجب أن يكون المستخدم Admin 
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 2. معالجة تغيير رتبة المستخدم (Customer <-> Admin)
if (isset($_POST['change_role'])) {
    $uid = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
    $stmt->bind_param("si", $new_role, $uid);
    $stmt->execute();
    echo "<script>alert('تم تحديث رتبة المستخدم بنجاح');</script>";
}

// 3. معالجة حذف المستخدم مع فحص الطلبات ]
if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    
    // فحص إذا كان للمستخدم أي طلبات مسجلة في جدول orders
    $order_check = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
    $order_check->bind_param("i", $uid);
    $order_check->execute();
    $has_orders = $order_check->get_result()->fetch_assoc()['total'];

    if ($has_orders > 0) {
        // منع الحذف وإظهار تحذير إذا كان لديه طلبات 
        echo "<script>alert('تحذير: لا يمكن حذف المستخدم لأنه يمتلك طلبات مسجلة في النظام!');</script>";
    } else {
        $del_stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $del_stmt->bind_param("i", $uid);
        $del_stmt->execute();
        echo "<script>alert('تم حذف المستخدم بنجاح');</script>";
    }
}

// جلب قائمة كافة المستخدمين لعرضها في الجدول 
$users_result = $conn->query("SELECT user_id, full_name, email, role FROM users");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين - TechShop Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #001f3f; color: white; min-height: 100vh; padding: 20px; }
        .sidebar h2 { color: #fbc02d; font-size: 1.5rem; text-align: center; }
        .sidebar a { color: white; display: block; padding: 12px; text-decoration: none; border-bottom: 1px solid #003366; transition: 0.3s; }
        .sidebar a:hover { background: #003366; color: #fbc02d; }
        
        .main { flex: 1; padding: 30px; }
        h1 { color: #001f3f; border-bottom: 2px solid #fbc02d; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        th, td { padding: 15px; border: 1px solid #eee; text-align: center; }
        th { background: #001f3f; color: white; }
        
        .btn-del { background: #dc3545; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; text-decoration: none; font-size: 0.9rem; }
        .btn-del:hover { background: #a71d2a; }
        
        select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; }
        .btn-save { background: #fbc02d; color: #001f3f; border: none; padding: 6px 15px; cursor: pointer; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>

    <!-- الشريط الجانبي للوحة التحكم ] -->
    <div class="sidebar">
        <h2>TechShop Admin</h2>
        <a href="admin_dashboard.php">📊 الملخص العام</a>
        <a href="admin_products.php">🛒 إدارة المنتجات</a>
        <a href="admin_orders.php">📦 إدارة الطلبات</a>
        <a href="admin_users.php" style="color: #fbc02d;">👥 إدارة المستخدمين</a>
        <a href="admin_messages.php">✉️ الرسائل</a>
        <a href="logout.php">🚪 تسجيل الخروج</a>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main">
        <h1>إدارة المستخدمين 👥</h1>
        <p>يمكنك من هنا تعديل رتب المستخدمين أو حذف الحسابات التي لا تمتلك نشاطاً شرائياً.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>الاسم الكامل</th>
                    <th>البريد الإلكتروني</th>
                    <th>الرتبة</th>
                    <th>تغيير الصلاحية</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $users_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><strong><?php echo ucfirst($user['role']); ?></strong></td>
                    <td>
                        <!-- نموذج تغيير الرتبة  -->
                        <form method="POST" style="display:inline-flex; gap:8px;">
                            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                            <select name="role">
                                <option value="customer" <?php if($user['role']=='customer') echo 'selected'; ?>>Customer</option>
                                <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
                            </select>
                            <button type="submit" name="change_role" class="btn-save">حفظ</button>
                        </form>
                    </td>
                    <td>
                        <!-- زر الحذف  -->
                        <a href="admin_users.php?delete=<?php echo $user['user_id']; ?>" 
                           class="btn-del" 
                           onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم نهائياً؟')">حذف</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>