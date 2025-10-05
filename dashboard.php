<?php
// تضمين إعدادات الجلسة
require_once __DIR__ . '/config/session.php';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';

// التحقق من تسجيل الدخول (الجلسة أو الكوكيز)
$user_id = null;
$username = null;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'] ?? 'مستخدم';
} elseif (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
    $username = $_COOKIE['username'] ?? 'مستخدم';
    
    // استعادة الجلسة من الكوكيز
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['last_activity'] = time();
}

if (!$user_id) {
    header('Location: index.php');
    exit();
}

// الحصول على بيانات المستخدم
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'مستخدم';

// حساب الإحصائيات الحقيقية
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Task.php';
require_once __DIR__ . '/models/Category.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // عدد المهام الكلي
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tasks WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_tasks = $stmt->fetch()['total'];
    
    // عدد المهام المكتملة
    $stmt = $pdo->prepare("SELECT COUNT(*) as completed FROM tasks WHERE user_id = ? AND status = 'Done'");
    $stmt->execute([$user_id]);
    $completed_tasks = $stmt->fetch()['completed'];
    
    // عدد المهام المعلقة
    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM tasks WHERE user_id = ? AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $pending_tasks = $stmt->fetch()['pending'];
    
    // عدد الفئات
    $stmt = $pdo->prepare("SELECT COUNT(*) as categories FROM categories WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_categories = $stmt->fetch()['categories'];
    
    // حساب نسبة الإنجاز
    $completion_rate = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100) : 0;
    
    // المهام المستحقة اليوم
    $stmt = $pdo->prepare("SELECT COUNT(*) as due_today FROM tasks WHERE user_id = ? AND due_date = CURDATE() AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $due_today = $stmt->fetch()['due_today'];
    
    // المهام المتأخرة
    $stmt = $pdo->prepare("SELECT COUNT(*) as overdue FROM tasks WHERE user_id = ? AND due_date < CURDATE() AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $overdue = $stmt->fetch()['overdue'];
    
} catch (Exception $e) {
    // في حالة الخطأ، استخدم القيم الافتراضية
    $total_tasks = 0;
    $completed_tasks = 0;
    $pending_tasks = 0;
    $total_categories = 0;
    $completion_rate = 0;
    $due_today = 0;
    $overdue = 0;
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="מערכת ניהול משימות">
    <style>
        /* تحسينات إضافية للداشبورد */
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            margin: 20px;
            padding: 0;
            overflow: hidden;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            z-index: 1 !important;
        }
        
        /* Modal dropdown styles are now handled by modal-dropdown.css */
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, -20px) rotate(180deg); }
        }
        
        .welcome-content {
            position: relative;
            z-index: 2;
        }
        
        .welcome-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .welcome-header p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .content-section {
            padding: 40px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.5rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            color: #666;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .action-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .action-card:hover::before {
            opacity: 1;
        }
        
        .action-card:hover {
            transform: translateY(-10px);
            border-color: #667eea;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .action-card h5 {
            color: #333;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.3rem;
            position: relative;
            z-index: 2;
        }
        
        .action-card p {
            color: #666;
            font-size: 1rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 35px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 20px 20px;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: #333 !important;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: #333 !important;
            font-weight: 600;
            padding: 10px 20px !important;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #667eea !important;
            background: rgba(102, 126, 234, 0.1);
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white !important;
            border-radius: 10px;
            padding: 10px 20px !important;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        /* تحسينات للإحصائيات الإضافية */
        .progress-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .progress {
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.6s ease;
        }
        
        .alert {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 0;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left: 4px solid #ffc107;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border-left: 4px solid #dc3545;
        }
        
        .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 20px;
        }
        
        /* تحسينات للشاشات الصغيرة */
        @media (max-width: 768px) {
            .main-container {
                margin: 10px;
                border-radius: 20px;
            }
            
            .welcome-section {
                padding: 30px 20px;
            }
            
            .welcome-header h1 {
                font-size: 2rem;
            }
            
            .content-section {
                padding: 30px 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Modern Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->
                    
    <!-- المحتوى الرئيسي -->
    <div class="main-container">
        <!-- قسم الترحيب -->
        <div class="welcome-section">
            <div class="welcome-content">
                    <div class="welcome-header">
                        <h1>ברוך הבא, <?php echo htmlspecialchars($username); ?>!</h1>
                        <p>מערכת ניהול משימות יומיות מתקדמת</p>
                </div>
            </div>
        </div>
        
        <!-- قسم المحتوى -->
        <div class="content-section">
                    
            <!-- إحصائيات -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_tasks; ?></div>
                    <div class="stat-label">משימות כולל</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number"><?php echo $completed_tasks; ?></div>
                    <div class="stat-label">משימות הושלמו</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number"><?php echo $pending_tasks; ?></div>
                    <div class="stat-label">משימות ממתינות</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_categories; ?></div>
                    <div class="stat-label">קטגוריות</div>
                </div>
                    </div>
                    
            <!-- إحصائيات إضافية -->
            <?php if ($due_today > 0 || $overdue > 0): ?>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="alert alert-warning">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">משימות היום</h6>
                                <span class="badge bg-warning text-dark"><?php echo $due_today; ?> משימות</span>
                            </div>
                        </div>
                            </div>
                        </div>
                <div class="col-md-6">
                    <div class="alert alert-danger">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">משימות מאוחרות</h6>
                                <span class="badge bg-danger"><?php echo $overdue; ?> משימות</span>
                            </div>
                            </div>
                        </div>
                            </div>
                        </div>
            <?php endif; ?>
            
            <!-- شريط التقدم -->
            <?php if ($total_tasks > 0): ?>
            <div class="progress-section mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">שיעור השלמה</h6>
                    <span class="badge bg-primary"><?php echo $completion_rate; ?>%</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-gradient" role="progressbar" style="width: <?php echo $completion_rate; ?>%" 
                         aria-valuenow="<?php echo $completion_rate; ?>" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
            </div>
            <?php endif; ?>
                    
            <!-- الإجراءات السريعة -->
            <div class="quick-actions">
                <!-- إدارة المهام الكلية -->
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h5>ניהול משימות כולל</h5>
                    <p>צור, ערוך וניהל את כל המשימות שלך</p>
                    <a href="tasks.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        עבור למשימות
                    </a>
                    </div>
                    
                <!-- إدارة المهام المكتملة -->
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5>משימות הושלמו</h5>
                    <p>צפה במשימות שהושלמו</p>
                    <a href="tasks.php?status=Done" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        צפה במשימות הושלמו
                                </a>
                            </div>
                
                <!-- إدارة المهام المعلقة -->
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5>משימות ממתינות</h5>
                    <p>ניהל את המשימות הממתינות</p>
                    <a href="tasks.php?status=Pending" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        עבור למשימות ממתינות
                                </a>
                            </div>
                
                <!-- إدارة الفئات -->
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h5>ניהול קטגוריות</h5>
                    <p>ארגן את המשימות שלך בקטגוריות</p>
                    <a href="categories.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        עבור לקטגוריות
                                </a>
                            </div>
                        </div>
            
            <!-- إجراءات إضافية -->
            <div class="quick-actions mt-4">
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h5>הוסף משימה חדשה</h5>
                    <p>צור משימה חדשה במהירות</p>
                    <a href="add-task.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        הוסף משימה
                    </a>
                </div>
                
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5>הגדרות</h5>
                    <p>התאם את ההגדרות האישיות שלך</p>
                    <a href="settings.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        עבור להגדרות
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/official-navbar.js"></script>
    <script src="assets/js/notification-system.js"></script>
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
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    window.location.href = 'index.php';
                });
            }
        }
        
        // تحديث الإحصائيات تلقائياً
        function updateStats() {
            fetch('api/dashboard.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // تحديث الأرقام
                        document.querySelector('.stat-card:nth-child(1) .stat-number').textContent = data.stats.total_tasks;
                        document.querySelector('.stat-card:nth-child(2) .stat-number').textContent = data.stats.completed_tasks;
                        document.querySelector('.stat-card:nth-child(3) .stat-number').textContent = data.stats.pending_tasks;
                        document.querySelector('.stat-card:nth-child(4) .stat-number').textContent = data.stats.total_categories;
                        
                        // تحديث شريط التقدم
                        if (data.stats.total_tasks > 0) {
                            const progressBar = document.querySelector('.progress-bar');
                            const completionRate = Math.round((data.stats.completed_tasks / data.stats.total_tasks) * 100);
                            progressBar.style.width = completionRate + '%';
                            progressBar.setAttribute('aria-valuenow', completionRate);
                            document.querySelector('.badge.bg-primary').textContent = completionRate + '%';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error updating stats:', error);
                });
        }
        
        // تحديث الإحصائيات كل 30 ثانية
        setInterval(updateStats, 30000);
        
        // تحديث الإحصائيات عند العودة للصفحة
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                updateStats();
            }
        });
    </script>
</body>
</html>