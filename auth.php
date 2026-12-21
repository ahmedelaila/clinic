<?php
require_once __DIR__ . '/../config/db.php';

function require_role($allowed_role) {
    // التحقق من تسجيل الدخول
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: ../login.php");
        exit();
    }

    // التحقق من تطابق الدور المطلوب
    if ($_SESSION['role'] !== $allowed_role) {
        header("Location: ../login.php?error=unauthorized");
        exit();
    }
}
?>
