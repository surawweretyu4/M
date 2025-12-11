<?php
session_start();
require_once 'includes/db.php';

$order_id = intval($_GET['order_id'] ?? 0);
if(!$order_id){
    echo json_encode(['success' => false]);
    exit;
}

// جلب الطلب
$order = $mysqli->query("SELECT * FROM orders WHERE id=".$order_id)->fetch_assoc();
if(!$order){
    echo json_encode(['success' => false]);
    exit;
}

// جلب الأصناف المرتبطة بالطلب
$itemsRes = $mysqli->query("SELECT * FROM order_items JOIN products ON order_items.product_id=products.id WHERE order_id=".$order_id);
$items = [];
while($item = $itemsRes->fetch_assoc()){
    $items[] = [
        'name' => $item['name'],
        'quantity' => $item['quantity']
    ];
}

// تحديد الكلاس للون الحالة
$status_classes = [
    'pending' => 'status-pending',
    'preparing' => 'status-preparing',
    'completed' => 'status-completed'
];
$status_class = $status_classes[$order['status']] ?? 'status-pending';

echo json_encode([
    'success' => true,
    'customer_name' => $order['customer_name'],
    'phone' => $order['phone'],
    'address' => $order['address'],
    'status_text' => ucfirst($order['status']),
    'status_class' => $status_class,
    'items' => $items
]);
