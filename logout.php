<?php
session_start();
session_unset(); // إزالة جميع متغيرات الجلسة
session_destroy(); // تدمير الجلسة نهائياً 
header("Location: index.php"); // العودة للصفحة الرئيسية بعد الخروج
exit();
?>
