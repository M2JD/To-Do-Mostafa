<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../controllers/TaskController.php';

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
    echo json_encode(['success' => false, 'message' => 'פעולה נדרשת']);
    exit();
}

try {
    $taskController = new TaskController();
    
    switch($action) {
        case 'create':
            $result = $taskController->create();
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if(empty($id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'מזהה המשימה נדרש']);
                exit();
            }
            $result = $taskController->getTask($id);
            break;
            
        case 'list':
            $status = $_GET['status'] ?? null;
            $category_id = $_GET['category_id'] ?? null;
            $priority = $_GET['priority'] ?? null;
            $search = $_GET['search'] ?? null;
            $result = $taskController->getTasks($status, $category_id, $priority, $search);
            break;
            
        case 'update':
            $result = $taskController->update();
            break;
            
        case 'update_status':
            $result = $taskController->updateStatus();
            break;
            
        case 'delete':
            $result = $taskController->delete();
            break;
            
        case 'permanent_delete':
            $result = $taskController->permanentDelete();
            break;
            
        case 'restore':
            $result = $taskController->restore();
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'פעולה לא תקינה']);
            exit();
    }
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    
} catch(Exception $e) {
    error_log("Task API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'אירעה שגיאה בשרת']);
}
?>
