<?php
// نموذج المستخدم
class User {
    public $id;
    public $username;
    public $email;
    public $password;
    public $email_notifications;
    public $created_at;
    public $updated_at;
    
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // إنشاء مستخدم جديد
    public function create() {
        try {
            $query = "INSERT INTO users (username, email, password, email_notifications) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
            
            if ($stmt->execute([$this->username, $this->email, $hashed_password, $this->email_notifications])) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("User creation error: " . $e->getMessage());
            return false;
        }
    }
    
    // تسجيل الدخول
    public function login($username, $password) {
        try {
            $query = "SELECT id, username, email, password, email_notifications FROM users WHERE username = ? OR email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$username, $username]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($password, $user['password'])) {
                    $this->id = $user['id'];
                    $this->username = $user['username'];
                    $this->email = $user['email'];
                    $this->email_notifications = $user['email_notifications'];
                    return true;
                }
            }
            return false;
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }
    
    // الحصول على مستخدم بالمعرف
    public function getUserById($id) {
        try {
            $query = "SELECT id, username, email, email_notifications, created_at, updated_at FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $this->id = $user['id'];
                $this->username = $user['username'];
                $this->email = $user['email'];
                $this->email_notifications = $user['email_notifications'];
                $this->created_at = $user['created_at'];
                $this->updated_at = $user['updated_at'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Get user by ID error: " . $e->getMessage());
            return false;
        }
    }
    
    // التحقق من وجود المستخدم
    public function userExists($username, $email) {
        try {
            $query = "SELECT id FROM users WHERE username = ? OR email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$username, $email]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("User exists check error: " . $e->getMessage());
            return false;
        }
    }
    
    // تحديث إعدادات المستخدم
    public function updateSettings($user_id, $email_notifications) {
        try {
            $query = "UPDATE users SET email_notifications = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$email_notifications, $user_id]);
        } catch (PDOException $e) {
            error_log("Update settings error: " . $e->getMessage());
            return false;
        }
    }
    
    // تحديث كلمة المرور
    public function updatePassword($user_id, $new_password) {
        try {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$hashed_password, $user_id]);
        } catch (PDOException $e) {
            error_log("Update password error: " . $e->getMessage());
            return false;
        }
    }
    
    // حذف المستخدم
    public function delete($user_id) {
        try {
            $query = "DELETE FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$user_id]);
        } catch (PDOException $e) {
            error_log("Delete user error: " . $e->getMessage());
            return false;
        }
    }
    
    // الحصول على جميع المستخدمين (للمدير)
    public function getAllUsers() {
        try {
            $query = "SELECT id, username, email, email_notifications, created_at, updated_at FROM users ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get all users error: " . $e->getMessage());
            return false;
        }
    }
    
    // إحصائيات المستخدم
    public function getUserStats($user_id) {
        try {
            $stats = [];
            
            // عدد المهام
            $query = "SELECT COUNT(*) as total_tasks FROM tasks WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            $stats['total_tasks'] = $stmt->fetch()['total_tasks'];
            
            // المهام المكتملة
            $query = "SELECT COUNT(*) as completed_tasks FROM tasks WHERE user_id = ? AND status = 'Done'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            $stats['completed_tasks'] = $stmt->fetch()['completed_tasks'];
            
            // المهام المعلقة
            $query = "SELECT COUNT(*) as pending_tasks FROM tasks WHERE user_id = ? AND status = 'Pending'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            $stats['pending_tasks'] = $stmt->fetch()['pending_tasks'];
            
            // عدد الفئات
            $query = "SELECT COUNT(*) as total_categories FROM categories WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            $stats['total_categories'] = $stmt->fetch()['total_categories'];
            
            return $stats;
        } catch (PDOException $e) {
            error_log("Get user stats error: " . $e->getMessage());
            return false;
        }
    }
}
?>