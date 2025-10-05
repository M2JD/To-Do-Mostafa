// Mobile Optimization JavaScript - تحسين الموقع للهواتف المحمولة

document.addEventListener('DOMContentLoaded', function() {
    // تحسين اللمس للهواتف
    optimizeTouchEvents();
    
    // تحسين التنقل للهواتف
    optimizeMobileNavigation();
    
    // تحسين النماذج للهواتف
    optimizeMobileForms();
    
    // تحسين الـ dropdown للهواتف
    optimizeMobileDropdowns();
    
    // تحسين الـ modals للهواتف
    optimizeMobileModals();
    
    // تحسين الأداء للهواتف
    optimizeMobilePerformance();
    
    // تحسين الوضع الأفقي والعمودي
    optimizeOrientation();
    
    // تحسين الـ keyboard للهواتف
    optimizeMobileKeyboard();
});

// تحسين أحداث اللمس
function optimizeTouchEvents() {
    // منع الـ double-tap zoom
    let lastTouchEnd = 0;
    document.addEventListener('touchend', function(event) {
        const now = (new Date()).getTime();
        if (now - lastTouchEnd <= 300) {
            event.preventDefault();
        }
        lastTouchEnd = now;
    }, false);
    
    // تحسين الـ touch feedback
    document.addEventListener('touchstart', function(e) {
        if (e.target.closest('.btn, .dropdown-item, .nav-link, .card')) {
            e.target.style.transform = 'scale(0.98)';
        }
    });
    
    document.addEventListener('touchend', function(e) {
        if (e.target.closest('.btn, .dropdown-item, .nav-link, .card')) {
            setTimeout(() => {
                e.target.style.transform = '';
            }, 100);
        }
    });
    
    // تحسين الـ swipe gestures
    let startX, startY, endX, endY;
    
    document.addEventListener('touchstart', function(e) {
        startX = e.touches[0].clientX;
        startY = e.touches[0].clientY;
    });
    
    document.addEventListener('touchend', function(e) {
        endX = e.changedTouches[0].clientX;
        endY = e.changedTouches[0].clientY;
        
        const diffX = startX - endX;
        const diffY = startY - endY;
        
        // Swipe left/right للتنقل
        if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
            if (diffX > 0) {
                // Swipe left
                handleSwipeLeft();
            } else {
                // Swipe right
                handleSwipeRight();
            }
        }
    });
}

// تحسين التنقل للهواتف
function optimizeMobileNavigation() {
    // تحسين الـ navbar toggle
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            // إضافة animation للـ collapse
            navbarCollapse.style.transition = 'all 0.3s ease';
        });
        
        // إغلاق الـ navbar عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
                if (navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            }
        });
    }
    
    // تحسين الـ dropdown للهواتف - سيتم التعامل معه في optimizeMobileDropdowns
}

// تحسين النماذج للهواتف
function optimizeMobileForms() {
    // تحسين الـ input focus للهواتف
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            // منع الـ zoom على iOS
            if (this.type === 'text' || this.type === 'email' || this.type === 'password') {
                this.style.fontSize = '16px';
            }
            
            // إضافة visual feedback
            this.style.borderColor = '#007bff';
            this.style.boxShadow = '0 0 0 0.2rem rgba(0, 123, 255, 0.25)';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = '';
            this.style.boxShadow = '';
        });
    });
    
    // تحسين الـ form validation للهواتف
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                    field.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
                    
                    // إزالة الـ error styling بعد التصحيح
                    field.addEventListener('input', function() {
                        this.style.borderColor = '';
                        this.style.boxShadow = '';
                    });
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showMobileAlert('يرجى ملء جميع الحقول المطلوبة', 'error');
            }
        });
    });
}

// تحسين الـ dropdown للهواتف
function optimizeMobileDropdowns() {
    // Dropdown functionality is now handled by modal-dropdown.js
    console.log('Mobile dropdown optimization - handled by modal-dropdown.js');
}

