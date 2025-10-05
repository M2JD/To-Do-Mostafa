<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>לוח בקרה - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tasks me-2"></i>
                מערכת ניהול משימות
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home me-1"></i>
                            בית
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tasks.php">
                            <i class="fas fa-list me-1"></i>
                            משימות
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">
                            <i class="fas fa-tags me-1"></i>
                            קטגוריות
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            <?php echo htmlspecialchars($user->username); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user-cog me-2"></i>פרופיל
                            </a></li>
                            <li><a class="dropdown-item" href="settings.php">
                                <i class="fas fa-cog me-2"></i>הגדרות
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="logout(); return false;">
                                <i class="fas fa-sign-out-alt me-2"></i>התנתקות
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- الشريط الجانبي -->
            <div class="col-lg-3 col-md-4">
                <div class="sidebar">
                    <!-- إحصائيات سريعة -->
                    <div class="stats-card">
                        <h5 class="card-title">
                            <i class="fas fa-chart-bar me-2"></i>
                            סטטיסטיקות
                        </h5>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['total_tasks']; ?></div>
                                <div class="stat-label">סה"כ משימות</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['pending_tasks']; ?></div>
                                <div class="stat-label">ממתינות</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['completed_tasks']; ?></div>
                                <div class="stat-label">הושלמו</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['high_priority_tasks']; ?></div>
                                <div class="stat-label">דחופות</div>
                            </div>
                        </div>
                        
                        <!-- شريط التقدم -->
                        <div class="progress-section">
                            <div class="progress-label">
                                <span>אחוז השלמה</span>
                                <span><?php echo $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100) : 0; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: <?php echo $stats['total_tasks'] > 0 ? ($stats['completed_tasks'] / $stats['total_tasks']) * 100 : 0; ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- إضافة مهمة سريعة -->
                    <div class="quick-add-card">
                        <h5 class="card-title">
                            <i class="fas fa-plus me-2"></i>
                            הוספת משימה מהירה
                        </h5>
                        <form id="quickAddForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="title" placeholder="כותרת המשימה" required>
                            </div>
                            <div class="mb-3">
                                <select class="form-select" name="priority">
                                    <option value="Medium">בינוני</option>
                                    <option value="High">דחוף</option>
                                    <option value="Low">נמוך</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <select class="form-select" name="category_id">
                                    <option value="">בחר קטגוריה</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-1"></i>
                                הוסף
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-lg-9 col-md-8">
                <!-- المهام المستحقة -->
                <?php if(!empty($dueTasks)): ?>
                <div class="alert alert-warning">
                    <h5 class="alert-heading">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        משימות שפג תוקפן
                    </h5>
                    <div class="due-tasks">
                        <?php foreach($dueTasks as $task): ?>
                        <div class="due-task-item">
                            <div class="task-info">
                                <strong><?php echo htmlspecialchars($task['title']); ?></strong>
                                <small class="text-muted d-block">
                                    פג תוקף: <?php echo date('Y-m-d H:i', strtotime($task['due_date'])); ?>
                                </small>
                            </div>
                            <div class="task-actions">
                                <button class="btn btn-sm btn-outline-primary" onclick="viewTask(<?php echo $task['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- المهام الأخيرة -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>
                            משימות אחרונות
                        </h5>
                        <a href="tasks.php" class="btn btn-sm btn-outline-primary">
                            הצג הכל
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($recentTasks)): ?>
                            <div class="tasks-list">
                                <?php foreach($recentTasks as $task): ?>
                                <div class="task-item">
                                    <div class="task-priority priority-<?php echo strtolower($task['priority']); ?>"></div>
                                    <div class="task-content">
                                        <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                                        <?php if($task['category_name']): ?>
                                        <div class="task-category">
                                            <span class="badge" style="background-color: <?php echo $task['category_color']; ?>">
                                                <?php echo htmlspecialchars($task['category_name']); ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($task['due_date']): ?>
                                        <div class="task-due">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            <?php echo date('Y-m-d H:i', strtotime($task['due_date'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="task-actions">
                                        <button class="btn btn-sm btn-outline-success" onclick="completeTask(<?php echo $task['id']; ?>)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editTask(<?php echo $task['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                <h5>אין משימות</h5>
                                <p class="text-muted">התחל בהוספת משימה חדשה</p>
                                <button class="btn btn-primary" onclick="showAddTaskModal()">
                                    <i class="fas fa-plus me-1"></i>
                                    הוסף משימה
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- الفئات -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-tags me-2"></i>
                            קטגוריות
                        </h5>
                        <a href="categories.php" class="btn btn-sm btn-outline-primary">
                            ניהול קטגוריות
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="categories-grid">
                            <?php foreach($categories as $category): ?>
                            <div class="category-item" style="border-left-color: <?php echo $category['color']; ?>">
                                <div class="category-info">
                                    <div class="category-name"><?php echo htmlspecialchars($category['name']); ?></div>
                                    <div class="category-count"><?php echo $category['task_count']; ?> משימות</div>
                                </div>
                                <div class="category-color" style="background-color: <?php echo $category['color']; ?>"></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast للرسائل -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="messageToast" class="toast" role="alert">
            <div class="toast-header">
                <i class="fas fa-info-circle text-primary me-2"></i>
                <strong class="me-auto">הודעה</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                <!-- محتوى الرسالة -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/dashboard.js"></script>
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
