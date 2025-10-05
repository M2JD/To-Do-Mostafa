<?php
// إعدادات الأمان الإضافية

// منع الوصول المباشر للملفات الحساسة
$sensitive_files = [
    'config/database.php',
    'config/config.php',
    'config/security.php',
    'models/',
    'controllers/',
    'logs/',
    'cron/'
];

// فحص الوصول المباشر
$current_file = $_SERVER['SCRIPT_NAME'] ?? '';
foreach($sensitive_files as $file) {
    if(strpos($current_file, $file) !== false) {
        http_response_code(403);
        die('Access denied');
    }
}

// إعدادات الأمان
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 دقيقة
define('SESSION_TIMEOUT', 86400); // 24 ساعة
define('PASSWORD_RESET_EXPIRY', 3600); // ساعة واحدة

// دالة تسجيل محاولات تسجيل الدخول الفاشلة
function logFailedLogin($username, $ip) {
    $log_file = __DIR__ . '/../logs/security.log';
    $log_entry = date('Y-m-d H:i:s') . " - Failed login attempt for user: $username from IP: $ip\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

// دالة التحقق من حظر IP
function isIPBlocked($ip) {
    $blocked_ips_file = __DIR__ . '/../logs/blocked_ips.txt';
    if(!file_exists($blocked_ips_file)) {
        return false;
    }
    
    $blocked_ips = file($blocked_ips_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return in_array($ip, $blocked_ips);
}

// دالة حظر IP
function blockIP($ip, $reason = 'Multiple failed login attempts') {
    $blocked_ips_file = __DIR__ . '/../logs/blocked_ips.txt';
    $log_entry = date('Y-m-d H:i:s') . " - IP $ip blocked. Reason: $reason\n";
    file_put_contents($blocked_ips_file, $ip . "\n", FILE_APPEND | LOCK_EX);
    file_put_contents(__DIR__ . '/../logs/security.log', $log_entry, FILE_APPEND | LOCK_EX);
}

// دالة التحقق من معدل الطلبات
function checkRateLimit($ip, $max_requests = 1000, $time_window = 3600) {
    $rate_limit_file = __DIR__ . '/../logs/rate_limit.json';
    $current_time = time();
    
    if(file_exists($rate_limit_file)) {
        $rate_data = json_decode(file_get_contents($rate_limit_file), true);
    } else {
        $rate_data = [];
    }
    
    // تنظيف البيانات القديمة
    foreach($rate_data as $check_ip => $requests) {
        $rate_data[$check_ip] = array_filter($requests, function($timestamp) use ($current_time, $time_window) {
            return ($current_time - $timestamp) < $time_window;
        });
        
        if(empty($rate_data[$check_ip])) {
            unset($rate_data[$check_ip]);
        }
    }
    
    // فحص الطلبات الحالية
    if(!isset($rate_data[$ip])) {
        $rate_data[$ip] = [];
    }
    
    $rate_data[$ip][] = $current_time;
    
    // حفظ البيانات
    file_put_contents($rate_limit_file, json_encode($rate_data), LOCK_EX);
    
    // فحص الحد الأقصى
    return count($rate_data[$ip]) <= $max_requests;
}

// دالة تنظيف البيانات من XSS
function cleanXSS($data) {
    if(is_array($data)) {
        return array_map('cleanXSS', $data);
    }
    
    return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// دالة التحقق من صحة الملف المرفوع
function validateUploadedFile($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf'], $max_size = 5242880) {
    if(!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['valid' => false, 'error' => 'ملف غير صحيح'];
    }
    
    // فحص الحجم
    if($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'حجم الملف كبير جداً'];
    }
    
    // فحص النوع
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if(!in_array($file_extension, $allowed_types)) {
        return ['valid' => false, 'error' => 'نوع الملف غير مسموح'];
    }
    
    // فحص محتوى الملف
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowed_mimes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'pdf' => 'application/pdf'
    ];
    
    if(!isset($allowed_mimes[$file_extension]) || $mime_type !== $allowed_mimes[$file_extension]) {
        return ['valid' => false, 'error' => 'نوع الملف غير صحيح'];
    }
    
    return ['valid' => true];
}

// دالة إنشاء رمز أمان عشوائي
function generateSecureToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// دالة تشفير البيانات الحساسة
function encryptSensitiveData($data, $key = null) {
    if($key === null) {
        $key = hash('sha256', 'ajenda_secret_key_2025');
    }
    
    $iv = random_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

// دالة فك تشفير البيانات
function decryptSensitiveData($encrypted_data, $key = null) {
    if($key === null) {
        $key = hash('sha256', 'ajenda_secret_key_2025');
    }
    
    $data = base64_decode($encrypted_data);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
}

// دالة التحقق من صحة الجلسة
function validateSession() {
    if(!isset($_SESSION['user_id']) || !isset($_SESSION['last_activity'])) {
        return false;
    }
    
    // فحص انتهاء صلاحية الجلسة
    if((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        session_destroy();
        return false;
    }
    
    // تحديث آخر نشاط
    $_SESSION['last_activity'] = time();
    return true;
}

// دالة تسجيل الأحداث الأمنية
function logSecurityEvent($event, $details = '') {
    $log_file = __DIR__ . '/../logs/security.log';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $user_id = $_SESSION['user_id'] ?? 'guest';
    
    $log_entry = date('Y-m-d H:i:s') . " - Event: $event | User: $user_id | IP: $ip | Details: $details | User-Agent: $user_agent\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

// تطبيق الحماية الأمنية
if(!defined('SKIP_SECURITY_CHECK')) {
    // فحص حظر IP
    $client_ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if(isIPBlocked($client_ip)) {
        http_response_code(403);
        die('Access denied - IP blocked');
    }
    
    // فحص معدل الطلبات (معطل للتطوير المحلي)
    // if(!checkRateLimit($client_ip)) {
    //     http_response_code(429);
    //     die('Too many requests');
    // }
    
    // تنظيف البيانات من XSS
    $_GET = cleanXSS($_GET);
    $_POST = cleanXSS($_POST);
    $_COOKIE = cleanXSS($_COOKIE);
    
    // التحقق من صحة الجلسة
    if(isset($_SESSION['user_id']) && !validateSession()) {
        session_destroy();
        header('Location: index.php?session_expired=1');
        exit();
    }
}
?>
