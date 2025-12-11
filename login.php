<?php
session_start();
require_once '../includes/db.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // جلب كلمة المرور المخزنة
    $stmt = $mysqli->prepare("SELECT password FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $hashed_password = $row['password'];

        // التحقق من SHA256
        if(hash('sha256', $password) === $hashed_password){
            $_SESSION['admin_logged_in'] = true;
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "اسم المستخدم أو كلمة المرور خاطئة!";
        }
    } else {
        $message = "اسم المستخدم أو كلمة المرور خاطئة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل دخول الأدمن</title>
<style>
/* ===== تصميم الجسم ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f4e6d7, #d6b89c);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* ===== صندوق تسجيل الدخول ===== */
.login-container {
    background: #fff5e6;
    padding: 40px 50px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    width: 350px;
    text-align: center;
}

/* العنوان */
.login-container h1 {
    margin-bottom: 30px;
    color: #7a4f35;
}

/* الرسائل */
.message {
    color: #e74c3c;
    margin-bottom: 20px;
    font-weight: 600;
}

/* الحقول */
input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0 20px 0;
    border: 1px solid #ccc;
    border-radius: 12px;
    font-size: 16px;
    box-sizing: border-box;
    transition: all 0.3s ease;
}

input[type="text"]:focus,
input[type="password"]:focus {
    border-color: #b38b6d;
    box-shadow: 0 0 5px rgba(179,140,109,0.5);
    outline: none;
}

/* الزر */
button {
    width: 100%;
    padding: 12px;
    background: #b38b6d;
    border: none;
    border-radius: 12px;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

button:hover {
    background: #8c5e3c;
    transform: translateY(-2px) scale(1.02);
}

/* نص رابط ناعم (اختياري) */
.login-container p {
    margin-top: 15px;
    font-size: 14px;
    color: #5b3a24;
}
</style>
</head>
<body>

<div class="login-container">
    <h1>تسجيل دخول الأدمن</h1>
    <?php if($message) echo "<p class='message'>$message</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">تسجيل الدخول</button>
    </form>
</div>

</body>
</html>
