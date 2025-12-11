<?php
// إعدادات قاعدة البيانات
$host = "localhost";       // السيرفر المحلي
$user = "root";            // اسم المستخدم لقواعد البيانات (غالباً root)
$pass = "";                // كلمة المرور (غالباً فارغة على XAMPP)
$db   = "restaurant_menu"; // اسم قاعدة البيانات

// إنشاء الاتصال
$mysqli = new mysqli($host, $user, $pass, $db);

// التحقق من الاتصال
if ($mysqli->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $mysqli->connect_error);
}

// ضبط الترميز UTF-8
$mysqli->set_charset("utf8");
?>
