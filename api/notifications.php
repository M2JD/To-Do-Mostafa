<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Notification.php';

header('Content-Type: application/json; charset=utf-8');

// בדיקת התחברות
if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'יש להתחבר תחילה']);
    exit();
}

// קבלת הפעולה הנדרשת
$action = $_GET['action'] ?? '';

if(empty($action)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'פעולה נדרשת']);
    exit();
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    $notification = new Notification($conn);
    
    switch($action) {
        case 'get_settings':
            $settings = $notification->getNotificationSettings($_SESSION['user_id']);
            if($settings) {
                echo json_encode(['success' => true, 'settings' => $settings]);
            } else {
                echo json_encode(['success' => false, 'message' => 'הגדרות לא נמצאו']);
            }
            break;
            
        case 'update_settings':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                // בדיקת CSRF Token
                if(!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                    echo json_encode(['success' => false, 'message' => 'קוד אבטחה לא תקין']);
                    exit();
                }
                
                $settings = [
                    'task_created' => isset($_POST['task_created']) ? 1 : 0,
                    'task_updated' => isset($_POST['task_updated']) ? 1 : 0,
                    'task_deleted' => isset($_POST['task_deleted']) ? 1 : 0,
                    'task_due' => isset($_POST['task_due']) ? 1 : 0,
                    'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
                    'browser_notifications' => isset($_POST['browser_notifications']) ? 1 : 0,
                    'in_app_notifications' => isset($_POST['in_app_notifications']) ? 1 : 0,
                    'sound_notifications' => isset($_POST['sound_notifications']) ? 1 : 0,
                    'check_interval' => intval($_POST['check_interval'] ?? 5),
                    'cooldown_period' => intval($_POST['cooldown_period'] ?? 30),
                    'show_once_per_task' => isset($_POST['show_once_per_task']) ? 1 : 0,
                    'disable_on_navigation' => isset($_POST['disable_on_navigation']) ? 1 : 0
                ];
                
                if($notification->updateNotificationSettings($_SESSION['user_id'], $settings)) {
                    echo json_encode(['success' => true, 'message' => 'הגדרות התראות עודכנו בהצלחה']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'אירעה שגיאה בעדכון ההגדרות']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'שיטת בקשה לא תקינה']);
            }
            break;
            
        case 'get_logs':
            $limit = $_GET['limit'] ?? 50;
            $logs = $notification->getNotificationLogs($_SESSION['user_id'], $limit);
            echo json_encode(['success' => true, 'logs' => $logs]);
            break;
            
        case 'send_due_notifications':
            // פעולה זו לשימוש עם cron job
            $sentCount = $notification->sendDueTaskNotifications();
            $expiredCount = $notification->sendTaskExpiredNotifications();
            echo json_encode(['success' => true, 'message' => "נשלחו {$sentCount} התראות למשימות נוכחיות ו-{$expiredCount} התראות למשימות שפג תוקפן"]);
            break;
            
        case 'get_due_tasks':
            // בדיקת משימות שפג תוקפן היום
            $stmt = $conn->prepare("
                SELECT t.*, c.name as category_name 
                FROM tasks t 
                LEFT JOIN categories c ON t.category_id = c.id 
                WHERE t.user_id = ? 
                AND t.status = 'Pending' 
                AND DATE(t.due_date) = CURDATE()
                ORDER BY t.due_date ASC
            ");
            $stmt->execute([$_SESSION['user_id']]);
            $due_tasks = $stmt->fetchAll();
            
            // בדיקת משימות מאוחרות
            $stmt = $conn->prepare("
                SELECT t.*, c.name as category_name 
                FROM tasks t 
                LEFT JOIN categories c ON t.category_id = c.id 
                WHERE t.user_id = ? 
                AND t.status = 'Pending' 
                AND t.due_date < NOW()
                ORDER BY t.due_date ASC
            ");
            $stmt->execute([$_SESSION['user_id']]);
            $overdue_tasks = $stmt->fetchAll();
            
            $all_tasks = array_merge($due_tasks, $overdue_tasks);
            
            echo json_encode([
                'success' => true, 
                'tasks' => $all_tasks,
                'due_count' => count($due_tasks),
                'overdue_count' => count($overdue_tasks)
            ]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'פעולה לא תקינה']);
            break;
    }
    
} catch(Exception $e) {
    error_log("Notification API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'אירעה שגיאה בשרת']);
}
?>
