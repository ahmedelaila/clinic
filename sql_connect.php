<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Gaza');
$server_name = "localhost";
$user_name   = "root";
$password    = "";
$db_name     = "clinicdb";
$conn = mysqli_connect($server_name, $user_name, $password, $db_name);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>