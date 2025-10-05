<?php
// ملف API للتعامل مع طلبات المصادقة
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// منع عرض الأخطاء في JSON
ini_set('display_errors', 0);
error_reporting(0);

// تضمين إعدادات الجلسة
require_once __DIR__ . '/../config/session.php';

// تضمين الملفات المطلوبة
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';

// دالة إرسال الاستجابة
function sendResponse($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

// دالة معالجة الأخطاء
function handleError($message) {
    sendResponse([
        'success' => false,
        'message' => $message
    ]);
}

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    handleError('طريقة طلب غير صحيحة');
}

// الحصول على نوع العملية
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    // إنشاء اتصال قاعدة البيانات
    $database = new Database();
    $pdo = $database->getConnection();
    
    switch ($action) {
        case 'login':
            // تسجيل الدخول
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                handleError('يرجى ملء جميع الحقول');
            }
            
            // البحث عن المستخدم
            $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['last_activity'] = time();
                
                // حفظ بيانات إضافية في الكوكيز كبديل
                setcookie('user_id', $user['id'], time() + 86400, '/');
                setcookie('username', $user['username'], time() + 86400, '/');
                
                sendResponse([
                    'success' => true,
                    'message' => 'התחברות בוצעה בהצלחה',
                    'redirect' => 'dashboard.php',
                    'user_id' => $user['id'],
                    'username' => $user['username']
                ]);
            } else {
                handleError('اسم المستخدم أو كلمة المرور غير صحيحة');
            }
            break;
            
        case 'register':
            // التسجيل
            $username = sanitizeInput($_POST['username'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
                handleError('يرجى ملء جميع الحقول');
            }
            
            if (!validateUsername($username)) {
                handleError('اسم المستخدم يجب أن يكون 3 أحرف على الأقل ويحتوي على أحرف وأرقام فقط');
            }
            
            if (!validateEmail($email)) {
                handleError('البريد الإلكتروني غير صحيح');
            }
            
            if (!validatePassword($password)) {
                handleError('كلمة المرور يجب أن تكون 6 أحرف على الأقل');
            }
            
            if ($password !== $confirm_password) {
                handleError('كلمات المرور غير متطابقة');
            }
            
            // التحقق من وجود المستخدم
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                handleError('اسم المستخدم أو البريد الإلكتروني موجود بالفعل');
            }
            
            // إنشاء المستخدم الجديد
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
            
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, email_notifications) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password, $email_notifications])) {
                $user_id = $pdo->lastInsertId();
                
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['last_activity'] = time();
                
                // حفظ بيانات إضافية في الكوكيز كبديل
                setcookie('user_id', $user_id, time() + 86400, '/');
                setcookie('username', $username, time() + 86400, '/');
                
                sendResponse([
                    'success' => true,
                    'message' => 'החשבון נוצר בהצלחה',
                    'redirect' => 'dashboard.php',
                    'user_id' => $user_id,
                    'username' => $username
                ]);
            } else {
                handleError('حدث خطأ أثناء إنشاء الحساب');
            }
            break;
            
        case 'logout':
            // تسجيل الخروج
            // مسح جميع متغيرات الجلسة
            $_SESSION = array();
            
            // حذف كوكيز الجلسة
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            // تدمير الجلسة
            session_destroy();
            
            // مسح الكوكيز الإضافية
            setcookie('user_id', '', time() - 3600, '/');
            setcookie('username', '', time() - 3600, '/');
            
            // إذا كان الطلب GET، إعادة توجيه مباشرة
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                header('Location: index.php');
                exit();
            }
            
            // إذا كان الطلب POST، إرسال JSON response
            sendResponse([
                'success' => true,
                'message' => 'התנתקות בוצעה בהצלחה',
                'redirect' => 'index.php'
            ]);
            break;
            
        case 'change_password':
            // שינוי סיסמה
            if (!isset($_SESSION['user_id'])) {
                handleError('יש להתחבר תחילה');
            }
            
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            // בדיקת תקינות הנתונים
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                handleError('כל השדות נדרשים');
            }
            
            if ($newPassword !== $confirmPassword) {
                handleError('הסיסמאות החדשות אינן תואמות');
            }
            
            if (strlen($newPassword) < 6) {
                handleError('הסיסמה החדשה חייבת להיות לפחות 6 תווים');
            }
            
            // בדיקת הסיסמה הנוכחית
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($currentPassword, $user['password'])) {
                handleError('הסיסמה הנוכחית לא נכונה');
            }
            
            // עדכון הסיסמה
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            
            if ($stmt->execute([$hashedPassword, $_SESSION['user_id']])) {
                sendResponse([
                    'success' => true,
                    'message' => 'הסיסמה שונתה בהצלחה'
                ]);
            } else {
                handleError('אירעה שגיאה בשינוי הסיסמה');
            }
            break;
            
        default:
            handleError('عملية غير صحيحة');
    }
    
} catch (Exception $e) {
    // تسجيل الخطأ
    error_log("Auth API Error: " . $e->getMessage());
    handleError('حدث خطأ في الخادم');
}
?>