// JavaScript لصفحة البروفايل
document.addEventListener('DOMContentLoaded', function() {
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

    // تحريك العناصر عند التحميل
    function animateElements() {
        const elements = document.querySelectorAll('.profile-card, .achievement-card, .stat-card, .progress-card, .recent-tasks-card, .categories-card');
        
        elements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                element.style.transition = 'all 0.5s ease';
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }

    // تحريك دائرة التقدم
    function animateProgressCircle() {
        const progressCircle = document.querySelector('.progress-ring-fill');
        if (progressCircle) {
            const percentage = parseInt(document.querySelector('.progress-percentage').textContent);
            const circumference = 2 * Math.PI * 52; // نصف القطر 52
            const offset = circumference - (percentage / 100) * circumference;
            
            progressCircle.style.strokeDasharray = circumference;
            progressCircle.style.strokeDashoffset = circumference;
            
            setTimeout(() => {
                progressCircle.style.transition = 'stroke-dashoffset 1s ease-in-out';
                progressCircle.style.strokeDashoffset = offset;
            }, 500);
        }
    }

    // تحريك الأرقام
    function animateNumbers() {
        const numberElements = document.querySelectorAll('.stat-number');
        
        numberElements.forEach(element => {
            const target = parseInt(element.textContent);
            const duration = 1000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 16);
        });
    }

    // تحسين شريط التنقل
    function enhanceNavbar() {
        const navbar = document.querySelector('.navbar');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(102, 126, 234, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                navbar.style.backdropFilter = 'none';
            }
        });
    }

    // تحسين البطاقات
    function enhanceCards() {
        const cards = document.querySelectorAll('.profile-card, .achievement-card, .stat-card, .progress-card, .recent-tasks-card, .categories-card');
        
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
            });
        });
    }

    // تحسين العناصر التفاعلية
    function enhanceInteractiveElements() {
        // تحسين الإنجازات
        const achievementItems = document.querySelectorAll('.achievement-item');
        achievementItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                if (this.classList.contains('unlocked')) {
                    this.style.transform = 'scale(1.02)';
                    this.style.boxShadow = '0 8px 25px rgba(40, 167, 69, 0.2)';
                }
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });

        // تحسين المهام
        const taskItems = document.querySelectorAll('.task-item');
        taskItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(8px)';
                this.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.boxShadow = 'none';
            });
        });

        // تحسين الفئات
        const categoryItems = document.querySelectorAll('.category-item');
        categoryItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(8px)';
                this.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.1)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.boxShadow = 'none';
            });
        });
    }

    // تحسين الأيقونات
    function enhanceIcons() {
        const icons = document.querySelectorAll('.stat-icon, .achievement-icon, .task-icon');
        
        icons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1) rotate(5deg)';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
            });
        });
    }

    // تحسين الأزرار
    function enhanceButtons() {
        const buttons = document.querySelectorAll('.btn');
        
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 6px 20px rgba(0, 0, 0, 0.15)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
            });
        });
    }

    // تحسين الصورة الشخصية
    function enhanceAvatar() {
        const avatar = document.querySelector('.avatar-circle');
        
        if (avatar) {
            avatar.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1) rotate(5deg)';
                this.style.boxShadow = '0 15px 35px rgba(102, 126, 234, 0.4)';
            });
            
            avatar.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
                this.style.boxShadow = '0 8px 25px rgba(102, 126, 234, 0.3)';
            });
        }
    }

    // تحسين التبويبات
    function enhanceTabs() {
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
            });
            
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    }

    // تحسين النماذج
    function enhanceForms() {
        const formControls = document.querySelectorAll('.form-control, .form-select');
        
        formControls.forEach(control => {
            control.addEventListener('focus', function() {
                this.style.borderColor = 'var(--primary-color)';
                this.style.boxShadow = '0 0 0 0.2rem rgba(102, 126, 234, 0.25)';
            });
            
            control.addEventListener('blur', function() {
                this.style.borderColor = '#e9ecef';
                this.style.boxShadow = 'none';
            });
        });
    }

    // تحسين التمرير
    function enhanceScrolling() {
        let ticking = false;
        
        function updateScrollEffects() {
            const scrolled = window.pageYOffset;
            const navbar = document.querySelector('.navbar');
            
            if (scrolled > 50) {
                navbar.style.background = 'rgba(102, 126, 234, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                navbar.style.backdropFilter = 'none';
            }
            
            ticking = false;
        }
        
        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateScrollEffects);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', requestTick);
    }

    // تحسين الأداء
    function optimizePerformance() {
        // تحسين الصور
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            img.loading = 'lazy';
        });

        // تحسين الخطوط
        const fontLink = document.createElement('link');
        fontLink.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap';
        fontLink.rel = 'stylesheet';
        document.head.appendChild(fontLink);
    }

    // تحسين إمكانية الوصول
    function enhanceAccessibility() {
        // إضافة ARIA labels
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            if (!button.getAttribute('aria-label')) {
                button.setAttribute('aria-label', button.textContent.trim());
            }
        });

        // إضافة keyboard navigation
        const interactiveElements = document.querySelectorAll('.stat-card, .achievement-item, .task-item, .category-item');
        interactiveElements.forEach(element => {
            element.setAttribute('tabindex', '0');
            element.setAttribute('role', 'button');
            
            element.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        });
    }

    // تحسين التجاوب
    function enhanceResponsiveness() {
        function handleResize() {
            const width = window.innerWidth;
            
            if (width < 768) {
                // تحسينات للهواتف
                document.body.classList.add('mobile-view');
            } else {
                document.body.classList.remove('mobile-view');
            }
        }
        
        window.addEventListener('resize', handleResize);
        handleResize();
    }

    // تحسين الألوان
    function enhanceColors() {
        // إضافة تأثيرات لونية
        const statCards = document.querySelectorAll('.stat-card');
        
        statCards.forEach((card, index) => {
            const colors = [
                'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)'
            ];
            
            const icon = card.querySelector('.stat-icon');
            if (icon) {
                icon.style.background = colors[index % colors.length];
            }
        });
    }

    // تحسين الرسوم المتحركة
    function enhanceAnimations() {
        // إضافة تأثيرات للعناصر عند الظهور
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('slide-up');
                }
            });
        }, observerOptions);
        
        const elements = document.querySelectorAll('.profile-card, .achievement-card, .stat-card, .progress-card, .recent-tasks-card, .categories-card');
        elements.forEach(el => {
            observer.observe(el);
        });
    }

    // تهيئة جميع الوظائف
    function init() {
        animateElements();
        animateProgressCircle();
        animateNumbers();
        enhanceNavbar();
        enhanceCards();
        enhanceInteractiveElements();
        enhanceIcons();
        enhanceButtons();
        enhanceAvatar();
        enhanceTabs();
        enhanceForms();
        enhanceScrolling();
        optimizePerformance();
        enhanceAccessibility();
        enhanceResponsiveness();
        enhanceColors();
        enhanceAnimations();
        
        // رسالة ترحيب
        setTimeout(() => {
            showMessage('ברוך הבא לפרופיל שלך!', 'success');
        }, 1000);
    }

    // تشغيل التهيئة
    init();
});
