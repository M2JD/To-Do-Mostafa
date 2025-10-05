<?php
// إعدادات الجلسة المحسنة
if (session_status() === PHP_SESSION_NONE) {
    // إعدادات الجلسة قبل البدء
    ini_set('session.cookie_lifetime', 0); // جلسة متصفح
    ini_set('session.gc_maxlifetime', 86400); // 24 ساعة
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // HTTP
    ini_set('session.auto_start', 0);
    ini_set('session.use_strict_mode', 1);
    
    // بدء الجلسة
    session_start();
    
    // تحديث مدة الجلسة
    if (isset($_SESSION['user_id'])) {
        $_SESSION['last_activity'] = time();
    }
}
?>
