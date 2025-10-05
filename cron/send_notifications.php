<?php
/**
 * ملف cron job لإرسال الإشعارات التلقائية
 * يجب تشغيل هذا الملف كل ساعة عبر cron job
 * 
 * مثال على إعداد cron job:
 * 0 * * * * /usr/bin/php /path/to/your/project/cron/send_notifications.php
 */

// منع الوصول المباشر
if(php_sapi_name() !== 'cli' && !isset($_GET['cron_key'])) {
    die('Access denied');
}

// التحقق من مفتاح cron (اختياري للأمان)
$cron_key = 'test123'; // مفتاح بسيط للاختبار
if(isset($_GET['cron_key']) && $_GET['cron_key'] !== $cron_key) {
    die('Invalid cron key');
}

// إعداد المسار
$root_path = dirname(__DIR__);
require_once $root_path . '/config/database.php';
require_once $root_path . '/config/config.php';
require_once $root_path . '/models/Database.php';
require_once $root_path . '/models/Notification.php';

try {
    // إنشاء اتصال قاعدة البيانات
    $database = new Database();
    $conn = $database->getConnection();
    
    if(!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // إنشاء كائن الإشعارات
    $notification = new Notification($conn);
    
    // إرسال إشعارات المهام المستحقة
    $sentCount = $notification->sendDueTaskNotifications();
    
    // إرسال إشعارات انتهاء وقت المهام
    $expiredCount = $notification->sendTaskExpiredNotifications();
    
    // تسجيل النتيجة
    $logMessage = date('Y-m-d H:i:s') . " - Sent {$sentCount} due task notifications and {$expiredCount} expired task notifications\n";
    file_put_contents($root_path . '/logs/cron.log', $logMessage, FILE_APPEND | LOCK_EX);
    
    // إخراج النتيجة
    if(php_sapi_name() === 'cli') {
        echo "Cron job completed successfully. Sent {$sentCount} due notifications and {$expiredCount} expired notifications.\n";
    } else {
        echo json_encode([
            'success' => true,
            'message' => "נשלחו {$sentCount} התראות למשימות נוכחיות ו-{$expiredCount} התראות למשימות שפג תוקפן",
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
    
} catch(Exception $e) {
    $errorMessage = date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n";
    file_put_contents($root_path . '/logs/cron.log', $errorMessage, FILE_APPEND | LOCK_EX);
    
    if(php_sapi_name() === 'cli') {
        echo "Cron job failed: " . $e->getMessage() . "\n";
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'אירעה שגיאה ב-cron job: ' . $e->getMessage(),
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
}
?>
