<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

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
    $categoryController = new CategoryController();
    
    switch($action) {
        case 'create':
            $result = $categoryController->create();
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if(empty($id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'معرف الفئة مطلوب']);
                exit();
            }
            $result = $categoryController->getCategory($id);
            break;
            
        case 'list':
            $result = $categoryController->getCategories();
            break;
            
        case 'update':
            $result = $categoryController->update();
            break;
            
        case 'delete':
            $result = $categoryController->delete();
            break;
            
        case 'colors':
            $result = $categoryController->getAvailableColors();
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'פעולה לא תקינה']);
            exit();
    }
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    
} catch(Exception $e) {
    error_log("Category API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'אירעה שגיאה בשרת']);
}
?>
