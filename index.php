<?php
session_start();
require_once 'includes/db.php';

// فلترة حسب الفئة
$category_filter = $_GET['category'] ?? '';
$categories = $mysqli->query("SELECT DISTINCT category FROM products");

// بحث
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM products WHERE 1";
if($category_filter){
    $sql .= " AND category='".$mysqli->real_escape_string($category_filter)."'";
}
if($search){
    $sql .= " AND (name LIKE '%".$mysqli->real_escape_string($search)."%' OR description LIKE '%".$mysqli->real_escape_string($search)."%')";
}
$sql .= " ORDER BY created_at DESC";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>قائمة الطعام</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(145deg, #fef6f0, #ecd8c6);
    margin: 0;
    padding: 0 20px 50px 20px;
    color: #4a3b2a;
    overflow-x: hidden;
}

h1 {
    text-align: center;
    color: #6b4226;
    margin: 30px 0 25px 0;
    font-size: 44px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-shadow: 1px 1px 5px rgba(107,66,38,0.3);
}

.cart-icon {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #a57c5b, #7a4f35);
    color: #fff;
    padding: 18px;
    border-radius: 50%;
    font-size: 26px;
    cursor: pointer;
    box-shadow: 0 6px 25px rgba(0,0,0,0.35);
    transition: all 0.3s ease;
    z-index: 999;
}
.cart-icon:hover {
    background: linear-gradient(135deg, #7a4f35, #56321f);
    transform: translateY(-3px) scale(1.15);
}

.search-box {
    display: flex;
    justify-content: center;
    margin: 25px 0;
}

.search-box input[type="text"] {
    width: 55%;
    padding: 14px 22px;
    border-radius: 35px;
    border: 1px solid #c8b8a6;
    font-size: 16px;
    outline: none;
    transition: all 0.4s ease;
}

.search-box input[type="text"]:focus {
    border-color: #a57c5b;
    box-shadow: 0 0 12px rgba(165,124,91,0.3);
}

.search-box button {
    padding: 14px 28px;
    margin-left: 12px;
    border: none;
    border-radius: 35px;
    background: #a57c5b;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-box button:hover {
    background: #7a4f35;
    transform: scale(1.08);
}

.categories {
    text-align: center;
    margin-bottom: 35px;
}

.category-btn {
    display: inline-block;
    margin: 6px 14px;
    padding: 14px 28px;
    background: linear-gradient(135deg, #d6b89c, #a57c5b);
    color: #fff;
    border-radius: 35px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.35s ease;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
.category-btn:hover {
    background: linear-gradient(135deg, #a57c5b, #7a4f35);
    transform: translateY(-2px) scale(1.07);
}
.category-btn.active {
    background: linear-gradient(135deg, #7a4f35, #56321f);
    box-shadow: 0 6px 25px rgba(0,0,0,0.35);
}

/* ===== بطاقات المنتجات ===== */
.products {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 20px;
    justify-content: center;
}

.product-card {
    background: #fff6f0;
    border-radius: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    width: 230px;
    height: 360px;
    text-align: center;
    transition: transform 0.5s ease, box-shadow 0.5s ease;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(30px);
}

.product-card.show {
    opacity: 1;
    transform: translateY(0);
}

.product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 25px 25px 0 0;
    cursor: pointer;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.product-card img:hover {
    transform: scale(1.1);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.product-card h3 a {
    color: #5c3e2d;
    text-decoration: none;
    font-size: 19px;
    font-weight: 700;
    display: block;
    margin: 6px 0;
}

.product-card p.price {
    font-weight: 800;
    font-size: 17px;
    color: #7a4f35;
    margin: 5px 0;
}

.quantity-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.quantity-controls button {
    width: 40px;
    height: 40px;
    border: none;
    background: #a57c5b;
    color: #fff;
    font-weight: bold;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.25s ease;
}

.quantity-controls button:hover {
    background: #7a4f35;
    transform: scale(1.2);
}

.quantity-controls input[type=number] {
    width: 60px;
    text-align: center;
    border-radius: 12px;
    border: 1px solid #c8b8a6;
    padding: 6px;
    font-size: 16px;
}

.product-card button.add-to-cart {
    margin-top: 5px;
    padding: 12px 22px;
    background: linear-gradient(135deg, #a57c5b, #7a4f35);
    color: #fff;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 700;
    font-size: 16px;
    transition: all 0.35s ease;
}

.product-card button.add-to-cart:hover {
    background: linear-gradient(135deg, #7a4f35, #56321f);
    transform: translateY(-3px) scale(1.08);
}
</style>
</head>
<body>

<a href="cart.php" class="cart-icon" title="السلة">
    <i class="fas fa-shopping-cart"></i>
</a>

<h1>قائمة الطعام</h1>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="ابحث عن منتج..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit"><i class="fas fa-search"></i> بحث</button>
        <?php if($category_filter) echo '<input type="hidden" name="category" value="'.htmlspecialchars($category_filter).'">'; ?>
    </form>
</div>

<div class="categories">
    <a href="index.php" class="category-btn <?= $category_filter==''?'active':'' ?>">كل الفئات</a>
    <?php while($cat = $categories->fetch_assoc()): ?>
        <a href="index.php?category=<?= urlencode($cat['category']) ?>" 
           class="category-btn <?= ($category_filter==$cat['category'])?'active':'' ?>">
           <?= htmlspecialchars($cat['category']) ?>
        </a>
    <?php endwhile; ?>
</div>

<div class="products">
<?php while($product = $result->fetch_assoc()): ?>
<div class="product-card">
    <a href="product.php?id=<?= $product['id'] ?>">
        <img src="uploads/<?= $product['image_path'] ?>" alt="<?= $product['name'] ?>">
    </a>
    <div>
        <h3><a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
        <p class="price"><?= $product['price']==(int)$product['price'] ? (int)$product['price'] : $product['price'] ?> IQD</p>
    </div>

    <form method="POST" action="cart.php" class="quantity-form">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <div class="quantity-controls">
            <button type="button" class="decrease">-</button>
            <input type="number" name="quantity" value="1" min="1" readonly>
            <button type="button" class="increase">+</button>
        </div>
        <button type="submit" name="add_to_cart" class="add-to-cart">إضافة للسلة</button>
    </form>
</div>
<?php endwhile; ?>
</div>

<script>
// أزرار الكمية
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

// تأثير ظهور البطاقات
window.addEventListener('load', () => {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, i) => {
        setTimeout(() => {
            card.classList.add('show');
        }, i * 150); // تأخير متدرج لكل بطاقة
    });
});
</script>

</body>
</html>
