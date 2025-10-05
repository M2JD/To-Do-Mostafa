<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $conn;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->user = new User($this->conn);
    }

    // تسجيل الدخول
    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // التحقق من صحة البيانات
            if(empty($username) || empty($password)) {
                return ['success' => false, 'message' => 'יש למלא את כל השדות'];
            }

            // محاولة تسجيل الدخول
            if($this->user->login($username, $password)) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['email'] = $this->user->email;
                
                return ['success' => true, 'message' => 'התחברות בוצעה בהצלחה', 'redirect' => 'dashboard.php'];
            } else {
                return ['success' => false, 'message' => 'שם המשתמש או הסיסמה לא נכונים'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // التسجيل
    public function register() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            $username = sanitizeInput($_POST['username'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // التحقق من صحة البيانات
            if(empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
                return ['success' => false, 'message' => 'יש למלא את כל השדות'];
            }

            if(!validateUsername($username)) {
                return ['success' => false, 'message' => 'שם המשתמש חייב להיות לפחות 3 תווים ולהכיל אותיות ומספרים בלבד'];
            }

            if(!validateEmail($email)) {
                return ['success' => false, 'message' => 'האימייל לא תקין'];
            }

            if(!validatePassword($password)) {
                return ['success' => false, 'message' => 'הסיסמה חייבת להיות לפחות 6 תווים'];
            }

            if($password !== $confirm_password) {
                return ['success' => false, 'message' => 'הסיסמאות לא תואמות'];
            }

            // التحقق من وجود المستخدم
            if($this->user->userExists($username, $email)) {
                return ['success' => false, 'message' => 'שם המשתמש או האימייל כבר קיימים'];
            }

            // إنشاء المستخدم الجديد
            $this->user->username = $username;
            $this->user->email = $email;
            $this->user->password = $password;
            $this->user->email_notifications = isset($_POST['email_notifications']) ? 1 : 0;

            if($this->user->create()) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['email'] = $this->user->email;
                
                return ['success' => true, 'message' => 'החשבון נוצר בהצלחה', 'redirect' => 'dashboard.php'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה ביצירת החשבון'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // تسجيل الخروج
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'התנתקות בוצעה בהצלחה', 'redirect' => 'index.php'];
    }

    // التحقق من حالة تسجيل الدخول
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // الحصول على بيانات المستخدم الحالي
    public function getCurrentUser() {
        if($this->isLoggedIn()) {
            if($this->user->getUserById($_SESSION['user_id'])) {
                return $this->user;
            }
        }
        return null;
    }

    // تحديث إعدادات المستخدم
    public function updateSettings() {
        if($_SERVER['REQUEST_METHOD'] === 'POST' && $this->isLoggedIn()) {
            // التحقق من CSRF Token

            $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;

            if($this->user->updateSettings($_SESSION['user_id'], $email_notifications)) {
                $_SESSION['email_notifications'] = $email_notifications;
                return ['success' => true, 'message' => 'ההגדרות עודכנו בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה בעדכון ההגדרות'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // تغيير كلمة المرور
    public function changePassword() {
        if($_SERVER['REQUEST_METHOD'] === 'POST' && $this->isLoggedIn()) {
            // التحقق من CSRF Token

            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // التحقق من صحة البيانات
            if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
                return ['success' => false, 'message' => 'יש למלא את כל השדות'];
            }

            if(!validatePassword($new_password)) {
                return ['success' => false, 'message' => 'הסיסמה החדשה חייבת להיות לפחות 6 תווים'];
            }

            if($new_password !== $confirm_password) {
                return ['success' => false, 'message' => 'הסיסמאות החדשות לא תואמות'];
            }

            // التحقق من كلمة المرور الحالية
            $userQuery = "SELECT password FROM users WHERE id = :id";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(":id", $_SESSION['user_id']);
            $userStmt->execute();

            if($userStmt->rowCount() > 0) {
                $user = $userStmt->fetch(PDO::FETCH_ASSOC);
                if(password_verify($current_password, $user['password'])) {
                    // تحديث كلمة المرور
                    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE users SET password = :password WHERE id = :id";
                    $updateStmt = $this->conn->prepare($updateQuery);
                    $updateStmt->bindParam(":password", $new_password_hash);
                    $updateStmt->bindParam(":id", $_SESSION['user_id']);

                    if($updateStmt->execute()) {
                        return ['success' => true, 'message' => 'הסיסמה שונתה בהצלחה'];
                    } else {
                        return ['success' => false, 'message' => 'אירעה שגיאה בשינוי הסיסמה'];
                    }
                } else {
                    return ['success' => false, 'message' => 'הסיסמה הנוכחית לא נכונה'];
                }
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }
}
?>
