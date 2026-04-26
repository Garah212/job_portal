<?php
// إعداد الاتصال بقاعدة البيانات باستخدام MySQLi
$host = '127.0.0.1';  // اسم الخادم
$dbname = 'job_portal'; // اسم قاعدة البيانات
$username = 'root';     // اسم المستخدم
$password = 'root123';         // كلمة المرور
$port='3307';
// إنشاء الاتصال
$conn = mysqli_connect($host, $username, $password, $dbname,$port);

// التحقق من الاتصال
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>