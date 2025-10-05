<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Notification.php';

class TaskController {
    private $conn;
    private $task;
    private $notification;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->task = new Task($this->conn);
        $this->notification = new Notification($this->conn);
    }

    // إنشاء مهمة جديدة
    public function create() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $title = sanitizeInput($_POST['title'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $priority = $_POST['priority'] ?? 'Medium';
            $category_id = $_POST['category_id'] ?? null;
            $due_date = $_POST['due_date'] ?? null;

            // التحقق من صحة البيانات
            if(empty($title)) {
                return ['success' => false, 'message' => 'כותרת המשימה נדרשת'];
            }

            if(!in_array($priority, ['Low', 'Medium', 'High'])) {
                $priority = 'Medium';
            }

            // إعداد بيانات المهمة
            $this->task->user_id = $_SESSION['user_id'];
            $this->task->category_id = $category_id ?: null;
            $this->task->title = $title;
            $this->task->description = $description;
            $this->task->priority = $priority;
            $this->task->due_date = $due_date ?: null;

            if($this->task->create()) {
                // إرسال إشعار
                $this->notification->sendNotification(
                    $_SESSION['user_id'],
                    $this->task->id,
                    'task_created',
                    'משימה חדשה נוספה',
                    "משימה חדשה נוספה עם הכותרת: {$title}"
                );

                return ['success' => true, 'message' => 'המשימה נוצרה בהצלחה', 'task_id' => $this->task->id];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה ביצירת המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // الحصول على المهام
    public function getTasks($status = null, $category_id = null, $priority = null, $search = null) {
        if(!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'יש להתחבר תחילה'];
        }

        $user_id = $_SESSION['user_id'];

        if($search) {
            $tasks = $this->task->searchTasks($user_id, $search, $status);
        } else {
            $tasks = $this->task->getTasksByUser($user_id, $status, $category_id, $priority);
        }

        return ['success' => true, 'tasks' => $tasks];
    }

    // الحصول على مهمة واحدة
    public function getTask($id) {
        if(!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'יש להתחבר תחילה'];
        }

        $task = $this->task->getTaskById($id, $_SESSION['user_id']);
        
        if($task) {
            return ['success' => true, 'task' => $task];
        } else {
            return ['success' => false, 'message' => 'המשימה לא קיימת'];
        }
    }

    // تحديث مهمة
    public function update() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';
            $title = sanitizeInput($_POST['title'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $priority = $_POST['priority'] ?? 'Medium';
            $category_id = $_POST['category_id'] ?? null;
            $due_date = $_POST['due_date'] ?? null;
            $status = $_POST['status'] ?? 'Pending';

            // التحقق من وجود المهمة
            $existingTask = $this->task->getTaskById($id, $_SESSION['user_id']);
            if(!$existingTask) {
                return ['success' => false, 'message' => 'המשימה לא קיימת'];
            }

            // التحقق من صحة البيانات
            if(empty($title)) {
                return ['success' => false, 'message' => 'כותרת המשימה נדרשת'];
            }

            if(!in_array($priority, ['Low', 'Medium', 'High'])) {
                $priority = 'Medium';
            }

            if(!in_array($status, ['Pending', 'Done', 'Trash'])) {
                $status = 'Pending';
            }

            // إعداد بيانات المهمة
            $this->task->id = $id;
            $this->task->user_id = $_SESSION['user_id'];
            $this->task->category_id = $category_id ?: null;
            $this->task->title = $title;
            $this->task->description = $description;
            $this->task->priority = $priority;
            $this->task->due_date = $due_date ?: null;
            $this->task->status = $status;

            if($this->task->update()) {
                // إرسال إشعار
                $this->notification->sendNotification(
                    $_SESSION['user_id'],
                    $id,
                    'task_updated',
                    'משימה עודכנה',
                    "משימה עודכנה: {$title}"
                );

                return ['success' => true, 'message' => 'המשימה עודכנה בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה בעדכון המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // تحديث حالة المهمة
    public function updateStatus() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';
            $status = $_POST['status'] ?? '';

            if(empty($id) || empty($status)) {
                return ['success' => false, 'message' => 'מזהה המשימה והסטטוס נדרשים'];
            }

            if(!in_array($status, ['Pending', 'Done', 'Trash'])) {
                return ['success' => false, 'message' => 'סטטוס לא תקין'];
            }

            // التحقق من وجود المهمة
            $existingTask = $this->task->getTaskById($id, $_SESSION['user_id']);
            if(!$existingTask) {
                return ['success' => false, 'message' => 'המשימה לא קיימת'];
            }

            if($this->task->updateStatus($id, $_SESSION['user_id'], $status)) {
                // إرسال إشعار
                $action = $status === 'Done' ? 'task_completed' : 'task_updated';
                $title = $status === 'Done' ? 'משימה הושלמה' : 'סטטוס משימה עודכן';
                $message = $status === 'Done' ? 
                    "המשימה הושלמה: {$existingTask['title']}" : 
                    "סטטוס המשימה עודכן: {$existingTask['title']} ל-{$status}";

                $this->notification->sendNotification(
                    $_SESSION['user_id'],
                    $id,
                    $action,
                    $title,
                    $message
                );

                return ['success' => true, 'message' => 'סטטוס המשימה עודכן בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה בעדכון סטטוס המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // حذف مهمة (نقلها للسلة)
    public function delete() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';

            if(empty($id)) {
                return ['success' => false, 'message' => 'מזהה המשימה נדרש'];
            }

            // التحقق من وجود المهمة
            $existingTask = $this->task->getTaskById($id, $_SESSION['user_id']);
            if(!$existingTask) {
                return ['success' => false, 'message' => 'המשימה לא קיימת'];
            }

            if($this->task->delete($id, $_SESSION['user_id'])) {
                // إرسال إشعار
                $this->notification->sendNotification(
                    $_SESSION['user_id'],
                    $id,
                    'task_deleted',
                    'משימה נמחקה',
                    "המשימה נמחקה: {$existingTask['title']}"
                );

                return ['success' => true, 'message' => 'המשימה נמחקה בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה במחיקת המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // حذف نهائي للمهمة
    public function permanentDelete() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';

            if(empty($id)) {
                return ['success' => false, 'message' => 'מזהה המשימה נדרש'];
            }

            // التحقق من وجود المهمة
            $existingTask = $this->task->getTaskById($id, $_SESSION['user_id']);
            if(!$existingTask) {
                return ['success' => false, 'message' => 'המשימה לא קיימת'];
            }

            if($this->task->permanentDelete($id, $_SESSION['user_id'])) {
                return ['success' => true, 'message' => 'המשימה נמחקה לצמיתות'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה במחיקת המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

    // استعادة مهمة من السلة
    public function restore() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF Token

            // التحقق من تسجيل الدخول
            if(!isset($_SESSION['user_id'])) {
                return ['success' => false, 'message' => 'יש להתחבר תחילה'];
            }

            $id = $_GET['id'] ?? '';

            if(empty($id)) {
                return ['success' => false, 'message' => 'מזהה המשימה נדרש'];
            }

            // التحقق من وجود المهمة
            $existingTask = $this->task->getTaskById($id, $_SESSION['user_id']);
            if(!$existingTask) {
                return ['success' => false, 'message' => 'המשימה לא קיימת'];
            }

            if($this->task->updateStatus($id, $_SESSION['user_id'], 'Pending')) {
                return ['success' => true, 'message' => 'המשימה שוחזרה בהצלחה'];
            } else {
                return ['success' => false, 'message' => 'אירעה שגיאה בשחזור המשימה'];
            }
        }
        return ['success' => false, 'message' => 'שיטת בקשה לא תקינה'];
    }

}
?>
