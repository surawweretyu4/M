<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['order_id'], $_POST['status'])){
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $mysqli->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: dashboard.php");
exit;
?>
