<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/config/session.php';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Task.php';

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
$categoryModel = new Category($conn);
$taskModel = new Task($conn);

// الحصول على البيانات
$user_id = $_SESSION['user_id'];
$categories = $categoryModel->getCategoriesByUser($user_id);
$availableColors = Category::getAvailableColors();

include 'views/categories/categories.php';
?>
