<?php
session_start();
require_once 'includes/db.php';
if(!isset($_SESSION['admin_logged_in'])) exit;

$res = $mysqli->query("SELECT COUNT(*) as total FROM orders WHERE status='pending'");
$new_orders = $res->fetch_assoc()['total'];
echo json_encode(['new' => $new_orders]);
