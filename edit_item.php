<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: dashboard.php");
    exit;
}

// جلب بيانات المنتج
$stmt = $mysqli->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

// معالجة التحديث
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price_input = $_POST['price'];
    // تحويل السعر لعدد صحيح إذا كان بدون كسور
    $price = (intval($price_input) == floatval($price_input)) ? intval($price_input) : floatval($price_input);
    $category = $_POST['category'];

    if(!empty($_FILES['image']['name'])){
        $image_name = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image_name);
    } else {
        $image_name = $product['image_path'];
    }

    $stmt = $mysqli->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image_path=? WHERE id=?");
    $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_name, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff5e6;
    color: #3e2f1c;
    margin: 0;
    padding: 30px;
}
h1 {
    text-align: center;
    color: #8c5e3c;
    margin-bottom: 30px;
}
form {
    max-width: 500px;
    margin: 0 auto;
    background: #fff8f0;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
label {
    display: block;
    margin: 15px 0 5px 0;
    font-weight: 600;
}
input[type="text"],
input[type="number"],
textarea,
input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #d9b38c;
    font-size: 14px;
    color: #3e2f1c;
    background: #fff5e6;
}
textarea {
    resize: vertical;
    min-height: 80px;
}
button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #b38b6d;
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover {
    background: #8c5e3c;
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #b38b6d;
    font-weight: 600;
    transition: all 0.3s ease;
}
a:hover {
    color: #8c5e3c;
}
</style>
</head>
<body>

<h1>تعديل المنتج</h1>

<form method="POST" enctype="multipart/form-data">
    <label>اسم المنتج:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

    <label>الوصف:</label>
    <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

    <label>السعر:</label>
    <input type="number" step="0.01" name="price" value="<?= (intval($product['price']) == $product['price']) ? intval($product['price']) : $product['price'] ?>" required>

    <label>الفئة:</label>
    <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>">

    <label>الصورة (اختياري لتغيير الصورة):</label>
    <input type="file" name="image">

    <button type="submit">تحديث المنتج</button>
</form>

<a href="dashboard.php">⬅ العودة للوحة التحكم</a>

</body>
</html>
