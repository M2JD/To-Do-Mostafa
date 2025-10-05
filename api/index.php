<?php
// API Index - قائمة بجميع API endpoints المتاحة
header('Content-Type: application/json; charset=utf-8');

$endpoints = [
    'auth' => [
        'url' => 'auth.php',
        'description' => 'مصادقة المستخدمين - تسجيل الدخول والخروج',
        'methods' => ['POST', 'GET'],
        'actions' => ['login', 'register', 'logout', 'change_password']
    ],
    'dashboard' => [
        'url' => 'dashboard.php',
        'description' => 'بيانات لوحة التحكم والإحصائيات',
        'methods' => ['GET'],
        'actions' => ['get_stats', 'get_recent_tasks']
    ],
    'tasks' => [
        'url' => 'tasks.php',
        'description' => 'إدارة المهام - إنشاء، تحديث، حذف',
        'methods' => ['POST', 'GET'],
        'actions' => ['create', 'update', 'delete', 'complete', 'restore', 'permanent_delete']
    ],
    'categories' => [
        'url' => 'categories.php',
        'description' => 'إدارة الفئات - إنشاء، تحديث، حذف',
        'methods' => ['POST', 'GET'],
        'actions' => ['create', 'update', 'delete']
    ],
    'notifications' => [
        'url' => 'notifications.php',
        'description' => 'إدارة الإشعارات - إرسال واستقبال',
        'methods' => ['POST', 'GET'],
        'actions' => ['send_due_notifications', 'get_notifications', 'update_settings']
    ]
];

// إعادة توجيه إلى الصفحة الرئيسية
header('Location: ../index.php');
exit();
?>
