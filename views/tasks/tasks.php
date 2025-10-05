<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ניהול משימות - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
    <link href="assets/css/tasks.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
</head>
<body>
    <!-- Modern Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->

    <!-- المحتوى الرئيسي -->
    <div class="container-fluid mt-4">
        <!-- رمز الأمان المخفي -->
        <!-- شريط الأدوات -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="toolbar-card">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                ניהול משימות
                            </h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-primary" onclick="showAddTaskModal()">
                                <i class="fas fa-plus me-1"></i>
                                הוסף משימה
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- الفلاتر -->
            <div class="col-lg-3 col-md-4">
                <div class="filters-card">
                    <h5 class="card-title">
                        <i class="fas fa-filter me-2"></i>
                        מסננים
                    </h5>

                    <!-- البحث -->
                    <div class="mb-3">
                        <label class="form-label">חיפוש</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" placeholder="חפש במשימות..." value="<?php echo htmlspecialchars($search); ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="searchTasks()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <!-- حالة المهمة -->
                    <div class="mb-3">
                        <label class="form-label">סטטוס</label>
                        <div class="status-filters">
                            <button class="status-btn <?php echo $status === 'Pending' ? 'active' : ''; ?>" onclick="filterByStatus('Pending')">
                                <i class="fas fa-clock"></i>
                                ממתינות
                                <span class="badge"><?php echo $stats['pending_tasks']; ?></span>
                            </button>
                            <button class="status-btn <?php echo $status === 'Done' ? 'active' : ''; ?>" onclick="filterByStatus('Done')">
                                <i class="fas fa-check"></i>
                                הושלמו
                                <span class="badge"><?php echo $stats['completed_tasks']; ?></span>
                            </button>
                            <button class="status-btn <?php echo $status === 'Trash' ? 'active' : ''; ?>" onclick="filterByStatus('Trash')">
                                <i class="fas fa-trash"></i>
                                נמחקו
                                <span class="badge"><?php echo $stats['trash_tasks']; ?></span>
                            </button>
                        </div>
                    </div>

                    <!-- الأولوية -->
                    <div class="mb-3">
                        <label class="form-label">עדיפות</label>
                        <select class="form-select" id="priorityFilter" onchange="filterByPriority()">
                            <option value="">כל העדיפויות</option>
                            <option value="High" <?php echo $priority === 'High' ? 'selected' : ''; ?>>דחוף</option>
                            <option value="Medium" <?php echo $priority === 'Medium' ? 'selected' : ''; ?>>בינוני</option>
                            <option value="Low" <?php echo $priority === 'Low' ? 'selected' : ''; ?>>נמוך</option>
                        </select>
                    </div>

                    <!-- الفئة -->
                    <div class="mb-3">
                        <label class="form-label">קטגוריה</label>
                        <select class="form-select" id="categoryFilter" onchange="filterByCategory()">
                            <option value="">כל הקטגוריות</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- إحصائيات سريعة -->
                    <div class="stats-summary">
                        <h6>סטטיסטיקות מהירות</h6>
                        <div class="stat-item">
                            <span class="stat-label">סה"כ משימות:</span>
                            <span class="stat-value"><?php echo $stats['total_tasks']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">הושלמו:</span>
                            <span class="stat-value text-success"><?php echo $stats['completed_tasks']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">ממתינות:</span>
                            <span class="stat-value text-warning"><?php echo $stats['pending_tasks']; ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">דחופות:</span>
                            <span class="stat-value text-danger"><?php echo $stats['high_priority_tasks']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قائمة المهام -->
            <div class="col-lg-9 col-md-8">
                <div class="tasks-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>
                            משימות
                            <span class="badge bg-primary ms-2"><?php echo count($tasks); ?></span>
                        </h5>
                        <div class="view-options">
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleView('list')" id="listViewBtn">
                                <i class="fas fa-list"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleView('grid')" id="gridViewBtn">
                                <i class="fas fa-th"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($tasks)): ?>
                            <div id="tasksContainer" class="tasks-container list-view">
                                <?php foreach($tasks as $task): ?>
                                <div class="task-item" data-task-id="<?php echo $task['id']; ?>">
                                    <div class="task-priority priority-<?php echo strtolower($task['priority']); ?>"></div>
                                    <div class="task-content">
                                        <div class="task-header">
                                            <h6 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h6>
                                            <div class="task-actions">
                                                <?php if($task['status'] === 'Pending'): ?>
                                                    <button class="btn btn-sm btn-outline-success" onclick="completeTask(<?php echo $task['id']; ?>)" title="השלם">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php elseif($task['status'] === 'Done'): ?>
                                                    <button class="btn btn-sm btn-outline-warning" onclick="reopenTask(<?php echo $task['id']; ?>)" title="פתח מחדש">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-sm btn-outline-primary" onclick="editTask(<?php echo $task['id']; ?>)" title="ערוך">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                <?php if($task['status'] === 'Trash'): ?>
                                                    <button class="btn btn-sm btn-outline-success" onclick="restoreTask(<?php echo $task['id']; ?>)" title="שחזר">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="permanentDeleteTask(<?php echo $task['id']; ?>)" title="מחק לצמיתות">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteTask(<?php echo $task['id']; ?>)" title="מחק">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <?php if($task['description']): ?>
                                        <div class="task-description">
                                            <?php echo htmlspecialchars($task['description']); ?>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="task-meta">
                                            <?php if($task['category_name']): ?>
                                            <span class="task-category">
                                                <i class="fas fa-tag me-1"></i>
                                                <span class="badge" style="background-color: <?php echo $task['category_color']; ?>">
                                                    <?php echo htmlspecialchars($task['category_name']); ?>
                                                </span>
                                            </span>
                                            <?php endif; ?>
                                            
                                            <span class="task-priority-badge priority-<?php echo strtolower($task['priority']); ?>">
                                                <i class="fas fa-flag me-1"></i>
                                                <?php 
                                                $priorityLabels = ['Low' => 'נמוך', 'Medium' => 'בינוני', 'High' => 'דחוף'];
                                                echo $priorityLabels[$task['priority']];
                                                ?>
                                            </span>
                                            
                                            <?php if($task['due_date']): ?>
                                            <span class="task-due">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                <?php echo date('Y-m-d H:i', strtotime($task['due_date'])); ?>
                                            </span>
                                            <?php endif; ?>
                                            
                                            <span class="task-date">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo date('Y-m-d', strtotime($task['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                <h5>אין משימות</h5>
                                <p class="text-muted">
                                    <?php if($search): ?>
                                        לא נמצאו משימות התואמות לחיפוש "<?php echo htmlspecialchars($search); ?>"
                                    <?php else: ?>
                                        אין משימות בקטגוריה זו
                                    <?php endif; ?>
                                </p>
                                <button class="btn btn-primary" onclick="showAddTaskModal()">
                                    <i class="fas fa-plus me-1"></i>
                                    הוסף משימה
                                </button>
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
    <script src="assets/js/notification-system.js"></script>
    <script src="assets/js/tasks.js"></script>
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
