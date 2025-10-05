<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>הגדרות - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/settings.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
</head>
<body>
    <!-- Modern Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->

    <!-- المحتوى الرئيسي -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- الشريط الجانبي -->
            <div class="col-lg-3 col-md-4">
                <div class="settings-sidebar">
                    <div class="settings-nav">
                        <h5 class="nav-title">
                            <i class="fas fa-cog me-2"></i>
                            הגדרות
                        </h5>
                        <ul class="nav-list">
                            <li class="nav-item active">
                                <a href="#notifications" class="nav-link" data-bs-toggle="tab">
                                    <i class="fas fa-bell me-2"></i>
                                    התראות
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- المحتوى -->
            <div class="col-lg-9 col-md-8">
                <div class="settings-content">
                    <div class="tab-content">
                        <!-- إعدادات الإشعارات -->
                        <div class="tab-pane fade show active" id="notifications">
                            <div class="settings-card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-bell me-2"></i>
                                        הגדרות התראות
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form id="notificationSettingsForm">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        
                                        <!-- הגדרות התראות בסיסיות -->
                                        <div class="settings-section">
                                            <h6 class="section-title">
                                                <i class="fas fa-bell me-2"></i>
                                                סוגי התראות
                                            </h6>
                                            <p class="section-description">
                                                בחר את סוגי ההתראות שאתה רוצה לקבל
                                            </p>
                                            
                                            <div class="settings-options">
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-plus-circle text-success me-2"></i>הוספת משימה חדשה</h6>
                                                        <p>קבל התראה בעת הוספת משימה חדשה</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="task_created" <?php echo ($notificationSettings['task_created'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-edit text-primary me-2"></i>עריכת משימה</h6>
                                                        <p>קבל התראה בעת עריכת משימה קיימת</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="task_updated" <?php echo ($notificationSettings['task_updated'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-trash text-danger me-2"></i>מחיקת משימה</h6>
                                                        <p>קבל התראה בעת מחיקת משימה</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="task_deleted" <?php echo ($notificationSettings['task_deleted'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-clock text-warning me-2"></i>משימות שפג תוקפן</h6>
                                                        <p>קבל התראה בעת פג תוקף משימה</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="task_due" <?php echo ($notificationSettings['task_due'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- הגדרות ערוצי התראות -->
                                        <div class="settings-section mt-4">
                                            <h6 class="section-title">
                                                <i class="fas fa-broadcast-tower me-2"></i>
                                                ערוצי התראות
                                            </h6>
                                            <p class="section-description">
                                                בחר איך לקבל התראות
                                            </p>
                                            
                                            <div class="settings-options">
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-envelope text-info me-2"></i>התראות דוא"ל</h6>
                                                        <p>קבל התראות בדוא"ל</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="email_notifications" <?php echo ($notificationSettings['email_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-globe text-success me-2"></i>התראות דפדפן</h6>
                                                        <p>הצג התראות בדפדפן</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="browser_notifications" <?php echo ($notificationSettings['browser_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-bell text-warning me-2"></i>התראות באפליקציה</h6>
                                                        <p>הצג התראות יפות בתוך הדף</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="in_app_notifications" <?php echo ($notificationSettings['in_app_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-volume-up text-danger me-2"></i>התראות קוליות</h6>
                                                        <p>השמע צליל התראה למשימות שפג תוקפן</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="sound_notifications" <?php echo ($notificationSettings['sound_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- הגדרות מתקדמות -->
                                        <div class="settings-section mt-4">
                                            <h6 class="section-title">
                                                <i class="fas fa-cogs me-2"></i>
                                                הגדרות מתקדמות
                                            </h6>
                                            <p class="section-description">
                                                הגדרות נוספות לשליטה בהתראות
                                            </p>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="setting-item">
                                                        <div class="setting-info">
                                                            <h6><i class="fas fa-clock text-info me-2"></i>תדירות בדיקה</h6>
                                                            <p>כמה פעמים לבדוק התראות (דקות)</p>
                                                        </div>
                                                        <div class="setting-control">
                                                            <select name="check_interval" class="form-select">
                                                                <option value="1" <?php echo ($notificationSettings['check_interval'] ?? 5) == 1 ? 'selected' : ''; ?>>1 דקה</option>
                                                                <option value="5" <?php echo ($notificationSettings['check_interval'] ?? 5) == 5 ? 'selected' : ''; ?>>5 דקות</option>
                                                                <option value="10" <?php echo ($notificationSettings['check_interval'] ?? 5) == 10 ? 'selected' : ''; ?>>10 דקות</option>
                                                                <option value="15" <?php echo ($notificationSettings['check_interval'] ?? 5) == 15 ? 'selected' : ''; ?>>15 דקות</option>
                                                                <option value="30" <?php echo ($notificationSettings['check_interval'] ?? 5) == 30 ? 'selected' : ''; ?>>30 דקות</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="setting-item">
                                                        <div class="setting-info">
                                                            <h6><i class="fas fa-pause text-warning me-2"></i>זמן המתנה</h6>
                                                            <p>זמן המתנה בין התראות (דקות)</p>
                                                        </div>
                                                        <div class="setting-control">
                                                            <select name="cooldown_period" class="form-select">
                                                                <option value="5" <?php echo ($notificationSettings['cooldown_period'] ?? 30) == 5 ? 'selected' : ''; ?>>5 דקות</option>
                                                                <option value="15" <?php echo ($notificationSettings['cooldown_period'] ?? 30) == 15 ? 'selected' : ''; ?>>15 דקה</option>
                                                                <option value="30" <?php echo ($notificationSettings['cooldown_period'] ?? 30) == 30 ? 'selected' : ''; ?>>30 דקות</option>
                                                                <option value="60" <?php echo ($notificationSettings['cooldown_period'] ?? 30) == 60 ? 'selected' : ''; ?>>שעה</option>
                                                                <option value="120" <?php echo ($notificationSettings['cooldown_period'] ?? 30) == 120 ? 'selected' : ''; ?>>שעתיים</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="settings-options mt-3">
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-bell-slash text-secondary me-2"></i>התראה חד פעמית</h6>
                                                        <p>הצג התראה רק פעם אחת לכל משימה</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="show_once_per_task" <?php echo ($notificationSettings['show_once_per_task'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="setting-item">
                                                    <div class="setting-info">
                                                        <h6><i class="fas fa-mobile-alt text-info me-2"></i>השבתה בניווט מהיר</h6>
                                                        <p>השבת התראות בעת ניווט מהיר בין דפים</p>
                                                    </div>
                                                    <div class="setting-control">
                                                        <label class="switch">
                                                            <input type="checkbox" name="disable_on_navigation" <?php echo ($notificationSettings['disable_on_navigation'] ?? 1) ? 'checked' : ''; ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="settings-actions">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i>
                                                שמור הגדרות
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- יומן התראות -->
                            <div class="settings-card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-history me-2"></i>
                                        יומן התראות
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if(!empty($notificationLogs)): ?>
                                        <div class="notification-logs">
                                            <?php foreach($notificationLogs as $log): ?>
                                            <div class="log-item">
                                                <div class="log-icon">
                                                    <?php
                                                    $iconClass = 'fas fa-info-circle';
                                                    switch($log['type']) {
                                                        case 'task_created':
                                                            $iconClass = 'fas fa-plus-circle text-success';
                                                            break;
                                                        case 'task_updated':
                                                            $iconClass = 'fas fa-edit text-primary';
                                                            break;
                                                        case 'task_deleted':
                                                            $iconClass = 'fas fa-trash text-danger';
                                                            break;
                                                        case 'task_due':
                                                            $iconClass = 'fas fa-clock text-warning';
                                                            break;
                                                    }
                                                    ?>
                                                    <i class="<?php echo $iconClass; ?>"></i>
                                                </div>
                                                <div class="log-content">
                                                    <h6 class="log-title"><?php echo htmlspecialchars($log['title']); ?></h6>
                                                    <p class="log-message"><?php echo htmlspecialchars($log['message']); ?></p>
                                                    <small class="log-time">
                                                        <i class="fas fa-clock me-1"></i>
                                                        <?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="empty-state">
                                            <i class="fas fa-bell-slash fa-2x text-muted mb-3"></i>
                                            <p class="text-muted">אין התראות שנשלחו עדיין</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- פרופיל -->
                        <div class="tab-pane fade" id="profile">
                            <div class="settings-card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user me-2"></i>
                                        פרופיל משתמש
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form id="profileForm">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">שם משתמש</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user->username); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">כתובת דוא"ל</label>
                                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user->email); ?>" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">תאריך הרשמה</label>
                                                    <input type="text" class="form-control" value="<?php echo date('Y-m-d', strtotime($user->created_at)); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">סטטוס התראות</label>
                                                    <input type="text" class="form-control" value="<?php echo $user->email_notifications ? 'מופעלות' : 'מבוטלות'; ?>" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="settings-section mt-4">
                                            <h6 class="section-title">
                                                <i class="fas fa-chart-bar me-2"></i>
                                                סטטיסטיקות
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="stat-card">
                                                        <div class="stat-icon">
                                                            <i class="fas fa-tasks text-primary"></i>
                                                        </div>
                                                        <div class="stat-content">
                                                            <h6>סה"כ משימות</h6>
                                                            <span class="stat-number"><?php echo $user->total_tasks ?? 0; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="stat-card">
                                                        <div class="stat-icon">
                                                            <i class="fas fa-check-circle text-success"></i>
                                                        </div>
                                                        <div class="stat-content">
                                                            <h6>הושלמו</h6>
                                                            <span class="stat-number"><?php echo $user->completed_tasks ?? 0; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="stat-card">
                                                        <div class="stat-icon">
                                                            <i class="fas fa-clock text-warning"></i>
                                                        </div>
                                                        <div class="stat-content">
                                                            <h6>ממתינות</h6>
                                                            <span class="stat-number"><?php echo $user->pending_tasks ?? 0; ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- אבטחה -->
                        <div class="tab-pane fade" id="security">
                            <div class="settings-card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-shield-alt me-2"></i>
                                        הגדרות אבטחה
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form id="securityForm">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        
                                        <div class="mb-3">
                                            <label for="currentPassword" class="form-label">סיסמה נוכחית</label>
                                            <input type="password" class="form-control" id="currentPassword" name="current_password" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">סיסמה חדשה</label>
                                            <input type="password" class="form-control" id="newPassword" name="new_password" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">אישור סיסמה חדשה</label>
                                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-key me-1"></i>
                                            שנה סיסמה
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- הגדרות אבטחה נוספות -->
                            <div class="settings-card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-lock me-2"></i>
                                        הגדרות אבטחה נוספות
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="settings-options">
                                        <div class="setting-item">
                                            <div class="setting-info">
                                                <h6><i class="fas fa-sign-out-alt text-warning me-2"></i>התנתקות אוטומטית</h6>
                                                <p>התנתק אוטומטית לאחר זמן ללא פעילות</p>
                                            </div>
                                            <div class="setting-control">
                                                <label class="switch">
                                                    <input type="checkbox" name="auto_logout" checked>
                                                    <span class="slider"></span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="setting-item">
                                            <div class="setting-info">
                                                <h6><i class="fas fa-history text-info me-2"></i>שמירת היסטוריה</h6>
                                                <p>שמור היסטוריית פעילות במערכת</p>
                                            </div>
                                            <div class="setting-control">
                                                <label class="switch">
                                                    <input type="checkbox" name="save_history" checked>
                                                    <span class="slider"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- העדפות -->
                        <div class="tab-pane fade" id="preferences">
                            <div class="settings-card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-palette me-2"></i>
                                        העדפות תצוגה
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="settings-section">
                                        <h6 class="section-title">מראה</h6>
                                        <div class="theme-options">
                                            <div class="theme-option">
                                                <input type="radio" id="lightTheme" name="theme" value="light" checked>
                                                <label for="lightTheme">
                                                    <i class="fas fa-sun me-2"></i>
                                                    בהיר
                                                </label>
                                            </div>
                                            <div class="theme-option">
                                                <input type="radio" id="darkTheme" name="theme" value="dark">
                                                <label for="darkTheme">
                                                    <i class="fas fa-moon me-2"></i>
                                                    כהה
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="settings-section">
                                        <h6 class="section-title">שפה</h6>
                                        <select class="form-select">
                                            <option value="he" selected>עברית</option>
                                            <option value="en">English</option>
                                        </select>
                                    </div>
                                    
                                    <div class="settings-section">
                                        <h6 class="section-title">הגדרות תצוגה</h6>
                                        <div class="settings-options">
                                            <div class="setting-item">
                                                <div class="setting-info">
                                                    <h6><i class="fas fa-compress text-primary me-2"></i>תצוגה קומפקטית</h6>
                                                    <p>הצג יותר מידע בפחות מקום</p>
                                                </div>
                                                <div class="setting-control">
                                                    <label class="switch">
                                                        <input type="checkbox" name="compact_view">
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="setting-item">
                                                <div class="setting-info">
                                                    <h6><i class="fas fa-animation text-success me-2"></i>אנימציות</h6>
                                                    <p>הצג אנימציות ותנועות</p>
                                                </div>
                                                <div class="setting-control">
                                                    <label class="switch">
                                                        <input type="checkbox" name="animations" checked>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    <script src="assets/js/official-navbar.js"></script>
    <script src="assets/js/settings.js"></script>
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
