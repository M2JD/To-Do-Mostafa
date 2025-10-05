<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>התחברות - מערכת ניהול משימות</title>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="ניהול משימות">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/auth.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    <i class="fas fa-tasks"></i>
                    <h1>מערכת ניהול משימות</h1>
                </div>
                <p class="auth-subtitle">מערכת ניהול משימות יומיות מתקדמת</p>
            </div>

            <div class="auth-tabs">
                <button class="tab-btn active" onclick="showTab('login')">
                    <i class="fas fa-sign-in-alt"></i>
                    התחברות
                </button>
                <button class="tab-btn" onclick="showTab('register')">
                    <i class="fas fa-user-plus"></i>
                    הרשמה
                </button>
            </div>

            <!-- تسجيل الدخول -->
            <div id="login-form" class="auth-form active">
                <form id="loginForm" method="POST">
                        <input type="hidden" name="csrf_token" value="temp_token">
                    
                    <div class="form-group">
                        <label for="login_username">
                            <i class="fas fa-user"></i>
                            שם משתמש או כתובת אימייל
                        </label>
                        <input type="text" id="login_username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="login_password">
                            <i class="fas fa-lock"></i>
                            סיסמה
                        </label>
                        <input type="password" id="login_password" name="password" required>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember_me">
                            <span class="checkmark"></span>
                            זכור אותי
                        </label>
                        <a href="#" class="forgot-password">שכחת סיסמה?</a>
                    </div>

                    <button type="submit" class="auth-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        התחבר
                    </button>
                </form>
            </div>

            <!-- التسجيل -->
            <div id="register-form" class="auth-form">
                <form id="registerForm" method="POST">
                        <input type="hidden" name="csrf_token" value="temp_token">
                    
                    <div class="form-group">
                        <label for="register_username">
                            <i class="fas fa-user"></i>
                            שם משתמש
                        </label>
                        <input type="text" id="register_username" name="username" required>
                        <small class="form-text">לפחות 3 תווים, אותיות ומספרים בלבד</small>
                    </div>

                    <div class="form-group">
                        <label for="register_email">
                            <i class="fas fa-envelope"></i>
                            כתובת אימייל
                        </label>
                        <input type="email" id="register_email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="register_password">
                            <i class="fas fa-lock"></i>
                            סיסמה
                        </label>
                        <input type="password" id="register_password" name="password" required>
                        <small class="form-text">לפחות 6 תווים</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="fas fa-lock"></i>
                            אישור סיסמה
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="email_notifications" checked>
                            <span class="checkmark"></span>
                            קבלת התראות בדוא"ל
                        </label>
                    </div>

                    <button type="submit" class="auth-btn">
                        <i class="fas fa-user-plus"></i>
                        צור חשבון
                    </button>
                </form>
            </div>

            <div class="auth-footer">
                <p>&copy; 2025 מערכת ניהול משימות - כל הזכויות שמורות</p>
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
    <script src="assets/js/auth.js"></script>
    <script src="assets/js/mobile.js"></script>
</body>
</html>
