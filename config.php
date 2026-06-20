<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "ecommerce_db";

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>