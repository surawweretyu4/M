<?php
session_start();
require_once 'includes/db.php';

// رقم الطلب الحالي للمستخدم، نفترض أنه مخزن في session
$order_id = $_SESSION['last_order_id'] ?? 0;

if(!$order_id){
    echo "<p>لم يتم تقديم أي طلب بعد.</p>";
    echo '<a href="index.php">⬅ العودة للمنيو</a>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعقب الطلب</title>
<link rel="stylesheet" href="css/style.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff5e6;
    padding: 30px;
    color: #3e2f1c;
}
h1 {
    text-align: center;
    margin-bottom: 20px;
}
ul { list-style: none; padding: 0; }
li { padding: 5px 0; }
.status {
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 8px;
    display: inline-block;
}
.status-pending { background: #f39c12; color: #fff; }
.status-preparing { background: #3498db; color: #fff; }
.status-completed { background: #2ecc71; color: #fff; }
a { display: inline-block; margin-top: 20px; text-decoration: none; color: #3e2f1c; background: #ffe5d4; padding: 8px 12px; border-radius: 8px; }
a:hover { background: #ffd4b3; }

/* أصناف الطلب */
#items-list li {
    padding: 5px 0;
}
</style>
<!-- إضافة jQuery لتسهيل AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function fetchOrderStatus(){
    $.ajax({
        url: 'track_order_status.php',
        method: 'GET',
        data: { order_id: <?= $order_id ?> },
        dataType: 'json',
        success: function(data){
            if(data.success){
                $('#customer_name').text(data.customer_name);
                $('#phone').text(data.phone);
                $('#address').text(data.address);
                $('#order_status')
                    .text(data.status_text)
                    .attr('class', 'status ' + data.status_class);

                // تحديث الأصناف
                let itemsHtml = '';
                data.items.forEach(function(item){
                    itemsHtml += '<li>' + item.quantity + ' × ' + item.name + '</li>';
                });
                $('#items-list').html(itemsHtml);
            }
        }
    });
}

// تحديث كل 5 ثواني
setInterval(fetchOrderStatus, 5000);

// تحديث أول مرة عند تحميل الصفحة
$(document).ready(function(){
    fetchOrderStatus();
});
</script>
</head>
<body>

<h1>تتبع الطلب رقم #<?= $order_id ?></h1>

<p>الاسم: <span id="customer_name"></span></p>
<p>الهاتف: <span id="phone"></span></p>
<p>العنوان: <span id="address"></span></p>
<p>الحالة الحالية: <span id="order_status" class="status">جارٍ التحميل...</span></p>

<h3>تفاصيل الأصناف:</h3>
<ul id="items-list">
    <li>جارٍ التحميل...</li>
</ul>

<a href="index.php">⬅ العودة للمنيو</a>

</body>
</html>
