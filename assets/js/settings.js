// JavaScript لصفحة الإعدادات
document.addEventListener('DOMContentLoaded', function() {
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');
    const notificationSettingsForm = document.getElementById('notificationSettingsForm');
    const securityForm = document.getElementById('securityForm');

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

    // إرسال إعدادات الإشعارات
    if(notificationSettingsForm) {
        notificationSettingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            fetch('api/notifications.php?action=update_settings', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage('הגדרות נשמרו בהצלחה!', 'success');
                    // עדכון ההגדרות במערכת ההתראות
                    if(window.notificationSystem) {
                        window.notificationSystem.updateSettings({
                            email_notifications: formData.get('email_notifications') === 'on',
                            browser_notifications: formData.get('browser_notifications') === 'on',
                            in_app_notifications: formData.get('in_app_notifications') === 'on',
                            sound_notifications: formData.get('sound_notifications') === 'on',
                            check_interval: parseInt(formData.get('check_interval')),
                            cooldown_period: parseInt(formData.get('cooldown_period')),
                            show_once_per_task: formData.get('show_once_per_task') === 'on',
                            disable_on_navigation: formData.get('disable_on_navigation') === 'on'
                        });
                    }
                } else {
                    showMessage(data.message || 'אירעה שגיאה בשמירת ההגדרות', 'error');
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

    // إرسال نموذج الأمان
    if(securityForm) {
        securityForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentPassword = this.querySelector('input[name="current_password"]').value;
            const newPassword = this.querySelector('input[name="new_password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
            
            // בדיקת תקינות הנתונים
            if(!currentPassword || !newPassword || !confirmPassword) {
                showMessage('אנא מלא את כל השדות', 'error');
                return;
            }
            
            if(newPassword.length < 6) {
                showMessage('הסיסמה החדשה חייבת להיות לפחות 6 תווים', 'error');
                return;
            }
            
            if(newPassword !== confirmPassword) {
                showMessage('הסיסמאות החדשות אינן תואמות', 'error');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            fetch('api/auth.php?action=change_password', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    this.reset();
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

    // تحسين تجربة المستخدم للتبديلات
    document.querySelectorAll('.switch input').forEach(switchInput => {
        switchInput.addEventListener('change', function() {
            const settingItem = this.closest('.setting-item');
            if(this.checked) {
                settingItem.style.background = 'rgba(102, 126, 234, 0.1)';
                settingItem.style.borderLeft = '4px solid var(--primary-color)';
            } else {
                settingItem.style.background = 'var(--light-color)';
                settingItem.style.borderLeft = 'none';
            }
        });
    });

    // تحسين تجربة المستخدم للعناصر
    document.querySelectorAll('.setting-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // تحسين تجربة المستخدم لسجل الإشعارات
    document.querySelectorAll('.log-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // تحريك العناصر عند التحميل
    document.querySelectorAll('.setting-item, .log-item').forEach((element, index) => {
        element.style.animationDelay = (index * 0.1) + 's';
        element.classList.add('fade-in');
    });

    // تحسين أداء التمرير
    let ticking = false;
    
    function updateScrollEffects() {
        const scrolled = window.pageYOffset;
        const navbar = document.querySelector('.navbar');
        
        if(scrolled > 50) {
            navbar.style.background = 'rgba(102, 126, 234, 0.95)';
            navbar.style.backdropFilter = 'blur(10px)';
        } else {
            navbar.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            navbar.style.backdropFilter = 'none';
        }
        
        ticking = false;
    }
    
    function requestTick() {
        if(!ticking) {
            requestAnimationFrame(updateScrollEffects);
            ticking = true;
        }
    }
    
    window.addEventListener('scroll', requestTick);

    // إضافة تأثيرات للعناصر عند الظهور
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('slide-up');
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.settings-card').forEach(el => {
        observer.observe(el);
    });

    // تحسين شريط التنقل للهواتف
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if(navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            setTimeout(() => {
                if(navbarCollapse.classList.contains('show')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = 'auto';
                }
            }, 100);
        });
    }

    // تحسين التبويبات
    const tabLinks = document.querySelectorAll('.nav-link[data-bs-toggle="tab"]');
    tabLinks.forEach(link => {
        link.addEventListener('click', function() {
            // إزالة التفعيل من جميع التبويبات
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // تفعيل التبويب المحدد
            this.closest('.nav-item').classList.add('active');
        });
    });

    // تحسين خيارات المظهر
    document.querySelectorAll('input[name="theme"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const theme = this.value;
            // حفظ التفضيل في localStorage
            localStorage.setItem('theme', theme);
            
            // تطبيق المظهر (يمكن تطوير هذا لاحقاً)
            if(theme === 'dark') {
                document.body.classList.add('dark-theme');
            } else {
                document.body.classList.remove('dark-theme');
            }
            
            showMessage('העדפת המראה נשמרה בהצלחה', 'success');
        });
    });

    // استعادة تفضيل المظهر المحفوظ
    const savedTheme = localStorage.getItem('theme');
    if(savedTheme) {
        const themeRadio = document.querySelector(`input[name="theme"][value="${savedTheme}"]`);
        if(themeRadio) {
            themeRadio.checked = true;
            if(savedTheme === 'dark') {
                document.body.classList.add('dark-theme');
            }
        }
    }

    // تحسين النماذج
    document.querySelectorAll('input[required]').forEach(input => {
        input.addEventListener('blur', function() {
            if(this.value.trim() === '') {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
        
        input.addEventListener('input', function() {
            if(this.classList.contains('is-invalid') && this.value.trim() !== '') {
                this.classList.remove('is-invalid');
            }
        });
    });

    // تحسين إظهار/إخفاء كلمة المرور
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const formGroup = input.closest('.mb-3');
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'btn btn-outline-secondary password-toggle';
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
            z-index: 10;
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

    // تحديث حالة التبديلات عند التحميل
    document.querySelectorAll('.switch input').forEach(switchInput => {
        const settingItem = switchInput.closest('.setting-item');
        if(switchInput.checked) {
            settingItem.style.background = 'rgba(102, 126, 234, 0.1)';
            settingItem.style.borderLeft = '4px solid var(--primary-color)';
        }
    });

    // إضافة تأثيرات تفاعلية للتبديلات
    document.querySelectorAll('.switch input').forEach(switchInput => {
        switchInput.addEventListener('change', function() {
            const settingItem = this.closest('.setting-item');
            const settingInfo = settingItem.querySelector('.setting-info h6');
            
            if(this.checked) {
                settingItem.style.background = 'rgba(102, 126, 234, 0.1)';
                settingItem.style.borderLeft = '4px solid var(--primary-color)';
                settingItem.style.transform = 'scale(1.02)';
                
                // إضافة تأثير بصري
                settingInfo.style.color = 'var(--primary-color)';
                
                setTimeout(() => {
                    settingItem.style.transform = 'scale(1)';
                }, 200);
            } else {
                settingItem.style.background = 'var(--light-color)';
                settingItem.style.borderLeft = 'none';
                settingItem.style.transform = 'scale(0.98)';
                
                settingInfo.style.color = 'var(--dark-color)';
                
                setTimeout(() => {
                    settingItem.style.transform = 'scale(1)';
                }, 200);
            }
        });
    });

    // تحسين تجربة المستخدم للنماذج
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            // إضافة تأثير loading للزر
            const submitBtn = this.querySelector('button[type="submit"]');
            if(submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>שומר...';
            }
        });
    });

    // إضافة تأثيرات للبطاقات
    document.querySelectorAll('.settings-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
        });
    });

    // تحسين شريط التنقل
    const navbar = document.querySelector('.navbar');
    if(navbar) {
        window.addEventListener('scroll', function() {
            if(window.scrollY > 50) {
                navbar.style.background = 'rgba(102, 126, 234, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                navbar.style.backdropFilter = 'none';
            }
        });
    }

    // إضافة تأثيرات للعناصر عند الظهور
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('slide-up');
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.settings-card, .setting-item').forEach(el => {
        observer.observe(el);
    });

    // تحسين التبويبات
    const tabLinks = document.querySelectorAll('.nav-link[data-bs-toggle="tab"]');
    tabLinks.forEach(link => {
        link.addEventListener('click', function() {
            // إزالة التفعيل من جميع التبويبات
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // تفعيل التبويب المحدد
            this.closest('.nav-item').classList.add('active');
            
            // إضافة تأثير بصري
            const targetTab = document.querySelector(this.getAttribute('href'));
            if(targetTab) {
                targetTab.style.opacity = '0';
                setTimeout(() => {
                    targetTab.style.opacity = '1';
                }, 100);
            }
        });
    });
});
