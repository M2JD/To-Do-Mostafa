<?php
session_start();
require_once 'config/config.php';
require_once 'models/Database.php';
require_once 'models/Task.php';
require_once 'models/Category.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// التحقق من وجود معرف المهمة
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: tasks.php');
    exit;
}

$taskId = (int)$_GET['id'];
$db = new Database();
$taskModel = new Task($db->getConnection());
$categoryModel = new Category($db->getConnection());

// جلب بيانات المهمة
$task = $taskModel->getTaskById($taskId, $_SESSION['user_id']);

if (!$task) {
    header('Location: tasks.php');
    exit;
}

// جلب جميع الفئات
$categories = $categoryModel->getCategoriesByUser($_SESSION['user_id']);

$pageTitle = 'עריכת משימה';
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
    <link href="assets/css/add-task.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .edit-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-secondary {
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Official Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->

    <!-- المحتوى الرئيسي -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="edit-card p-5">
                    <div class="text-center mb-4">
                        <h2 class="text-primary">
                            <i class="fas fa-edit me-2"></i>
                            עריכת משימה
                        </h2>
                        <p class="text-muted">ערוך את פרטי המשימה שלך</p>
                    </div>

                    <form id="editTaskForm">
                        <input type="hidden" id="taskId" value="<?php echo $task['id']; ?>">
                        
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>
                                כותרת המשימה *
                            </label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars($task['title']); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-right me-1"></i>
                                תיאור המשימה
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($task['description']); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="category" class="form-label">
                                    <i class="fas fa-folder me-1"></i>
                                    קטגוריה
                                </label>
                                <select class="form-select" id="category" name="category">
                                    <option value="">בחר קטגוריה</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ($task['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="priority" class="form-label">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    עדיפות
                                </label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="Low" <?php echo ($task['priority'] == 'Low') ? 'selected' : ''; ?>>נמוכה</option>
                                    <option value="Medium" <?php echo ($task['priority'] == 'Medium') ? 'selected' : ''; ?>>בינונית</option>
                                    <option value="High" <?php echo ($task['priority'] == 'High') ? 'selected' : ''; ?>>גבוהה</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="dueDate" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>
                                תאריך יעד
                            </label>
                            <input type="datetime-local" class="form-control" id="dueDate" name="dueDate" 
                                   value="<?php echo $task['due_date'] ? date('Y-m-d\TH:i', strtotime($task['due_date'])) : ''; ?>">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary me-3">
                                <i class="fas fa-save me-1"></i>
                                שמור שינויים
                            </button>
                            <a href="tasks.php" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                ביטול
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast للرسائل -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="messageToast" class="toast" role="alert">
            <div class="toast-header">
                <i class="fas fa-info-circle text-primary me-2"></i>
                <strong class="me-auto">הודעה</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/official-navbar.js"></script>
    <script src="assets/js/edit-task.js"></script>
    <script src="assets/js/mobile.js"></script>
    <script>
        function logout() {
            if (confirm('האם אתה בטוח שברצונך להתנתק?')) {
                const formData = new FormData();
                formData.append('action', 'logout');
                
                fetch('api/auth.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect || 'index.php';
                    } else {
                        alert('שגיאה בהתנתקות: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    window.location.href = 'index.php';
                });
            }
        }
    </script>
</body>
</html>
