<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/config/session.php';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/Notification.php';

// التحقق من تسجيل الدخول
$authController = new AuthController();
if(!$authController->isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$user = $authController->getCurrentUser();

// إنشاء كائن الإشعارات
$database = new Database();
$conn = $database->getConnection();
$notificationModel = new Notification($conn);

// الحصول على إعدادات الإشعارات
$notificationSettings = $notificationModel->getNotificationSettings($_SESSION['user_id']);
if (!$notificationSettings) {
    $notificationSettings = [
        'task_created' => 1,
        'task_updated' => 1,
        'task_deleted' => 1,
        'task_due' => 1,
        'email_notifications' => 1,
        'browser_notifications' => 1,
        'in_app_notifications' => 1,
        'sound_notifications' => 1
    ];
}

$notificationLogs = $notificationModel->getNotificationLogs($_SESSION['user_id'], 20);
if (!$notificationLogs) {
    $notificationLogs = [];
}

// الحصول على إحصائيات المستخدم
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_tasks,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_tasks,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_tasks
    FROM tasks 
    WHERE user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$userStats = $stmt->fetch();

// إضافة الإحصائيات إلى كائن المستخدم
$user->total_tasks = $userStats['total_tasks'] ?? 0;
$user->completed_tasks = $userStats['completed_tasks'] ?? 0;
$user->pending_tasks = $userStats['pending_tasks'] ?? 0;

include 'views/settings/settings.php';
?>
