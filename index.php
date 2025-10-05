<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/config/session.php';

// إذا كان المستخدم مسجل دخول (الجلسة أو الكوكيز)، توجيهه للوحة التحكم
if (isset($_SESSION['user_id']) || isset($_COOKIE['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// إذا لم يكن مسجل دخول، عرض صفحة تسجيل الدخول
include 'views/auth/login.php';
?>
