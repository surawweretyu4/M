<?php
session_start();
require_once 'includes/db.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$res = $mysqli->query("SELECT * FROM products WHERE id=$id");
if($res->num_rows == 0){
    echo "المنتج غير موجود!";
    exit;
}

$product = $res->fetch_assoc();

function formatPrice($price){
    return (intval($price) == $price) ? intval($price) : number_format($price, 2);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4e1d2;
    color: #4b3a2f;
    margin: 0;
    padding: 0;
    text-align: center;
}

/* الهيدر */
header {
    background: linear-gradient(90deg, #b99779, #d2a679);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 100;
    transition: background 0.3s ease;
}
header h1 { margin: 0; font-size: 28px; font-weight: 700; }
header a.cart-icon { color: #fff; font-size: 28px; text-decoration: none; transition: transform 0.3s ease; }
header a.cart-icon:hover { transform: scale(1.3); color: #fff9f0; }

/* الحاوية */
.container {
    max-width: 1000px;
    margin: 50px auto;
    background-color: #fffaf4;
    padding: 30px;
    border-radius: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    display: flex;
    gap: 40px;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: wrap;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.container:hover { transform: translateY(-5px); box-shadow: 0 25px 60px rgba(0,0,0,0.2); }

/* الصورة */
.product-img {
    flex: 1 1 320px;
    max-width: 380px;
    height: 380px;
    object-fit: cover;
    border-radius: 25px;
    background-color: #f9f2ed;
    padding: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-img:hover { transform: scale(1.08) rotate(1deg); box-shadow: 0 15px 35px rgba(0,0,0,0.25); }

/* التفاصيل */
.details {
    flex: 2 1 450px;
    text-align: right;
}
.details h2 { font-size: 32px; margin-top: 0; color: #6b4a35; font-weight: 800; }
.details p.description { font-size: 17px; margin-bottom: 15px; line-height: 1.6; color: #5a3e2b; }
.details p.price { font-weight: 900; font-size: 22px; margin-bottom: 25px; color: #a67c5b; }

/* الفورم */
form {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    justify-content: center;
}

/* أزرار الكمية */
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 12px;
}
.quantity-controls button {
    width: 45px; height: 45px;
    border: none;
    background: linear-gradient(145deg, #a67c5b, #c39f7b);
    color: #fff; font-size: 18px; font-weight: bold;
    border-radius: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
.quantity-controls button:hover { background: linear-gradient(145deg, #8c5e3c, #a67c5b); transform: scale(1.2) rotate(-3deg); }
.quantity-controls input[type=number] {
    width: 70px; text-align: center;
    border-radius: 15px;
    border: 1px solid #c8b8a6;
    padding: 8px;
    font-size: 16px;
    box-shadow: inset 0 3px 5px rgba(0,0,0,0.1);
}

/* زر الإضافة */
form button[type=submit] {
    padding: 14px 32px;
    background: linear-gradient(145deg, #a67c5b, #c39f7b);
    color: #fff;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 800;
    font-size: 17px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
form button[type=submit]:hover { background: linear-gradient(145deg, #8c5e3c, #a67c5b); transform: translateY(-3px) scale(1.08); }

/* رابط العودة */
.back-link {
    display: inline-block; margin-top: 30px;
    color: #fff;
    background: linear-gradient(145deg, #c09a7e, #b58463);
    padding: 14px 32px;
    border-radius: 30px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}
.back-link:hover { background: linear-gradient(145deg, #a48066, #8c5e3c); transform: translateY(-3px) scale(1.08); }

/* تهيئة الموبايل */
@media (max-width: 768px) {
    .container { flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
    .details { flex: unset; width: 100%; text-align: center; }
    form { justify-content: center; }
}
</style>
</head>
<body>

<header>
    <h1>🍽menu</h1>
    <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i></a>
</header>

<div class="container">
    <img src="uploads/<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
    <div class="details">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p class="description"><?= htmlspecialchars($product['description']) ?></p>
        <p class="price">السعر: <?= formatPrice($product['price']) ?> IQD</p>

        <form method="POST" action="cart.php" class="quantity-form">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <div class="quantity-controls">
                <button type="button" class="decrease">-</button>
                <input type="number" name="quantity" value="1" min="1" readonly>
                <button type="button" class="increase">+</button>
            </div>
            <button type="submit" name="add_to_cart"> إضافة للسلة</button>
        </form>
    </div>
</div>

<a href="index.php" class="back-link">⬅ العودة للمنيو</a>

<script>
document.querySelectorAll('.quantity-form').forEach(form => {
    const input = form.querySelector('input[name="quantity"]');
    const btnIncrease = form.querySelector('.increase');
    const btnDecrease = form.querySelector('.decrease');

    btnIncrease.addEventListener('click', () => {
        input.value = parseInt(input.value) + 1;
    });

    btnDecrease.addEventListener('click', () => {
        if(parseInt(input.value) > 1){
            input.value = parseInt(input.value) - 1;
        }
    });
});
</script>

</body>
</html>

