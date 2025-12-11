<?php
session_start();
require_once 'includes/db.php';

// إعداد السلة إذا لم تكن موجودة
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// إضافة منتج للسلة من صفحة المنتجات
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $quantity = max(1, intval($_POST['quantity']));
    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity; // نجمع الكمية الجديدة
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: cart.php");
    exit;
}

// حذف منتج
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// تحديث الكمية + و -
if(isset($_GET['update_quantity'])){
    $product_id = $_GET['product_id'];
    $change = intval($_GET['quantity_change']); // +1 أو -1
    if(!isset($_SESSION['cart'][$product_id])) $_SESSION['cart'][$product_id] = 0;
    $_SESSION['cart'][$product_id] += $change;
    if($_SESSION['cart'][$product_id] < 1) $_SESSION['cart'][$product_id] = 1;
    header("Location: cart.php");
    exit;
}

// جلب بيانات المنتجات في السلة
$products_in_cart = [];
$total = 0;
if($_SESSION['cart']){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
    while($p = $res->fetch_assoc()){
        $p['quantity'] = $_SESSION['cart'][$p['id']];
        $p['subtotal'] = $p['price'] * $p['quantity'];
        $total += $p['subtotal'];
        $products_in_cart[] = $p;
    }
}

// دالة لتنسيق السعر
function formatPrice($price){
    return (intval($price) == $price) ? intval($price) : number_format($price, 2);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>السلة</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f5f0e1; /* لون خلفية ثابت */
    color: #3e2f1c;
}

/* رأس الصفحة */
header {
    background: #b38b6d;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

header h1 { margin: 0; font-size: 28px; }
header a.cart-icon { color: #fff; font-size: 24px; text-decoration: none; transition: transform 0.3s ease; }
header a.cart-icon:hover { transform: scale(1.2); }

/* رابط العودة */
.cart-link {
    display: inline-block;
    margin: 20px auto;
    color: #fff;
    background: #b38b6d;
    padding: 10px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.cart-link:hover {
    background: #8c5e3c;
    transform: translateY(-2px) scale(1.05);
}

/* جدول السلة */
table {
    width: 90%;
    max-width: 900px;
    margin: 0 auto 30px auto;
    border-collapse: collapse;
    background: #fff8f0;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

table th, table td {
    padding: 15px;
    text-align: center;
    vertical-align: middle;
}

table th { background: #d9b38c; color: #3e2f1c; font-weight: 600; }

table tr:nth-child(even){ background: rgba(211,180,140,0.1); }
table tr:hover { background: rgba(211,180,140,0.2); }

/* صور المنتجات */
.product-img { width: 80px; height: 80px; border-radius: 10px; object-fit: cover; transition: transform 0.3s ease; }
.product-img:hover { transform: scale(1.1); }

/* أزرار الكمية + و - */
.qty-btn { padding: 5px 10px; font-size: 16px; cursor: pointer; background: #b38b6d; color: #fff; border: none; border-radius: 8px; transition: all 0.3s ease; }
.qty-btn:hover { background: #8c5e3c; transform: translateY(-2px) scale(1.05); }

/* زر الحذف */
.remove-btn { color: #e27c5d; font-size: 20px; text-decoration: none; transition: transform 0.2s ease; }
.remove-btn:hover { transform: scale(1.2); color: #c75e3c; }

/* زر إتمام الطلب عصري وصغير الحجم مركزي */
.checkout-btn {
    display: block;
    margin: 30px auto;
    background: linear-gradient(135deg, #c7a184, #a67c5b);
    color: #fff;
    padding: 12px 24px;
    border-radius: 25px;
    font-weight: 700;
    text-decoration: none;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    font-size: 16px;
    width: fit-content;
    min-width: 150px;
}
.checkout-btn:hover {
    background: linear-gradient(135deg, #a67c5b, #7e5b42);
    transform: translateY(-3px) scale(1.05);
}

p { text-align: center; font-size: 18px; color: #5c4430; }
</style>
<script>
function updateQuantity(productId, change){
    window.location.href = `cart.php?update_quantity=1&product_id=${productId}&quantity_change=${change}`;
}
</script>
</head>
<body>

<header>
    <h1>🍽 menu</h1>
    <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i></a>
</header>

<h1 style="text-align:center; margin-top:20px;">السلة</h1>
<a href="index.php" class="cart-link">⬅ العودة للمنيو</a>

<?php if(!$products_in_cart): ?>
<p>السلة فارغة!</p>
<?php else: ?>
<table>
<tr>
<th>صورة</th>
<th>المنتج</th>
<th>الكمية</th>
<th>السعر</th>
<th>الإجمالي</th>
<th>حذف</th>
</tr>
<?php foreach($products_in_cart as $p): ?>
<tr>
<td><img src="uploads/<?= $p['image_path'] ?>" alt="<?= $p['name'] ?>" class="product-img"></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td>
    <button class="qty-btn" onclick="updateQuantity(<?= $p['id'] ?>, -1)">-</button>
    <?= $p['quantity'] ?>
    <button class="qty-btn" onclick="updateQuantity(<?= $p['id'] ?>, 1)">+</button>
</td>
<td><?= formatPrice($p['price']) ?> IQD</td>
<td><?= formatPrice($p['subtotal']) ?> IQD</td>
<td><a href="?remove=<?= $p['id'] ?>" class="remove-btn">❌</a></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="4"><strong>الإجمالي</strong></td>
<td colspan="2"><strong><?= formatPrice($total) ?> IQD</strong></td>
</tr>
</table>

<a href="checkout.php" class="checkout-btn">✅ إتمام الطلب</a>
<?php endif; ?>

</body>
</html>
