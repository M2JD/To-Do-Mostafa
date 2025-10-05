// JavaScript لصفحة إضافة مهمة
document.addEventListener('DOMContentLoaded', function() {
    const addTaskForm = document.getElementById('addTaskForm');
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

    // التحقق من صحة النموذج
    function validateForm() {
        const title = document.getElementById('taskTitle').value.trim();
        const description = document.getElementById('taskDescription').value.trim();
        
        if(!title) {
            showMessage('כותרת המשימה נדרשת', 'error');
            document.getElementById('taskTitle').focus();
            return false;
        }
        
        if(title.length < 3) {
            showMessage('כותרת המשימה חייבת להיות לפחות 3 תווים', 'error');
            document.getElementById('taskTitle').focus();
            return false;
        }
        
        return true;
    }

    // إرسال النموذج
    if(addTaskForm) {
        addTaskForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if(!validateForm()) {
                return;
            }
            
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
                    setTimeout(() => {
                        window.location.href = 'tasks.php';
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

    // تحسين تجربة المستخدم
    document.querySelectorAll('.form-control, .form-select').forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.mb-3').classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.closest('.mb-3').classList.remove('focused');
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

    // تحسين النموذج
    document.getElementById('taskTitle').addEventListener('input', function() {
        const value = this.value.trim();
        if(value.length >= 3) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else if(value.length > 0) {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // تحسين وصف المهمة
    document.getElementById('taskDescription').addEventListener('input', function() {
        const value = this.value.trim();
        if(value.length > 0) {
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
        }
    });

    // تحسين تاريخ الاستحقاق
    document.getElementById('taskDueDate').addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const now = new Date();
        
        if(selectedDate < now) {
            showMessage('תאריך היעד חייב להיות בעתיד', 'warning');
            this.value = '';
        }
    });

    // تحسين الأولوية
    document.getElementById('taskPriority').addEventListener('change', function() {
        const priority = this.value;
        const priorityColors = {
            'Low': '#28a745',
            'Medium': '#ffc107',
            'High': '#dc3545'
        };
        
        this.style.borderColor = priorityColors[priority];
    });

    // تحسين الفئة
    document.getElementById('taskCategory').addEventListener('change', function() {
        if(this.value) {
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
        }
    });

    // تحريك العناصر عند التحميل
    document.querySelector('.task-form-card').classList.add('fade-in');
});
