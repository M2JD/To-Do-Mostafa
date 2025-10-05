<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/config/session.php';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/Task.php';
require_once __DIR__ . '/models/Category.php';

// التحقق من تسجيل الدخول
$authController = new AuthController();
if(!$authController->isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$user = $authController->getCurrentUser();

// إنشاء كائنات النماذج
$database = new Database();
$conn = $database->getConnection();
$taskModel = new Task($conn);
$categoryModel = new Category($conn);

// الحصول على المعاملات
$user_id = $_SESSION['user_id'];
$status = $_GET['status'] ?? 'Pending';
$category_id = $_GET['category_id'] ?? null;
$priority = $_GET['priority'] ?? null;
$search = $_GET['search'] ?? '';

// الحصول على البيانات
$tasks = [];
if($search) {
    $tasks = $taskModel->searchTasks($user_id, $search, $status);
} else {
    $tasks = $taskModel->getTasksByUser($user_id, $status, $category_id, $priority);
}

$categories = $categoryModel->getCategoriesByUser($user_id);
$stats = $taskModel->getTaskStats($user_id);

include 'views/tasks/tasks.php';
?>
