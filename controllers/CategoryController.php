<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryController {
    private $conn;
    private $category;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->category = new Category($this->conn);
    }

    // إنشاء فئة جديدة
    public function create() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $name = sanitizeInput($_POST['name'] ?? '');
            $color = sanitizeInput($_POST['color'] ?? '#007bff');

            // التحقق من صحة البيانات
            if(empty($name)) {
                return ['success' => false, 'message' => 'اسم الفئة مطلوب'];
            }

            if(strlen($name) < 2) {
                return ['success' => false, 'message' => 'שם הקטגוריה חייב להיות לפחות 2 תווים'];
            }

            // التحقق من وجود فئة بنفس الاسم
            if($this->category->categoryExists($name, $_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'يوجد فئة بنفس الاسم بالفعل'];
            }

            // التحقق من صحة اللون
            if(!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $color = '#007bff';
            }

            // إعداد بيانات الفئة
            $this->category->user_id = $_SESSION['user_id'];
            $this->category->name = $name;
            $this->category->color = $color;

            if($this->category->create()) {
                return ['success' => true, 'message' => 'הקטגוריה נוצרה בהצלחה', 'category_id' => $this->category->id];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה ביצירת הקטגוריה'];
            }
        }
        return ['success' => false, 'message' => 'طريقة طلب غير صحيحة'];
    }

    // الحصول على الفئات
    public function getCategories() {
        if(!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'יש להתחבר תחילה'];
        }

        $categories = $this->category->getCategoriesByUser($_SESSION['user_id']);
        return ['success' => true, 'categories' => $categories];
    }

    // الحصول على فئة واحدة
    public function getCategory($id) {
        if(!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'יש להתחבר תחילה'];
        }

        $category = $this->category->getCategoryById($id, $_SESSION['user_id']);
        
        if($category) {
            return ['success' => true, 'category' => $category];
        } else {
            return ['success' => false, 'message' => 'הקטגוריה לא קיימת'];
        }
    }

    // تحديث فئة
    public function update() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_POST['id'] ?? '';
            $name = sanitizeInput($_POST['name'] ?? '');
            $color = sanitizeInput($_POST['color'] ?? '#007bff');

            // التحقق من وجود الفئة
            $existingCategory = $this->category->getCategoryById($id, $_SESSION['user_id']);
            if(!$existingCategory) {
                return ['success' => false, 'message' => 'הקטגוריה לא קיימת'];
            }

            // التحقق من صحة البيانات
            if(empty($name)) {
                return ['success' => false, 'message' => 'اسم الفئة مطلوب'];
            }

            if(strlen($name) < 2) {
                return ['success' => false, 'message' => 'שם הקטגוריה חייב להיות לפחות 2 תווים'];
            }

            // التحقق من وجود فئة بنفس الاسم (عدا الفئة الحالية)
            if($this->category->categoryExists($name, $_SESSION['user_id'], $id)) {
                return ['success' => false, 'message' => 'يوجد فئة بنفس الاسم بالفعل'];
            }

            // التحقق من صحة اللون
            if(!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $color = '#007bff';
            }

            // إعداد بيانات الفئة
            $this->category->id = $id;
            $this->category->user_id = $_SESSION['user_id'];
            $this->category->name = $name;
            $this->category->color = $color;

            if($this->category->update()) {
                return ['success' => true, 'message' => 'הקטגוריה עודכנה בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה בעדכון הקטגוריה'];
            }
        }
        return ['success' => false, 'message' => 'طريقة طلب غير صحيحة'];
    }

    // حذف فئة
    public function delete() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';

            if(empty($id)) {
                return ['success' => false, 'message' => 'معرف الفئة مطلوب'];
            }

            // التحقق من وجود الفئة
            $existingCategory = $this->category->getCategoryById($id, $_SESSION['user_id']);
            if(!$existingCategory) {
                return ['success' => false, 'message' => 'הקטגוריה לא קיימת'];
            }

            if($this->category->delete($id, $_SESSION['user_id'])) {
                return ['success' => true, 'message' => 'הקטגוריה נמחקה בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'لا يمكن حذف الفئة لوجود مهام مرتبطة بها'];
            }
        }
        return ['success' => false, 'message' => 'طريقة طلب غير صحيحة'];
    }

    // الحصول على الألوان المتاحة
    public function getAvailableColors() {
        return ['success' => true, 'colors' => Category::getAvailableColors()];
    }
}
?>
