// JavaScript لصفحة الفئات
document.addEventListener('DOMContentLoaded', function() {
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');
    const categoryModal = new bootstrap.Modal(document.getElementById('categoryModal'));
    const categoryForm = document.getElementById('categoryForm');
    const categoryNameInput = document.getElementById('categoryName');
    const categoryColorInput = document.getElementById('categoryColor');
    const previewColor = document.getElementById('previewColor');
    const previewName = document.getElementById('previewName');
    const colorOptions = document.querySelectorAll('.color-option');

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

    // تحديث المعاينة
    function updatePreview() {
        const name = categoryNameInput.value || 'שם הקטגוריה';
        const color = categoryColorInput.value;
        
        previewName.textContent = name;
        previewColor.style.backgroundColor = color;
    }

    // إظهار نموذج إضافة فئة
    window.showAddCategoryModal = function() {
        document.getElementById('categoryModalTitle').innerHTML = '<i class="fas fa-tag me-2"></i>הוספת קטגוריה חדשה';
        document.getElementById('categorySubmitBtn').innerHTML = '<i class="fas fa-save me-1"></i>שמור';
        categoryForm.reset();
        categoryForm.querySelector('input[name="id"]').value = '';
        categoryColorInput.value = '#007bff';
        updatePreview();
        categoryModal.show();
    };

    // تعديل فئة
    window.editCategory = function(categoryId) {
        fetch(`api/categories.php?action=get&id=${categoryId}`)
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const category = data.category;
                document.getElementById('categoryModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>עריכת קטגוריה';
                document.getElementById('categorySubmitBtn').innerHTML = '<i class="fas fa-save me-1"></i>עדכן';
                document.getElementById('categoryId').value = category.id;
                categoryNameInput.value = category.name;
                categoryColorInput.value = category.color;
                updatePreview();
                categoryModal.show();
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('حدث خطأ في الاتصال', 'error');
        });
    };

    // حذف فئة
    window.deleteCategory = function(categoryId) {
        if(confirm('האם אתה בטוח שברצונך למחוק קטגוריה זו? לא ניתן לבטל פעולה זו.')) {
            const formData = new FormData();
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch(`api/categories.php?action=delete&id=${categoryId}`, {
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

    // إرسال نموذج الفئة
    if(categoryForm) {
        categoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            const categoryId = formData.get('id');
            const action = categoryId ? 'update' : 'create';
            
            fetch(`api/categories.php?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showMessage(data.message, 'success');
                    categoryModal.hide();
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
            })
            .finally(() => {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            });
        });
    }

    // تحديث المعاينة عند تغيير الاسم
    if(categoryNameInput) {
        categoryNameInput.addEventListener('input', updatePreview);
    }

    // تحديث المعاينة عند تغيير اللون
    if(categoryColorInput) {
        categoryColorInput.addEventListener('input', updatePreview);
    }

    // اختيار لون من الخيارات المتاحة
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            const color = this.dataset.color;
            categoryColorInput.value = color;
            updatePreview();
            
            // إزالة التفعيل من جميع الخيارات
            colorOptions.forEach(opt => opt.classList.remove('active'));
            // تفعيل الخيار المحدد
            this.classList.add('active');
        });
    });

    // تحديث حالة الخيارات عند تغيير اللون
    if(categoryColorInput) {
        categoryColorInput.addEventListener('input', function() {
            const selectedColor = this.value;
            colorOptions.forEach(option => {
                if(option.dataset.color === selectedColor) {
                    option.classList.add('active');
                } else {
                    option.classList.remove('active');
                }
            });
        });
    }

    // إعادة تعيين النموذج عند إغلاق النافذة
    document.getElementById('categoryModal').addEventListener('hidden.bs.modal', function() {
        categoryForm.reset();
        categoryForm.querySelector('input[name="id"]').value = '';
        colorOptions.forEach(option => option.classList.remove('active'));
    });

    // تحسين تجربة المستخدم
    document.querySelectorAll('.category-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // تحريك العناصر عند التحميل
    document.querySelectorAll('.category-item').forEach((element, index) => {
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
    
    document.querySelectorAll('.category-item').forEach(el => {
        observer.observe(el);
    });

    // إضافة تأثيرات للبطاقات
    document.querySelectorAll('.card, .categories-card').forEach(card => {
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

    // تحسين النموذج
    categoryForm.addEventListener('input', function() {
        const name = categoryNameInput.value.trim();
        const submitBtn = this.querySelector('button[type="submit"]');
        
        if(name.length >= 2) {
            submitBtn.disabled = false;
            categoryNameInput.classList.remove('is-invalid');
        } else {
            submitBtn.disabled = true;
            categoryNameInput.classList.add('is-invalid');
        }
    });

    // التحقق من صحة النموذج عند التحميل
    updatePreview();
});
