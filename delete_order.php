<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['order_id'])){
    $order_id = $_POST['order_id'];

    // حذف الأصناف أولاً لمنع قيود المفتاح الأجنبي
    $stmt_items = $mysqli->prepare("DELETE FROM order_items WHERE order_id=?");
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $stmt_items->close();

    // حذف الطلب
    $stmt_order = $mysqli->prepare("DELETE FROM orders WHERE id=?");
    $stmt_order->bind_param("i", $order_id);
    $stmt_order->execute();
    $stmt_order->close();
}

header("Location: dashboard.php");
exit;
?>