// تحسين الـ modals للهواتف
function optimizeMobileModals() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        // تحسين الـ modal positioning للهواتف
        modal.style.cssText += `
            padding: 10px !important;
        `;
        
        const modalDialog = modal.querySelector('.modal-dialog');
        if (modalDialog) {
            modalDialog.style.cssText += `
                margin: 10px !important;
                max-width: calc(100% - 20px) !important;
            `;
        }
        
        // إضافة swipe to close للـ modals
        let startY = 0;
        modal.addEventListener('touchstart', function(e) {
            startY = e.touches[0].clientY;
        });
        
        modal.addEventListener('touchmove', function(e) {
            const currentY = e.touches[0].clientY;
            const diffY = currentY - startY;
            
            if (diffY > 100) {
                // Swipe down to close
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            }
        });
    });
}

// تحسين الأداء للهواتف
function optimizeMobilePerformance() {
    // Lazy loading للصور
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
    
    // تحسين الـ scroll performance
    let ticking = false;
    function updateScrollPosition() {
        // إضافة scroll effects هنا
        ticking = false;
    }
    
    document.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(updateScrollPosition);
            ticking = true;
        }
    });
    
    // تحسين الـ resize performance
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            // إعادة حساب الـ layouts
            optimizeOrientation();
        }, 250);
    });
}

// تحسين الوضع الأفقي والعمودي
function optimizeOrientation() {
    const isLandscape = window.innerWidth > window.innerHeight;
    const isMobile = window.innerWidth <= 768;
    
    if (isMobile) {
        if (isLandscape) {
            // الوضع الأفقي
            document.body.classList.add('landscape-mode');
            document.body.classList.remove('portrait-mode');
            
            // تحسين الـ navbar للوضع الأفقي
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                navbar.style.padding = '0.25rem 1rem';
            }
            
            // تحسين الـ modals للوضع الأفقي
            const modals = document.querySelectorAll('.modal-dialog');
            modals.forEach(modal => {
                modal.style.maxHeight = '90vh';
                modal.style.overflowY = 'auto';
            });
        } else {
            // الوضع العمودي
            document.body.classList.add('portrait-mode');
            document.body.classList.remove('landscape-mode');
            
            // تحسين الـ navbar للوضع العمودي
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                navbar.style.padding = '0.5rem 1rem';
            }
        }
    }
}

// تحسين الـ keyboard للهواتف
function optimizeMobileKeyboard() {
    // تحسين الـ input focus للهواتف
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            // منع الـ zoom على iOS
            if (this.type === 'text' || this.type === 'email' || this.type === 'password') {
                this.style.fontSize = '16px';
            }
            
            // إضافة visual feedback
            this.style.borderColor = '#007bff';
            this.style.boxShadow = '0 0 0 0.2rem rgba(0, 123, 255, 0.25)';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = '';
            this.style.boxShadow = '';
        });
    });
    
    // تحسين الـ keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // إغلاق الـ dropdowns والـ modals
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
            
            // Backdrop removal is handled by modal-dropdown.js
        }
    });
}

// معالجة الـ swipe gestures
function handleSwipeLeft() {
    // يمكن إضافة منطق للتنقل للصفحة التالية
    console.log('Swipe left detected');
}

function handleSwipeRight() {
    // يمكن إضافة منطق للتنقل للصفحة السابقة
    console.log('Swipe right detected');
}

// عرض التنبيهات للهواتف
function showMobileAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} mobile-alert`;
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        left: 20px;
        right: 20px;
        z-index: 9999999;
        border-radius: 12px;
        padding: 16px;
        font-size: 16px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateY(-100px);
        transition: transform 0.3s ease;
    `;
    alertDiv.textContent = message;
    
    document.body.appendChild(alertDiv);
    
    // إظهار التنبيه
    setTimeout(() => {
        alertDiv.style.transform = 'translateY(0)';
    }, 100);
    
    // إخفاء التنبيه بعد 3 ثوان
    setTimeout(() => {
        alertDiv.style.transform = 'translateY(-100px)';
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        }, 300);
    }, 3000);
}

// تحسين الـ viewport للهواتف
function optimizeViewport() {
    const viewport = document.querySelector('meta[name="viewport"]');
    if (viewport) {
        viewport.content = 'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no';
    }
}

// تشغيل التحسينات عند تحميل الصفحة
window.addEventListener('load', function() {
    optimizeViewport();
    optimizeOrientation();
});

// تشغيل التحسينات عند تغيير الوضع
window.addEventListener('orientationchange', function() {
    setTimeout(optimizeOrientation, 100);
});

// تشغيل التحسينات عند تغيير حجم الشاشة
window.addEventListener('resize', function() {
    optimizeOrientation();
});
