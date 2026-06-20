<?php
include 'config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

if (isset($_GET['read'])) {
    $mid = intval($_GET['read']);
    $conn->query("UPDATE contacts SET is_read=1 WHERE message_id=$mid");
}

$msgs = $conn->query("SELECT * FROM contacts ORDER BY submitted_at DESC");
?>
<!-- عرض الرسائل في جدول مع زر "تحديد كمقروء" وزر "حذف" -->