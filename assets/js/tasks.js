// JavaScript لصفحة المهام
document.addEventListener('DOMContentLoaded', function() {
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');
    const searchInput = document.getElementById('searchInput');
    const tasksContainer = document.getElementById('tasksContainer');
    
    // تم إزالة نظام الحماية للتبسيط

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

    // البحث في المهام
    window.searchTasks = function() {
        const searchTerm = searchInput.value.trim();
        const currentUrl = new URL(window.location);
        
        if(searchTerm) {
            currentUrl.searchParams.set('search', searchTerm);
        } else {
            currentUrl.searchParams.delete('search');
        }
        
        window.location.href = currentUrl.toString();
    };

    // البحث عند الضغط على Enter
    if(searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if(e.key === 'Enter') {
                searchTasks();
            }
        });
    }

    // فلترة حسب الحالة
    window.filterByStatus = function(status) {
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('status', status);
        currentUrl.searchParams.delete('category_id');
        currentUrl.searchParams.delete('priority');
        currentUrl.searchParams.delete('search');
        window.location.href = currentUrl.toString();
    };

    // فلترة حسب الأولوية
    window.filterByPriority = function() {
        const priority = document.getElementById('priorityFilter').value;
        const currentUrl = new URL(window.location);
        
        if(priority) {
            currentUrl.searchParams.set('priority', priority);
        } else {
            currentUrl.searchParams.delete('priority');
        }
        
        window.location.href = currentUrl.toString();
    };

    // فلترة حسب الفئة
    window.filterByCategory = function() {
        const categoryId = document.getElementById('categoryFilter').value;
        const currentUrl = new URL(window.location);
        
        if(categoryId) {
            currentUrl.searchParams.set('category_id', categoryId);
        } else {
            currentUrl.searchParams.delete('category_id');
        }
        
        window.location.href = currentUrl.toString();
    };

    // تبديل طريقة العرض
    window.toggleView = function(view) {
        const listViewBtn = document.getElementById('listViewBtn');
        const gridViewBtn = document.getElementById('gridViewBtn');
        
        if(view === 'list') {
            tasksContainer.className = 'tasks-container list-view';
            listViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            localStorage.setItem('tasksView', 'list');
        } else {
            tasksContainer.className = 'tasks-container grid-view';
            gridViewBtn.classList.add('active');
            listViewBtn.classList.remove('active');
            localStorage.setItem('tasksView', 'grid');
        }
    };

    // استعادة طريقة العرض المحفوظة
    const savedView = localStorage.getItem('tasksView');
    if(savedView) {
        toggleView(savedView);
    }

    // إكمال مهمة
    window.completeTask = function(taskId) {
        if(confirm('האם אתה בטוח שברצונך להשלים משימה זו?')) {
            const formData = new FormData();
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

    // إعادة فتح مهمة
    window.reopenTask = function(taskId) {
        if(confirm('האם אתה רוצה לפתוח מחדש משימה זו?')) {
            const formData = new FormData();
            formData.append('status', 'Pending');
            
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

    // تعديل مهمة
    window.editTask = function(taskId) {
        window.location.href = `edit-task.php?id=${taskId}`;
    };

    // حذف مهمة
    window.deleteTask = function(taskId) {
        if(confirm('האם אתה בטוח שברצונך למחוק משימה זו? היא תועבר לפח.')) {
            const formData = new FormData();
            
            fetch(`api/tasks.php?action=delete&id=${taskId}`, {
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

    // استعادة مهمة
    window.restoreTask = function(taskId) {
        if(confirm('האם אתה רוצה לשחזר משימה זו?')) {
            const formData = new FormData();
            
            fetch(`api/tasks.php?action=restore&id=${taskId}`, {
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

    // حذف نهائي للمهمة
    window.permanentDeleteTask = function(taskId) {
        if(confirm('האם אתה בטוח שברצונך למחוק משימה זו לצמיתות? לא ניתן לבטל פעולה זו.')) {
            const formData = new FormData();
            
            fetch(`api/tasks.php?action=permanent_delete&id=${taskId}`, {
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

    // إظهار نموذج إضافة مهمة
    window.showAddTaskModal = function() {
        window.location.href = 'add-task.php';
    };

    // تحسين تجربة المستخدم
    document.querySelectorAll('.task-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // تحريك العناصر عند التحميل
    document.querySelectorAll('.task-item').forEach((element, index) => {
        element.style.animationDelay = (index * 0.1) + 's';
        element.classList.add('fade-in');
    });

    // إضافة تأثيرات للفلاتر
    document.querySelectorAll('.status-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // إزالة التفعيل من جميع الأزرار
            document.querySelectorAll('.status-btn').forEach(b => b.classList.remove('active'));
            // تفعيل الزر المحدد
            this.classList.add('active');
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
    
    document.querySelectorAll('.task-item').forEach(el => {
        observer.observe(el);
    });

    // تحسين البحث مع تأخير
    let searchTimeout;
    if(searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if(this.value.length >= 3 || this.value.length === 0) {
                    searchTasks();
                }
            }, 500);
        });
    }

    // إضافة تأثيرات للبطاقات
    document.querySelectorAll('.card, .filters-card, .tasks-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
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
});
