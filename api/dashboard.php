<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Task.php';

header('Content-Type: application/json; charset=utf-8');

// التحقق من تسجيل الدخول
if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'יש להתחבר תחילה']);
    exit();
}

// الحصول على الإجراء المطلوب
$action = $_GET['action'] ?? '';

if(empty($action)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'الإجراء مطلوب']);
    exit();
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    $taskModel = new Task($conn);
    
    switch($action) {
        case 'get_stats':
            $user_id = $_SESSION['user_id'];
            
            // حساب الإحصائيات الحقيقية
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $total_tasks = $stmt->fetch()['total'];
            
            $stmt = $conn->prepare("SELECT COUNT(*) as completed FROM tasks WHERE user_id = ? AND status = 'Done'");
            $stmt->execute([$user_id]);
            $completed_tasks = $stmt->fetch()['completed'];
            
            $stmt = $conn->prepare("SELECT COUNT(*) as pending FROM tasks WHERE user_id = ? AND status = 'Pending'");
            $stmt->execute([$user_id]);
            $pending_tasks = $stmt->fetch()['pending'];
            
            $stmt = $conn->prepare("SELECT COUNT(*) as categories FROM categories WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $total_categories = $stmt->fetch()['categories'];
            
            $stats = [
                'total_tasks' => $total_tasks,
                'completed_tasks' => $completed_tasks,
                'pending_tasks' => $pending_tasks,
                'total_categories' => $total_categories
            ];
            
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;
            
        case 'get_recent_tasks':
            $limit = $_GET['limit'] ?? 5;
            $tasks = $taskModel->getTasksByUser($_SESSION['user_id'], 'Pending', null, null);
            $tasks = array_slice($tasks, 0, $limit);
            echo json_encode(['success' => true, 'tasks' => $tasks]);
            break;
            
        case 'get_due_tasks':
            $tasks = $taskModel->getDueTasks($_SESSION['user_id']);
            echo json_encode(['success' => true, 'tasks' => $tasks]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'פעולה לא תקינה']);
            break;
    }
    
} catch(Exception $e) {
    error_log("Dashboard API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'אירעה שגיאה בשרת']);
}
?>
