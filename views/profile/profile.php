<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>פרופיל משתמש - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
    <link href="assets/css/profile.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
</head>
<body>
    <!-- Modern Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->

    <!-- المحتوى الرئيسي -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- الشريط الجانبي -->
            <div class="col-lg-4 col-md-5">
                <!-- بطاقة المستخدم -->
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <div class="avatar-circle">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="avatar-status online"></div>
                        </div>
                        <div class="profile-info">
                            <h4 class="profile-name"><?php echo htmlspecialchars($user->username); ?></h4>
                            <p class="profile-email"><?php echo htmlspecialchars($user->email); ?></p>
                            <span class="profile-badge">
                                <i class="fas fa-crown me-1"></i>
                                משתמש פעיל
                            </span>
                        </div>
                    </div>
                    
                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="stat-content">
                                <h6>תאריך הצטרפות</h6>
                                <span><?php echo date('d/m/Y', strtotime($user->created_at)); ?></span>
                            </div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-content">
                                <h6>זמן פעילות</h6>
                                <span><?php echo floor((time() - strtotime($user->created_at)) / (60 * 60 * 24)); ?> ימים</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بطاقة الإنجازات -->
                <div class="achievement-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy me-2"></i>
                            הישגים
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="achievement-list">
                            <div class="achievement-item <?php echo $user->total_tasks >= 10 ? 'unlocked' : ''; ?>">
                                <div class="achievement-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="achievement-content">
                                    <h6>משימה ראשונה</h6>
                                    <p>השלם 10 משימות</p>
                                </div>
                            </div>
                            
                            <div class="achievement-item <?php echo $user->completed_tasks >= 50 ? 'unlocked' : ''; ?>">
                                <div class="achievement-icon">
                                    <i class="fas fa-medal"></i>
                                </div>
                                <div class="achievement-content">
                                    <h6>משימה מושלמת</h6>
                                    <p>השלם 50 משימות</p>
                                </div>
                            </div>
                            
                            <div class="achievement-item <?php echo $user->completion_rate >= 80 ? 'unlocked' : ''; ?>">
                                <div class="achievement-icon">
                                    <i class="fas fa-crown"></i>
                                </div>
                                <div class="achievement-content">
                                    <h6>מקצוען</h6>
                                    <p>80% שיעור השלמה</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-lg-8 col-md-7">
                <!-- بطاقة الإحصائيات -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-tasks text-primary"></i>
                        </div>
                        <div class="stat-content">
                            <h6>סה"כ משימות</h6>
                            <span class="stat-number"><?php echo $user->total_tasks; ?></span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="stat-content">
                            <h6>הושלמו</h6>
                            <span class="stat-number"><?php echo $user->completed_tasks; ?></span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div class="stat-content">
                            <h6>ממתינות</h6>
                            <span class="stat-number"><?php echo $user->pending_tasks; ?></span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <div class="stat-content">
                            <h6>מאוחרות</h6>
                            <span class="stat-number"><?php echo $user->overdue_tasks; ?></span>
                        </div>
                    </div>
                </div>

                <!-- بطاقة معدل الإنجاز -->
                <div class="progress-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-line me-2"></i>
                            שיעור השלמה
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="progress-container">
                            <div class="progress-circle">
                                <svg class="progress-ring" width="120" height="120">
                                    <circle class="progress-ring-circle" stroke="#e0e0e0" stroke-width="8" fill="transparent" r="52" cx="60" cy="60"/>
                                    <circle class="progress-ring-circle progress-ring-fill" stroke="#667eea" stroke-width="8" fill="transparent" r="52" cx="60" cy="60" style="stroke-dasharray: 326.73; stroke-dashoffset: <?php echo 326.73 - (326.73 * $user->completion_rate / 100); ?>;"/>
                                </svg>
                                <div class="progress-text">
                                    <span class="progress-percentage"><?php echo $user->completion_rate; ?>%</span>
                                </div>
                            </div>
                            <div class="progress-info">
                                <h6>משימות שהושלמו</h6>
                                <p><?php echo $user->completed_tasks; ?> מתוך <?php echo $user->total_tasks; ?> משימות</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بطاقة المهام الأخيرة -->
                <div class="recent-tasks-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            משימות אחרונות
                        </h5>
                        <a href="tasks.php" class="btn btn-sm btn-outline-primary">צפה בכל</a>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($recentTasks)): ?>
                            <div class="task-list">
                                <?php foreach($recentTasks as $task): ?>
                                <div class="task-item">
                                    <div class="task-icon">
                                        <?php
                                        $iconClass = 'fas fa-circle';
                                        $iconColor = 'text-secondary';
                                        switch($task['status']) {
                                            case 'Completed':
                                                $iconClass = 'fas fa-check-circle';
                                                $iconColor = 'text-success';
                                                break;
                                            case 'In Progress':
                                                $iconClass = 'fas fa-play-circle';
                                                $iconColor = 'text-primary';
                                                break;
                                            case 'Pending':
                                                $iconClass = 'fas fa-clock';
                                                $iconColor = 'text-warning';
                                                break;
                                        }
                                        ?>
                                        <i class="<?php echo $iconClass . ' ' . $iconColor; ?>"></i>
                                    </div>
                                    <div class="task-content">
                                        <h6><?php echo htmlspecialchars($task['title']); ?></h6>
                                        <p><?php echo htmlspecialchars($task['category_name'] ?? 'ללא קטגוריה'); ?></p>
                                    </div>
                                    <div class="task-meta">
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($task['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-tasks fa-2x text-muted mb-3"></i>
                                <p class="text-muted">אין משימות עדיין</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- بطاقة الفئات -->
                <div class="categories-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tags me-2"></i>
                            קטגוריות
                        </h5>
                        <a href="categories.php" class="btn btn-sm btn-outline-primary">נהל</a>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($categories)): ?>
                            <div class="category-list">
                                <?php foreach($categories as $category): ?>
                                <div class="category-item">
                                    <div class="category-color" style="background-color: <?php echo htmlspecialchars($category['color'] ?? '#667eea'); ?>"></div>
                                    <div class="category-content">
                                        <h6><?php echo htmlspecialchars($category['name']); ?></h6>
                                        <p><?php echo $category['task_count']; ?> משימות</p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-tags fa-2x text-muted mb-3"></i>
                                <p class="text-muted">אין קטגוריות עדיין</p>
                            </div>
                        <?php endif; ?>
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
    <script src="assets/js/official-navbar.js"></script>
    <script src="assets/js/profile.js"></script>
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
