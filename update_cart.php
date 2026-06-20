<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_id'])) {
    $cart_id = intval($_POST['cart_id']);
    $new_qty = intval($_POST['quantity']);

    if ($new_qty > 0) {
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND user_id = ?");
        $stmt->bind_param("iii", $new_qty, $cart_id, $_SESSION['user_id']);
        $stmt->execute();
    }
}
header("Location: cart.php");
exit();