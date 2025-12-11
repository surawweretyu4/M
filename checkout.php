<?php
require_once 'includes/db.php';
$theme_res = $mysqli->query("SELECT value FROM settings WHERE name='theme'");
$theme = $theme_res->fetch_assoc()['value'] ?? 'brown';

session_start();

if(empty($_SESSION['cart'])){
    header("Location: index.php");
    exit;
}

$total = 0;
$cart_items = [];
$ids = implode(',', array_keys($_SESSION['cart']));
$res = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
while($p = $res->fetch_assoc()){
    $p['quantity'] = $_SESSION['cart'][$p['id']];
    $p['subtotal'] = $p['price'] * $p['quantity'];
    $total += $p['subtotal'];
    $cart_items[] = $p;
}

$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $table_number = $_POST['table_number'] ?? null;
    if(!$table_number){
        $message = "يرجى إدخال رقم الطاولة.";
    } else {
        $user_type = 'table';
        $stmt = $mysqli->prepare("INSERT INTO orders (user_type, table_number, total_price) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $user_type, $table_number, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        foreach($cart_items as $item){
            $stmt2 = $mysqli->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt2->execute();
            $stmt2->close();
        }

        $_SESSION['cart'] = [];
        $_SESSION['last_order_id'] = $order_id;
        header("Location: order_success.php?id=$order_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إتمام الطلب</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    text-align: center;
    <?php if($theme === 'brown'): ?>
        background-color: #f4e1d2; /* لون ثابت دافئ */
        color: #4b3a2f;
    <?php elseif($theme === 'beige'): ?>
        background-color: #f5f5dc;
        color: #5a4b3b;
    <?php elseif($theme === 'dark'): ?>
        background-color: #222;
        color: #fff;
    <?php elseif($theme === 'light'): ?>
        background-color: #fff;
        color: #333;
    <?php endif; ?>
}

/* العنوان */
h1 {
    margin: 40px 0 30px;
    font-size: 36px;
    font-weight: 800;
    color: #7b4b2b;
}

/* رابط العودة */
a.back-link {
    display: inline-block;
    margin: 0 0 30px 0;
    color: #fff;
    background-color: #c09a7e;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}
a.back-link:hover {
    background-color: #a48066;
    transform: translateY(-2px) scale(1.05);
}

/* الفورم */
form {
    max-width: 500px;
    margin: 0 auto 50px;
    background-color: #fffaf4;
    padding: 30px;
    border-radius: 25px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
    text-align: center;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

input[type="text"] {
    width: 100%;
    padding: 14px;
    margin-bottom: 20px;
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-size: 16px;
}

h3 {
    margin-bottom: 10px;
    color: #7b4b2b;
}

button {
    background-color: #a67c5b; /* لون ثابت عصري */
    color: #fff;
    border: none;
    padding: 14px 28px;
    font-size: 18px;
    font-weight: 700;
    border-radius: 25px;
    cursor: pointer;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    margin-top: 15px;
}
button:hover {
    background-color: #8c5e3c;
    transform: translateY(-2px) scale(1.05);
}

/* رسالة الخطأ */
.message {
    text-align: center;
    color: red;
    font-weight: bold;
    margin-bottom: 20px;
}

/* تهيئة الموبايل */
@media (max-width: 768px) {
    form { width: 90%; padding: 20px; }
}
</style>
</head>
<body>

<h1>إتمام الطلب</h1>
<a href="cart.php" class="back-link">⬅ العودة للسلة</a>

<?php if($message): ?>
<p class="message"><?= $message ?></p>
<?php endif; ?>

<form method="POST">
    <h3>رقم الطاولة:</h3>
    <label>أدخل رقم الطاولة:</label>
    <input type="text" name="table_number" placeholder="رقم الطاولة" required>

    <h3>إجمالي المبلغ: <?= $total ?> IQD</h3>
    <button type="submit">✅ إرسال الطلب</button>
</form>

</body>
</html>
