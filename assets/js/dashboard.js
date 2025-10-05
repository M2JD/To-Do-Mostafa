// JavaScript للوحة التحكم
document.addEventListener('DOMContentLoaded', function() {
    const quickAddForm = document.getElementById('quickAddForm');
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');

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

    // إضافة مهمة سريعة
    if(quickAddForm) {
        quickAddForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            fetch('api/tasks.php?action=create', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    this.reset();
                    // إعادة تحميل الصفحة بعد ثانيتين
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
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

    // إكمال مهمة
    window.completeTask = function(taskId) {
        if(confirm('האם אתה בטוח שברצונך להשלים משימה זו?')) {
            const formData = new FormData();
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            formData.append('status', 'Done');
            
            fetch(`api/tasks.php?action=update_status&id=${taskId}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('אירעה שגיאה בחיבור', 'error');
            });
        }
    };

    // عرض مهمة
    window.viewTask = function(taskId) {
        window.location.href = `task-details.php?id=${taskId}`;
    };

    // تعديل مهمة
    window.editTask = function(taskId) {
        window.location.href = `edit-task.php?id=${taskId}`;
    };

    // إظهار نموذج إضافة مهمة
    window.showAddTaskModal = function() {
        window.location.href = 'add-task.php';
    };

    // تحديث الإحصائيات في الوقت الفعلي
    function updateStats() {
        fetch('api/dashboard.php?action=get_stats')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // تحديث الأرقام
                document.querySelectorAll('.stat-number').forEach((element, index) => {
                    const stats = ['total_tasks', 'pending_tasks', 'completed_tasks', 'high_priority_tasks'];
                    if(stats[index]) {
                        element.textContent = data.stats[stats[index]];
                    }
                });
                
                // تحديث شريط التقدم
                const progressBar = document.querySelector('.progress-bar');
                const progressLabel = document.querySelector('.progress-label span:last-child');
                const percentage = data.stats.total_tasks > 0 ? 
                    Math.round((data.stats.completed_tasks / data.stats.total_tasks) * 100) : 0;
                
                if(progressBar && progressLabel) {
                    progressBar.style.width = percentage + '%';
                    progressLabel.textContent = percentage + '%';
                }
            }
        })
        .catch(error => {
            console.error('Error updating stats:', error);
        });
    }

    // تحديث الإحصائيات كل 30 ثانية
    setInterval(updateStats, 30000);

    // تحسين تجربة المستخدم
    document.querySelectorAll('.task-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // تحريك العناصر عند التحميل
    document.querySelectorAll('.card, .stats-card, .quick-add-card').forEach((element, index) => {
        element.style.animationDelay = (index * 0.1) + 's';
        element.classList.add('fade-in');
    });

    // إضافة تأثيرات تفاعلية للفئات
    document.querySelectorAll('.category-item').forEach(item => {
        item.addEventListener('click', function() {
            const categoryName = this.querySelector('.category-name').textContent;
            window.location.href = `tasks.php?category=${encodeURIComponent(categoryName)}`;
        });
        
        item.style.cursor = 'pointer';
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

    // إضافة تأثيرات للبطاقات
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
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
    
    document.querySelectorAll('.card, .stats-card, .quick-add-card').forEach(el => {
        observer.observe(el);
    });

    // نظام المراقبة التلقائية للإشعارات
    let notificationCheckInterval;
    let lastCheckTime = 0;
    
    // بدء المراقبة التلقائية المضمونة
    function startAutoNotificationCheck() {
        // فحص الإشعارات كل 5 ثواني (أسرع وأكثر ضماناً)
        notificationCheckInterval = setInterval(() => {
            checkNotifications();
        }, 5000); // 5 ثواني
        
        // فحص فوري عند تحميل الصفحة
        setTimeout(checkNotifications, 500);
        
        // فحص إضافي كل ثانية للدقة القصوى
        setInterval(() => {
            checkCriticalNotifications();
        }, 1000); // كل ثانية
    }
    
    // فحص الإشعارات المضمون
    async function checkNotifications() {
        try {
            const response = await fetch('guaranteed_auto_notifications.php');
            const data = await response.json();
            
            if(data.success) {
                console.log('Guaranteed notification check:', data.message);
                
                // إذا تم إرسال إشعارات، عرض رسالة للمستخدم
                if(data.due_count > 0 || data.expired_count > 0) {
                    showMessage(
                        `🎉 נשלחו ${data.due_count} התראות נוכחיות ו-${data.expired_count} התראות פג תוקף אוטומטית!`,
                        'success'
                    );
                    
                    // إشعار صوتي (اختياري)
                    if('Notification' in window && Notification.permission === 'granted') {
                        new Notification('התראה חדשה', {
                            body: `נשלחו ${data.due_count + data.expired_count} התראות`,
                            icon: '/favicon.ico'
                        });
                    }
                }
            } else {
                console.error('Guaranteed notification check failed:', data.message);
            }
        } catch(error) {
            console.error('Error checking notifications:', error);
        }
    }
    
    // فحص الإشعارات الحرج (كل ثانية)
    async function checkCriticalNotifications() {
        try {
            const response = await fetch('critical_notification_checker.php');
            const data = await response.json();
            
            if(data.success && (data.due_count > 0 || data.expired_count > 0)) {
                console.log('Critical notification sent:', data.message);
                
                // إشعار فوري للمستخدم
                showMessage(
                    `🚨 התראה קריטית: נשלחו ${data.due_count} התראות נוכחיות ו-${data.expired_count} התראות פג תוקף!`,
                    'warning'
                );
                
                // إشعار صوتي قوي
                if('Notification' in window && Notification.permission === 'granted') {
                    new Notification('התראה קריטית!', {
                        body: `נשלחו ${data.due_count + data.expired_count} התראות`,
                        icon: '/favicon.ico',
                        tag: 'critical-notification'
                    });
                }
            }
        } catch(error) {
            // لا نعرض أخطاء للفحص الحرج لتجنب الإزعاج
            console.log('Critical check silent error:', error);
        }
    }
    
    // بدء المراقبة التلقائية
    startAutoNotificationCheck();
    
    // إيقاف المراقبة عند مغادرة الصفحة
    window.addEventListener('beforeunload', () => {
        if(notificationCheckInterval) {
            clearInterval(notificationCheckInterval);
        }
    });
});
