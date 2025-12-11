<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

$status_filter = $_GET['status'] ?? '';

$product_count = $mysqli->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders_pending = $mysqli->query("SELECT COUNT(*) as total FROM orders WHERE status='pending'")->fetch_assoc()['total'];

$products_result = $mysqli->query("SELECT * FROM products ORDER BY created_at DESC");

$sql_orders = "SELECT * FROM orders";
if($status_filter){
    $sql_orders .= " WHERE status='".$mysqli->real_escape_string($status_filter)."'";
}
$sql_orders .= " ORDER BY created_at DESC";
$orders_result = $mysqli->query($sql_orders);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<style>
/* ===== عام ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(145deg, #f7f1eb, #e0d6cc);
    margin: 0;
    padding: 20px;
    color: #3e2f1c;
}
h1 {
    text-align: center;
    color: #7a5234;
    margin-bottom: 30px;
    font-size: 2.2em;
}

/* ===== روابط وإحصائيات ===== */
.admin-links {
    max-width: 1100px;
    margin: 0 auto 30px auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}
.admin-links p, .admin-links button, .admin-links a {
    font-weight: 600;
    font-size: 16px;
    text-align: center;
}
.admin-links p {
    background: #fff3e0;
    padding: 12px 25px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    min-width: 160px;
}
.admin-links button, .admin-links a {
    padding: 12px 25px;
    border-radius: 15px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    color: #fff;
    transition: all 0.3s ease;
    min-width: 160px;
}
.admin-links button { background: #b38b6d; }
.admin-links button:hover { background: #8c5e3c; transform: translateY(-2px) scale(1.05); box-shadow: 0 6px 18px rgba(0,0,0,0.15); }
.admin-links a { background: #d9b38c; }
.admin-links a:hover { background: #b38b6d; transform: translateY(-2px) scale(1.05); box-shadow: 0 6px 18px rgba(0,0,0,0.15); }

/* ===== قسم المنتجات ===== */
.products-dashboard {
    display: none;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
    max-width: 1200px;
    margin: 20px auto;
}
.product-card {
    background: #fff;
    border-radius: 20px;
    width: 240px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    transition: all 0.3s ease;
}
.product-card:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 14px 30px rgba(0,0,0,0.18);
}
.product-card img {
    width: 100%;       /* عرض كامل للكارد */
    height: 150px;     /* ارتفاع ثابت */
    object-fit: cover; /* الصورة تغطي المساحة بالكامل */
    border-radius: 15px; /* حواف خفيفة ومنحنية */
    margin-bottom: 12px;
    cursor: pointer;
    transition: transform 0.3s ease;
}
.product-card img:hover { transform: scale(1.05); }
.product-card h3 { font-size: 1.2em; color: #5c3d2e; margin: 10px 0 5px; }
.product-card p { color: #6b4f3c; margin: 5px 0; }
.product-card a { display: inline-block; margin: 6px 4px 0 4px; padding: 8px 14px; border-radius: 12px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; }
.product-card a.edit { background: #d9b38c; color: #3e2f1c; }
.product-card a.edit:hover { background: #b38b6d; color: #fff; transform: translateY(-2px) scale(1.05); }
.product-card a.delete { background: #e07a5f; color: #fff; }
.product-card a.delete:hover { background: #c0392b; transform: translateY(-2px) scale(1.05); }

/* ===== قسم الطلبات ===== */
.orders-dashboard { display: none; max-width: 1200px; margin: 20px auto; }
.orders-dashboard table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    background: #fff;
}
.orders-dashboard th, .orders-dashboard td { padding: 12px; text-align: center; font-size: 14px; }
.orders-dashboard th { background: #b38b6d; color: #fff; }
.orders-dashboard tr:nth-child(even) { background: #fff3e0; }
.orders-dashboard tr:hover { background: #ffe5d4; }
.status-badge {
    padding: 6px 12px;
    border-radius: 12px;
    font-weight: 600;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
}
.status-pending { background: #e67e22; }
.status-completed { background: #27ae60; }
.delete-btn { background: #e74c3c; color: #fff; border:none; padding:6px 12px; border-radius:10px; cursor:pointer; transition:all 0.3s ease; }
.delete-btn:hover { background:#c0392b; transform:translateY(-2px) scale(1.05); }

/* ===== فلترة الطلبات ===== */
.filter-buttons a {
    padding: 6px 14px;
    margin: 5px;
    background: #d9b38c;
    color: #3e2f1c;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.filter-buttons a:hover { background: #b38b6d; color:#fff; }

/* ===== تجاوب مع الموبايل ===== */
@media (max-width: 768px){
    .product-card { width: 48%; }
}
@media (max-width: 480px){
    .product-card { width: 100%; }
    .admin-links { flex-direction: column; gap: 10px; }
}
</style>
<script>
function toggleSection(id){
    const section = document.getElementById(id);
    section.style.display = (section.style.display === 'none' || section.style.display === '') 
                            ? (id==='products-section' ? 'flex' : 'block') 
                            : 'none';
}
function changeStatus(orderId, newStatus){
    fetch('update_order_status.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`order_id=${orderId}&status=${newStatus}`
    }).then(()=> location.reload());
}
</script>
</head>
<body>

<h1>لوحة التحكم</h1>

<div class="admin-links">
    <p>عدد المنتجات: <?= $product_count ?></p>
    <p>الطلبات قيد الانتظار: <?= $orders_pending ?></p>
    <button onclick="toggleSection('products-section')">📦 عرض المنتجات</button>
    <button onclick="toggleSection('orders-section')">📝 عرض الطلبات</button>
    <a href="add_item.php">➕ إضافة منتج جديد</a>
    <a href="logout.php">🚪 تسجيل الخروج</a>
</div>

<div class="products-dashboard" id="products-section">
<?php while($product = $products_result->fetch_assoc()): ?>
<div class="product-card">
    <img src="../uploads/<?= $product['image_path'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <h3><?= htmlspecialchars($product['name']) ?></h3>
    <p>السعر: <?= $product['price'] ?> IQD</p>
    <a class="edit" href="edit_item.php?id=<?= $product['id'] ?>">✏ تعديل</a>
    <a class="delete" href="delete_item.php?id=<?= $product['id'] ?>" onclick="return confirm('هل تريد حذف هذا المنتج؟');">🗑 حذف</a>
</div>
<?php endwhile; ?>
</div>

<div class="orders-dashboard" id="orders-section">
<div class="filter-buttons">
    <a href="dashboard.php">الكل</a>
    <a href="dashboard.php?status=completed">الطلبات المكتملة</a>
    <a href="dashboard.php?status=pending">الطلبات غير المكتملة</a>
</div>

<table>
<tr>
<th>رقم الطلب</th>
<th>نوع الطلب</th>
<th>الاسم/رقم الطاولة</th>
<th>تاريخ الطلب</th>
<th>الوقت</th>
<th>الحالة</th>
<th>تفاصيل الأصناف</th>
<th>الإجمالي</th>
<th>إلغاء/حذف</th>
</tr>
<?php
date_default_timezone_set('Asia/Baghdad');
while($order = $orders_result->fetch_assoc()):
    $timestamp = strtotime($order['created_at']);
    $order_date = date('Y-m-d', $timestamp);

    $order_time = str_replace(
        ['AM', 'PM'],
        ['صباحًا', 'مساءً'],
        date('h:i A', $timestamp)
    );

    $itemsRes = $mysqli->query("SELECT * FROM order_items JOIN products ON order_items.product_id=products.id WHERE order_id=".$order['id']);
    $total_order = 0;
    $items_list = '';
    while($it = $itemsRes->fetch_assoc()){
        $subtotal = $it['quantity'] * $it['price'];
        $total_order += $subtotal;
        $items_list .= $it['quantity']." × ".$it['name']."<br>";
    }
?>
<tr>
<td><?= $order['id'] ?></td>
<td><?= $order['user_type'] ?></td>
<td><?= $order['user_type']=='table' ? $order['table_number'] : $order['customer_name'] ?></td>
<td><?= $order_date ?></td>
<td><?= $order_time ?></td>
<td>
<span class="status-badge status-<?= $order['status'] ?>" onclick="changeStatus(<?= $order['id'] ?>,'<?= $order['status']=='pending'?'completed':'pending' ?>')">
<?= $order['status']=='pending'?'غير مكتمل':'مكتمل' ?>
</span>
</td>
<td><?= $items_list ?></td>
<td><?= $total_order ?> IQD</td>
<td>
<form method="POST" action="delete_order.php" onsubmit="return confirm('هل تريد حذف هذا الطلب؟');">
    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
    <button type="submit" class="delete-btn">❌ حذف</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

</body>
</html>
