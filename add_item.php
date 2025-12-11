<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    // تخزين السعر كعدد صحيح إذا ما فيه كسور
    $price = (intval($price) == $price) ? intval($price) : floatval($price);
    $category = $_POST['category'];

    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = "../uploads/";
    $target_file = $upload_dir . basename($image_name);

    if(move_uploaded_file($tmp_name, $target_file)){
        $stmt = $mysqli->prepare("INSERT INTO products (name, description, price, category, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_name);
        $stmt->execute();
        $stmt->close();
        $message = "تم إضافة المنتج بنجاح!";
    } else {
        $message = "فشل رفع الصورة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة منتج جديد</title>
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

.message {
    text-align: center;
    padding: 12px 20px;
    background: #dff0d8;
    color: #3e6b3e;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 600;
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

<h1>إضافة منتج جديد</h1>
<?php if($message) echo "<p class='message'>$message</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <label>اسم المنتج:</label>
    <input type="text" name="name" required>

    <label>الوصف:</label>
    <textarea name="description" required></textarea>

    <label>السعر:</label>
    <input type="number" step="0.01" name="price" required>

    <label>الفئة:</label>
    <input type="text" name="category">

    <label>الصورة:</label>
    <input type="file" name="image" required>

    <button type="submit">إضافة المنتج</button>
</form>

<a href="dashboard.php">⬅ العودة للوحة التحكم</a>

</body>
</html>
