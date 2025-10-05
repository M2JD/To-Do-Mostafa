// JavaScript لصفحة المصادقة
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');

    // تبديل التبويبات
    window.showTab = function(tabName) {
        // إخفاء جميع النماذج
        document.querySelectorAll('.auth-form').forEach(form => {
            form.classList.remove('active');
        });
        
        // إزالة التفعيل من جميع الأزرار
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // إظهار النموذج المحدد
        document.getElementById(tabName + '-form').classList.add('active');
        
        // تفعيل الزر المحدد
        event.target.classList.add('active');
    };

    // عرض رسالة
    function showMessage(message, type = 'info') {
        toastMessage.textContent = message;
        
        const toastHeader = messageToast.querySelector('.toast-header i');
        const toastHeaderStrong = messageToast.querySelector('.toast-header strong');
        
        // تغيير الألوان حسب نوع الرسالة
        switch(type) {
            case 'success':
                toastHeader.className = 'fas fa-check-circle text-success me-2';
                toastHeaderStrong.textContent = 'הצליח';
                break;
            case 'error':
                toastHeader.className = 'fas fa-exclamation-circle text-danger me-2';
                toastHeaderStrong.textContent = 'שגיאה';
                break;
            case 'warning':
                toastHeader.className = 'fas fa-exclamation-triangle text-warning me-2';
                toastHeaderStrong.textContent = 'אזהרה';
                break;
            default:
                toastHeader.className = 'fas fa-info-circle text-primary me-2';
                toastHeaderStrong.textContent = 'הודעה';
        }
        
        const toast = new bootstrap.Toast(messageToast);
        toast.show();
    }

    // التحقق من صحة النموذج
    function validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required]');
        
        inputs.forEach(input => {
            const formGroup = input.closest('.form-group');
            
            // إزالة رسائل الخطأ السابقة
            const existingError = formGroup.querySelector('.error-message');
            if(existingError) {
                existingError.remove();
            }
            formGroup.classList.remove('error', 'success');
            
            // التحقق من الحقول المطلوبة
            if(!input.value.trim()) {
                showFieldError(formGroup, 'שדה זה נדרש');
                isValid = false;
            } else {
                formGroup.classList.add('success');
            }
        });
        
        return isValid;
    }

    // عرض خطأ في حقل
    function showFieldError(formGroup, message) {
        formGroup.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        formGroup.appendChild(errorDiv);
    }

    // التحقق من صحة التسجيل
    function validateRegisterForm() {
        const username = document.getElementById('register_username').value;
        const email = document.getElementById('register_email').value;
        const password = document.getElementById('register_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        let isValid = true;
        
        // التحقق من اسم المستخدم
        if(username.length < 3) {
            const formGroup = document.getElementById('register_username').closest('.form-group');
            showFieldError(formGroup, 'שם המשתמש חייב להיות לפחות 3 תווים');
            isValid = false;
        } else if(!/^[a-zA-Z0-9_]+$/.test(username)) {
            const formGroup = document.getElementById('register_username').closest('.form-group');
            showFieldError(formGroup, 'שם המשתמש יכול להכיל רק אותיות, מספרים וקו תחתון');
            isValid = false;
        }
        
        // التحقق من البريد الإلكتروني
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            const formGroup = document.getElementById('register_email').closest('.form-group');
            showFieldError(formGroup, 'כתובת הדוא"ל לא תקינה');
            isValid = false;
        }
        
        // التحقق من كلمة المرور
        if(password.length < 6) {
            const formGroup = document.getElementById('register_password').closest('.form-group');
            showFieldError(formGroup, 'הסיסמה חייבת להיות לפחות 6 תווים');
            isValid = false;
        }
        
        // التحقق من تطابق كلمات المرور
        if(password !== confirmPassword) {
            const formGroup = document.getElementById('confirm_password').closest('.form-group');
            showFieldError(formGroup, 'הסיסמאות אינן תואמות');
            isValid = false;
        }
        
        return isValid;
    }

    // إرسال نموذج تسجيل الدخول
    if(loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if(!validateForm(this)) {
                showMessage('אנא תקן את השגיאות בטופס', 'error');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            formData.append('action', 'login');
            
            fetch('api/auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    // التوجيه الفوري بدون انتظار
                    window.location.href = data.redirect || 'dashboard.php';
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('אירעה שגיאה בחיבור', 'error');
            })
            .finally(() => {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            });
        });
    }

    // إرسال نموذج التسجيل
    if(registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if(!validateRegisterForm()) {
                showMessage('אנא תקן את השגיאות בטופס', 'error');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            formData.append('action', 'register');
            
            fetch('api/auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    // التوجيه الفوري بدون انتظار
                    window.location.href = data.redirect || 'dashboard.php';
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('אירעה שגיאה בחיבור', 'error');
            })
            .finally(() => {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            });
        });
    }

    // إظهار/إخفاء كلمة المرور
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const formGroup = input.closest('.form-group');
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'password-toggle';
        toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
        toggleBtn.style.cssText = `
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 5px;
        `;
        
        formGroup.style.position = 'relative';
        input.style.paddingRight = '45px';
        formGroup.appendChild(toggleBtn);
        
        toggleBtn.addEventListener('click', function() {
            if(input.type === 'password') {
                input.type = 'text';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    });

    // تحسين تجربة المستخدم
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.form-group').classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.closest('.form-group').classList.remove('focused');
        });
    });
});
