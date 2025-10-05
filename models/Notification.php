<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

class Notification {
    private $conn;
    private $table_name = "notifications";
    private $settings_table = "notification_settings";

    public $id;
    public $user_id;
    public $task_id;
    public $type;
    public $title;
    public $message;
    public $sent_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // إرسال إشعار
    public function sendNotification($user_id, $task_id, $type, $title, $message) {
        // التحقق من إعدادات الإشعارات للمستخدم
        if(!$this->isNotificationEnabled($user_id, $type)) {
            return false;
        }

        // حفظ الإشعار في السجل
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, task_id=:task_id, type=:type, title=:title, message=:message";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":task_id", $task_id);
        $stmt->bindParam(":type", $type);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":message", $message);

        if($stmt->execute()) {
            // إرسال البريد الإلكتروني
            return $this->sendEmailToUser($user_id, $title, $message);
        }
        return false;
    }

    // التحقق من تفعيل نوع الإشعار للمستخدم
    private function isNotificationEnabled($user_id, $type) {
        $query = "SELECT * FROM " . $this->settings_table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
            return $settings[$type] == 1;
        }
        return false;
    }

    // إرسال البريد الإلكتروني المباشر (للاختبار)
    public function sendEmail($email, $name, $subject, $message) {
        // استخدام ملف إعداد PHPMailer
        require_once __DIR__ . '/../config/phpmailer.php';
        
        $mail = createPHPMailer();
        
        if (!$mail) {
            return false;
        }

        try {
            // المستقبل
            $mail->addAddress($email, $name);

            // محتوى البريد
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $this->getEmailTemplate($name, $message, $subject);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }

    // إرسال البريد الإلكتروني للمستخدم
    private function sendEmailToUser($user_id, $subject, $message) {
        // الحصول على بيانات المستخدم
        $userQuery = "SELECT email, username FROM users WHERE id = :user_id";
        $userStmt = $this->conn->prepare($userQuery);
        $userStmt->bindParam(":user_id", $user_id);
        $userStmt->execute();

        if($userStmt->rowCount() > 0) {
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            // استخدام الدالة الجديدة لإرسال الإيميل
            return $this->sendEmail($user['email'], $user['username'], $subject, $message);
        }
        return false;
    }

    // قالب البريد الإلكتروني
    private function getEmailTemplate($username, $message, $subject) {
        return "
        <!DOCTYPE html>
        <html dir='rtl' lang='he'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>$subject</title>
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background-color: #f8f9fa; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { padding: 30px; }
                .message { background: #f8f9fa; padding: 20px; border-radius: 8px; border-right: 4px solid #667eea; margin: 20px 0; }
                .footer { background: #6c757d; color: white; padding: 20px; text-align: center; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📋 מערכת ניהול משימות</h1>
                    <p>מערכת ניהול משימות יומיות</p>
                </div>
                <div class='content'>
                    <h2>שלום $username</h2>
                    <div class='message'>
                        <h3>$subject</h3>
                        <p>$message</p>
                    </div>
                    <p>אתה יכול לבדוק את כל המשימות שלך על ידי התחברות לחשבון שלך.</p>
                    <a href='" . BASE_URL . "dashboard.php' class='btn'>הצג משימות</a>
                </div>
                <div class='footer'>
                    <p>© 2025 מערכת ניהול משימות - כל הזכויות שמורות</p>
                    <p>אימייל זה נשלח אוטומטית ממערכת מערכת ניהול משימות</p>
                </div>
            </div>
        </body>
        </html>";
    }


    // الحصول على إعدادات الإشعارات
    public function getNotificationSettings($user_id) {
        $query = "SELECT * FROM " . $this->settings_table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    // الحصول على سجل الإشعارات
    public function getNotificationLogs($user_id, $limit = 50) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC 
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // إرسال إشعارات المهام المستحقة
    public function sendDueTaskNotifications() {
        // استخدام الوقت الصحيح
        $currentTime = date('Y-m-d H:i:s');
        $oneHourAgo = date('Y-m-d H:i:s', time() - 3600); // ساعة مضت
        
        $query = "SELECT t.*, u.email, u.username 
                  FROM tasks t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.status = 'Pending' 
                  AND t.due_date IS NOT NULL 
                  AND t.due_date <= :current_time 
                  AND t.due_date >= :one_hour_ago
                  AND t.due_notification_sent = 0"; // التحقق من عدم إرسال إشعار مسبقاً

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":current_time", $currentTime);
        $stmt->bindParam(":one_hour_ago", $oneHourAgo);
        $stmt->execute();
        $dueTasks = $stmt->fetchAll();

        $sentCount = 0;
        foreach($dueTasks as $task) {
            $title = "⏰ משימה נוכחית!";
            $message = "המשימה '{$task['title']}' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.";
            
            if($this->sendNotification($task['user_id'], $task['id'], 'task_due', $title, $message)) {
                // تحديث due_notification_sent إلى 1 بعد إرسال الإشعار
                $updateQuery = "UPDATE tasks SET due_notification_sent = 1 WHERE id = :task_id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bindParam(":task_id", $task['id']);
                $updateStmt->execute();
                
                $sentCount++;
            }
        }

        return $sentCount;
    }
    
    // إرسال إشعارات انتهاء وقت المهام
    public function sendTaskExpiredNotifications() {
        $currentTime = date('Y-m-d H:i:s');
        
        $query = "SELECT t.*, u.email, u.username 
                  FROM tasks t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.status = 'Pending' 
                  AND t.due_date IS NOT NULL 
                  AND t.due_date < :current_time
                  AND t.overdue_notification_sent = 0"; // التحقق من عدم إرسال إشعار انتهاء وقت مسبقاً

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":current_time", $currentTime);
        $stmt->execute();
        $expiredTasks = $stmt->fetchAll();

        $sentCount = 0;
        foreach($expiredTasks as $task) {
            // التحقق من إعدادات الإشعارات للمستخدم
            $settingsQuery = "SELECT * FROM notification_settings WHERE user_id = :user_id";
            $settingsStmt = $this->conn->prepare($settingsQuery);
            $settingsStmt->bindParam(":user_id", $task['user_id']);
            $settingsStmt->execute();
            
            $shouldSendEmail = false;
            if($settingsStmt->rowCount() > 0) {
                $settings = $settingsStmt->fetch(PDO::FETCH_ASSOC);
                // إرسال إشعار إذا كان مفعلاً (استخدام task_due كبديل لـ task_expired)
                if($settings['task_due'] == 1 && $settings['email_notifications'] == 1) {
                    $shouldSendEmail = true;
                }
            } else {
                // إذا لم تكن هناك إعدادات، أرسل الإشعار افتراضياً
                $shouldSendEmail = true;
            }
            
            if($shouldSendEmail) {
                $title = "⏰ זמן המשימה הסתיים!";
                $message = "המשימה '{$task['title']}' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.";
                
                // حفظ الإشعار في قاعدة البيانات
                $notifQuery = "INSERT INTO notifications 
                              SET user_id=:user_id, task_id=:task_id, type=:type, title=:title, message=:message";
                $notifStmt = $this->conn->prepare($notifQuery);
                $type = 'task_expired';
                $notifStmt->bindParam(":user_id", $task['user_id']);
                $notifStmt->bindParam(":task_id", $task['id']);
                $notifStmt->bindParam(":type", $type);
                $notifStmt->bindParam(":title", $title);
                $notifStmt->bindParam(":message", $message);
                $notifStmt->execute();
                
                // إرسال البريد الإلكتروني مباشرة
                $this->sendEmail($task['email'], $task['username'], $title, $message);
                
                // تحديث overdue_notification_sent إلى 1 بعد إرسال الإشعار
                $updateQuery = "UPDATE tasks SET overdue_notification_sent = 1 WHERE id = :task_id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bindParam(":task_id", $task['id']);
                $updateStmt->execute();
                
                $sentCount++;
            }
        }

        return $sentCount;
    }
    
    // الحصول على المهام المستحقة
    public function getDueTasks() {
        $currentTime = date('Y-m-d H:i:s', time() + 3600);
        $oneHourAgo = date('Y-m-d H:i:s', time() + 3600 - 3600); // ساعة مضت
        
        $query = "SELECT t.*, u.email, u.username 
                  FROM tasks t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.status = 'Pending' 
                  AND t.due_date IS NOT NULL 
                  AND t.due_date <= :current_time 
                  AND t.due_date >= :one_hour_ago";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":current_time", $currentTime);
        $stmt->bindParam(":one_hour_ago", $oneHourAgo);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // تحديث إعدادات الإشعارات
    public function updateNotificationSettings($user_id, $settings) {
        try {
            // التحقق من وجود الإعدادات
            $query = "SELECT * FROM " . $this->settings_table . " WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            
            if($stmt->fetch()) {
                // تحديث الإعدادات الموجودة
                $query = "UPDATE " . $this->settings_table . " 
                         SET email_notifications = :email_notifications,
                             browser_notifications = :browser_notifications,
                             in_app_notifications = :in_app_notifications,
                             sound_notifications = :sound_notifications,
                             task_created = :task_created,
                             task_updated = :task_updated,
                             task_deleted = :task_deleted,
                             task_due = :task_due,
                             check_interval = :check_interval,
                             cooldown_period = :cooldown_period,
                             show_once_per_task = :show_once_per_task,
                             disable_on_navigation = :disable_on_navigation
                         WHERE user_id = :user_id";
            } else {
                // إنشاء إعدادات جديدة
                $query = "INSERT INTO " . $this->settings_table . " 
                         SET user_id = :user_id,
                             email_notifications = :email_notifications,
                             browser_notifications = :browser_notifications,
                             in_app_notifications = :in_app_notifications,
                             sound_notifications = :sound_notifications,
                             task_created = :task_created,
                             task_updated = :task_updated,
                             task_deleted = :task_deleted,
                             task_due = :task_due,
                             check_interval = :check_interval,
                             cooldown_period = :cooldown_period,
                             show_once_per_task = :show_once_per_task,
                             disable_on_navigation = :disable_on_navigation";
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":email_notifications", $settings['email_notifications']);
            $stmt->bindParam(":browser_notifications", $settings['browser_notifications']);
            $stmt->bindParam(":in_app_notifications", $settings['in_app_notifications']);
            $stmt->bindParam(":sound_notifications", $settings['sound_notifications']);
            $stmt->bindParam(":task_created", $settings['task_created']);
            $stmt->bindParam(":task_updated", $settings['task_updated']);
            $stmt->bindParam(":task_deleted", $settings['task_deleted']);
            $stmt->bindParam(":task_due", $settings['task_due']);
            $stmt->bindParam(":check_interval", $settings['check_interval']);
            $stmt->bindParam(":cooldown_period", $settings['cooldown_period']);
            $stmt->bindParam(":show_once_per_task", $settings['show_once_per_task']);
            $stmt->bindParam(":disable_on_navigation", $settings['disable_on_navigation']);
            
            return $stmt->execute();
            
        } catch(Exception $e) {
            error_log("Failed to update notification settings: " . $e->getMessage());
            return false;
        }
    }
}
?>
