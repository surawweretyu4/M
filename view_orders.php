<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

// تغيير الحالة باستخدام POST
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $mysqli->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    $stmt->close();
    header("Location: orders.php"); // إعادة تحميل الصفحة بعد التحديث
    exit;
}

$result = $mysqli->query("SELECT * FROM orders ORDER BY created_at DESC");
$status_colors = [
    'pending' => '#f39c12',      
    'preparing' => '#3498db',    
    'completed' => '#2ecc71',    
];
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>عرض الطلبات</title>
<link rel="stylesheet" href="../css/style.css">
<style>
/* تصميم مشابه السابق */
body { background: linear-gradient(135deg, #a1c4fd, #c2e9fb); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; }
h1 { text-align: center; color: #1b1b2f; margin-bottom: 25px; }
a.back-btn { text-decoration: none; color: #fff; background: #3498db; padding: 10px 20px; border-radius: 12px; font-weight: 600; }
table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.95); border-radius: 15px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.15); margin-top: 20px; }
table th, table td { padding: 12px; text-align: center; vertical-align: middle; }
table th { background: #ff6b81; color: #fff; font-weight: 600; }
table tr:nth-child(even){ background: rgba(0,0,0,0.03); }
table tr:hover { background: rgba(255,107,129,0.1); }
.current-status { padding: 6px 10px; border-radius: 8px; color: #fff; font-weight: 600; display: inline-block; }
form { display: inline; }
button.status-btn { padding: 6px 10px; border: none; border-radius: 8px; color: #fff; font-weight: 600; cursor: pointer; margin: 2px; }
.status-pending { background: #f39c12; }
.status-preparing { background: #3498db; }
.status-completed { background: #2ecc71; }
button.status-btn:hover { transform: translateY(-2px) scale(1.05); }
</style>
</head>
<body>
<h1>الطلبات</h1>
<a href="dashboard.php" class="back-btn">⬅ العودة للوحة التحكم</a>

<table>
<tr>
<th>رقم الطلب</th>
<th>نوع الطلب</th>
<th>الاسم/رقم الطاولة</th>
<th>الهاتف/العنوان</th>
<th>المجموع</th>
<th>الحالة الحالية</th>
<th>تفاصيل الأصناف</th>
<th>تغيير الحالة</th>
</tr>
<?php while($order = $result->fetch_assoc()): ?>
<tr>
<td><?= $order['id'] ?></td>
<td><?= $order['user_type'] ?></td>
<td><?= $order['user_type']=='table' ? $order['table_number'] : $order['customer_name'] ?></td>
<td><?= $order['user_type']=='table' ? '-' : ($order['phone'].' / '.$order['address']) ?></td>
<td><?= $order['total_price'] ?> IQD</td>
<td>
    <span class="current-status" style="background: <?= $status_colors[$order['status']] ?>">
        <?= ucfirst($order['status']) ?>
    </span>
</td>
<td>
<?php
$itemsRes = $mysqli->query("SELECT * FROM order_items JOIN products ON order_items.product_id=products.id WHERE order_id=".$order['id']);
while($it = $itemsRes->fetch_assoc()){
    echo $it['quantity']." × ".$it['name']."<br>";
}
?>
</td>
<td>
<form method="POST">
<input type="hidden" name="order_id" value="<?= $order['id'] ?>">
<button type="submit" name="update_status" value="pending" class="status-btn status-pending">قيد الانتظار</button>
<button type="submit" name="update_status" value="preparing" class="status-btn status-preparing">قيد التحضير</button>
<button type="submit" name="update_status" value="completed" class="status-btn status-completed">تم الإنجاز</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
