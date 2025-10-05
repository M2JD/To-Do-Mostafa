<?php
// تضمين الحماية الأمنية
require_once __DIR__ . '/security.php';

// إعدادات المنطقة الزمنية
date_default_timezone_set('Asia/Jerusalem');
function getCurrentTime() {
    return date('Y-m-d H:i:s'); // الوقت الحالي بدون إضافة
}

// إعدادات التطبيق
define('APP_NAME', 'מערכת ניהול משימות');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/WebMostafa/');

// إعدادات البريد الإلكتروني
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'gmail@gmail.com'); // إيميلك
define('SMTP_PASSWORD', 'App_Password'); // كلمة مرور التطبيق
define('FROM_EMAIL', 'gmail@gmail.com');
define('FROM_NAME', 'מערכת ניהול משימות');

// إعدادات الأمان
define('CSRF_TOKEN_NAME', 'csrf_token');

// إعدادات أخرى
define('MAX_TASKS_PER_USER', 1000);
define('PASSWORD_MIN_LENGTH', 6);
define('USERNAME_MIN_LENGTH', 3);

// دالة إنشاء CSRF Token
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// دالة التحقق من CSRF Token
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// دالة تنظيف البيانات
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// دالة التحقق من صحة البريد الإلكتروني
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// دالة التحقق من قوة كلمة المرور
function validatePassword($password) {
    return strlen($password) >= PASSWORD_MIN_LENGTH;
}

// دالة التحقق من اسم المستخدم
function validateUsername($username) {
    return strlen($username) >= USERNAME_MIN_LENGTH && preg_match('/^[a-zA-Z0-9_]+$/', $username);
}
?>
