/**
 * Official Modern Navbar JavaScript
 * מערכת ניהול משימות - JavaScript للـ Navbar الرسمي
 */

class OfficialNavbar {
    constructor() {
        this.navbar = null;
        this.init();
    }

    init() {
        this.createNavbar();
        this.attachEventListeners();
        this.addScrollEffects();
        this.addActiveState();
    }

    createNavbar() {
        // التحقق من وجود navbar موجود أولاً
        const existingNavbar = document.querySelector('.official-navbar');
        if (existingNavbar) {
            console.log('Removing existing navbar');
            existingNavbar.remove();
        }

        // إنشاء الـ navbar HTML مع تصميم احترافي وقوي
        const navbarHTML = `
            <nav class="navbar navbar-expand-lg official-navbar">
                <div class="container-fluid">
                    <a class="navbar-brand" href="dashboard.php">
                        <i class="fas fa-tasks"></i>
                        מערכת ניהול משימות
                    </a>
                    
                    <!-- Mobile Toggle Button -->
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <!-- Navigation Links -->
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <div class="navbar-nav ms-auto">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-home"></i>
                                <span>דף הבית</span>
                            </a>
                            <a class="nav-link" href="tasks.php">
                                <i class="fas fa-list"></i>
                                <span>המשימות</span>
                            </a>
                            <a class="nav-link" href="categories.php">
                                <i class="fas fa-tags"></i>
                                <span>קטגוריות</span>
                            </a>
                            <a class="nav-link" href="settings.php">
                                <i class="fas fa-cog"></i>
                                <span>הגדרות</span>
                            </a>
                            <a class="nav-link profile-btn" href="profile.php">
                                <i class="fas fa-user-circle"></i>
                                <span>פרופיל</span>
                            </a>
                            <a class="nav-link logout-btn" href="#" onclick="logout(); return false;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>התנתק</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        `;

        // إدراج الـ navbar في بداية body
        document.body.insertAdjacentHTML('afterbegin', navbarHTML);
        this.navbar = document.querySelector('.official-navbar');
        
        // إضافة Bootstrap toggle functionality
        this.initializeBootstrapToggle();
        
        // التأكد من أن الأزرار ظهرت
        const buttons = this.navbar.querySelectorAll('.nav-link');
        console.log('Navbar created with buttons:', buttons.length);
        
        // إضافة class show للقائمة على البيسي
        if (window.innerWidth >= 992) {
            const collapse = this.navbar.querySelector('.navbar-collapse');
            if (collapse) {
                collapse.classList.add('show');
                collapse.style.display = 'flex';
            }
        }
        
        return this.navbar;
    }

    attachEventListeners() {
        // التأكد من وجود الـ navbar
        if (!this.navbar) {
            console.error('Navbar not found when attaching event listeners');
            return;
        }

        // إضافة تأثيرات النقر
        const navLinks = this.navbar.querySelectorAll('.nav-link');
        console.log('Attaching event listeners to', navLinks.length, 'nav links');
        
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                this.addClickEffect(e.target);
                
                // تأثير خاص لزر البروفايل
                if (link.classList.contains('profile-btn')) {
                    this.addProfileClickEffect(link);
                }
                
                // إغلاق الـ navbar على الهاتف عند النقر على رابط - تم تعطيله حسب طلب المستخدم
                // if (window.innerWidth <= 767) {
                //     const collapse = this.navbar.querySelector('.navbar-collapse');
                //     const toggler = this.navbar.querySelector('.navbar-toggler');
                //     
                //     if (collapse && toggler) {
                //         // إخفاء مباشر مع الـ classes المخصصة
                //         collapse.classList.remove('show', 'navbar-visible');
                //         collapse.classList.add('navbar-hidden');
                //         toggler.setAttribute('aria-expanded', 'false');
                //         collapse.style.display = 'none';
                //         collapse.style.opacity = '0';
                //         collapse.style.visibility = 'hidden';
                //         collapse.style.transform = 'translateY(-10px)';
                //     }
                // }
            });
        });

        // إضافة تأثيرات التمرير
        window.addEventListener('scroll', () => {
            this.handleScroll();
        });

        // إضافة تأثيرات التركيز
        navLinks.forEach(link => {
            link.addEventListener('focus', (e) => {
                this.addFocusEffect(e.target);
            });
            
            link.addEventListener('blur', (e) => {
                this.removeFocusEffect(e.target);
            });
            
            // تأثيرات hover خاصة لزر البروفايل
            if (link.classList.contains('profile-btn')) {
                link.addEventListener('mouseenter', (e) => {
                    this.addProfileHoverEffect(e.target);
                });
                
                link.addEventListener('mouseleave', (e) => {
                    this.removeProfileHoverEffect(e.target);
                });
            }
        });

        // ضمان إخفاء الـ navbar على الهاتف بشكل افتراضي
        this.ensureMobileNavbarHidden();

        // إضافة event listener لتغيير حجم الشاشة
        window.addEventListener('resize', () => {
            this.ensureMobileNavbarHidden();
        });

        // ضمان أن الـ navbar يبقى ظاهراً على الديسكتوب
        this.ensureDesktopNavbarVisible();

        // إضافة event listener لضمان بقاء الـ navbar ظاهراً على الديسكتوب
        document.addEventListener('click', (e) => {
            if (window.innerWidth > 767) {
                this.ensureDesktopNavbarVisible();
            }
        });

        // إضافة event listener لضمان عمل الـ navbar بشكل صحيح
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.ensureMobileNavbarHidden();
            }, 100);
        });
    }

    addScrollEffects() {
        let lastScrollY = window.scrollY;
        
        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                this.navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                this.navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.15)';
            } else {
                this.navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                this.navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
            
            lastScrollY = currentScrollY;
        });
    }

    addActiveState() {
        const currentPage = window.location.pathname.split('/').pop();
        const navLinks = this.navbar.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && href.includes(currentPage)) {
                link.classList.add('active');
            }
        });
    }

    addClickEffect(element) {
        element.style.transform = 'scale(0.95)';
        setTimeout(() => {
            element.style.transform = '';
        }, 150);
    }

    addProfileClickEffect(element) {
        // تأثير خاص لزر البروفايل
        element.style.transform = 'scale(0.95) rotate(5deg)';
        element.style.boxShadow = '0 0 20px rgba(40, 167, 69, 0.6)';
        
        setTimeout(() => {
            element.style.transform = '';
            element.style.boxShadow = '';
        }, 200);
        
        console.log('Profile button clicked with special effect');
    }

    addProfileHoverEffect(element) {
        // تأثير hover خاص لزر البروفايل
        element.style.transform = 'translateY(-3px) scale(1.05)';
        element.style.boxShadow = '0 10px 30px rgba(40, 167, 69, 0.5)';
        element.style.filter = 'brightness(1.1)';
        
        // تأثير على الأيقونة
        const icon = element.querySelector('i');
        if (icon) {
            icon.style.transform = 'scale(1.2) rotate(10deg)';
            icon.style.color = '#ffffff';
        }
    }

    removeProfileHoverEffect(element) {
        // إزالة تأثير hover
        element.style.transform = '';
        element.style.boxShadow = '';
        element.style.filter = '';
        
        // إزالة تأثير الأيقونة
        const icon = element.querySelector('i');
        if (icon) {
            icon.style.transform = '';
            icon.style.color = '';
        }
    }

    addTogglerEffects(toggler) {
        // إضافة تأثيرات خاصة للـ toggler
        toggler.addEventListener('mouseenter', () => {
            toggler.style.transform = 'scale(1.05)';
            toggler.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.2)';
        });
        
        toggler.addEventListener('mouseleave', () => {
            toggler.style.transform = '';
            toggler.style.boxShadow = '';
        });
        
        toggler.addEventListener('mousedown', () => {
            toggler.style.transform = 'scale(0.95)';
        });
        
        toggler.addEventListener('mouseup', () => {
            toggler.style.transform = 'scale(1.05)';
        });
        
        // تأثير خاص عند النقر
        toggler.addEventListener('click', () => {
            toggler.style.transform = 'scale(0.9)';
            setTimeout(() => {
                toggler.style.transform = '';
            }, 150);
        });
        
        console.log('Toggler effects added successfully');
    }

    removeDesktopHideListeners() {
        // إزالة أي event listeners قد تخفي الـ navbar على الديسكتوب
        const collapse = this.navbar.querySelector('.navbar-collapse');
        
        if (collapse) {
            // إزالة جميع event listeners من الـ collapse
            const newCollapse = collapse.cloneNode(true);
            collapse.parentNode.replaceChild(newCollapse, collapse);
            
            // ضمان أن الـ navbar يبقى ظاهراً على الديسكتوب
            newCollapse.classList.add('show', 'navbar-visible');
            newCollapse.classList.remove('navbar-hidden');
            newCollapse.style.display = 'flex';
            newCollapse.style.opacity = '1';
            newCollapse.style.visibility = 'visible';
            newCollapse.style.transform = 'translateY(0)';
            
            console.log('Desktop hide listeners removed');
        }
    }

    ensureDesktopNavbarVisible() {
        // ضمان أن الـ navbar يبقى ظاهراً على الديسكتوب
        if (window.innerWidth > 767) {
            const collapse = this.navbar.querySelector('.navbar-collapse');
            
            if (collapse) {
                // إزالة جميع classes التي قد تخفي الـ navbar
                collapse.classList.remove('navbar-hidden');
                collapse.classList.add('show', 'navbar-visible');
                
                // ضمان الإظهار بالقوة
                collapse.style.display = 'flex';
                collapse.style.opacity = '1';
                collapse.style.visibility = 'visible';
                collapse.style.transform = 'translateY(0)';
                collapse.style.position = 'static';
                collapse.style.float = 'none';
                collapse.style.width = 'auto';
                collapse.style.marginTop = '0';
                collapse.style.backgroundColor = 'transparent';
                collapse.style.border = '0';
                collapse.style.boxShadow = 'none';
                
                console.log('Desktop navbar forced to stay visible');
            }
        }
    }

    addFocusEffect(element) {
        element.style.outline = '2px solid #667eea';
        element.style.outlineOffset = '2px';
    }

    removeFocusEffect(element) {
        element.style.outline = '';
        element.style.outlineOffset = '';
    }

    handleScroll() {
        const scrollY = window.scrollY;
        
        if (scrollY > 50) {
            this.navbar.classList.add('scrolled');
        } else {
            this.navbar.classList.remove('scrolled');
        }
    }

    initializeBootstrapToggle() {
        // تهيئة Bootstrap collapse functionality
        const toggler = this.navbar.querySelector('.navbar-toggler');
        const collapse = this.navbar.querySelector('.navbar-collapse');
        
        if (toggler && collapse) {
            // إزالة أي event listeners موجودة مسبقاً
            toggler.removeEventListener('click', this.handleToggleClick);
            
            // إنشاء دالة جديدة للتعامل مع النقر
            this.handleToggleClick = (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // التحقق من الحالة الحالية بناءً على الـ classes المخصصة
                const isCurrentlyShown = collapse.classList.contains('show') || 
                                       collapse.classList.contains('navbar-visible') ||
                                       collapse.style.display === 'block' || 
                                       collapse.style.display === 'flex';
                
                if (isCurrentlyShown) {
                    // إخفاء الـ navbar
                    this.hideNavbar(collapse, toggler);
                    console.log('Navbar hidden');
                } else {
                    // إظهار الـ navbar
                    this.showNavbar(collapse, toggler);
                    console.log('Navbar shown');
                }
            };
            
            // إضافة event listener جديد
            toggler.addEventListener('click', this.handleToggleClick);
            
            // إضافة تأثيرات خاصة للـ toggler
            this.addTogglerEffects(toggler);
            
            // إزالة إغلاق القائمة عند النقر خارجها - تم تعطيله حسب طلب المستخدم
            // لا نضيف أي event listener للنقر خارج الـ navbar
        }
    }

    ensureMobileNavbarHidden() {
        // ضمان إخفاء الـ navbar على الهاتف بشكل افتراضي
        const collapse = this.navbar.querySelector('.navbar-collapse');
        const toggler = this.navbar.querySelector('.navbar-toggler');
        
        if (collapse && toggler) {
            if (window.innerWidth <= 767) {
                // على الهاتف - إخفاء الـ navbar
                collapse.classList.remove('show', 'navbar-visible');
                collapse.classList.add('navbar-hidden');
                toggler.setAttribute('aria-expanded', 'false');
                collapse.style.display = 'none';
                collapse.style.opacity = '0';
                collapse.style.visibility = 'hidden';
                collapse.style.transform = 'translateY(-10px)';
            } else {
                // على الديسكتوب - إظهار الـ navbar دائماً
                collapse.classList.add('show', 'navbar-visible');
                collapse.classList.remove('navbar-hidden');
                toggler.setAttribute('aria-expanded', 'true');
                collapse.style.display = 'flex';
                collapse.style.opacity = '1';
                collapse.style.visibility = 'visible';
                collapse.style.transform = 'translateY(0)';
                
                // إزالة أي event listeners قد تخفي الـ navbar على الديسكتوب
                this.removeDesktopHideListeners();
            }
        }
    }

    hideNavbar(collapse, toggler) {
        // إخفاء الـ navbar
        collapse.classList.remove('show', 'navbar-visible');
        collapse.classList.add('navbar-hidden');
        toggler.setAttribute('aria-expanded', 'false');
        
        // إضافة CSS مباشر لضمان الإخفاء
        collapse.style.display = 'none';
        collapse.style.opacity = '0';
        collapse.style.visibility = 'hidden';
        collapse.style.transform = 'translateY(-10px)';
        collapse.style.transition = 'all 0.3s ease';
        
        console.log('Navbar hidden - classes:', collapse.className);
    }

    showNavbar(collapse, toggler) {
        // إظهار الـ navbar
        collapse.classList.add('show', 'navbar-visible');
        collapse.classList.remove('navbar-hidden');
        toggler.setAttribute('aria-expanded', 'true');
        
        // إضافة CSS مباشر لضمان الإظهار
        collapse.style.display = 'block';
        collapse.style.opacity = '1';
        collapse.style.visibility = 'visible';
        collapse.style.transform = 'translateY(0)';
        collapse.style.transition = 'all 0.3s ease';
        
        console.log('Navbar shown - classes:', collapse.className);
    }

    // دالة تسجيل الخروج
    static logout() {
        if (confirm('האם אתה בטוח שברצונך להתנתק?')) {
            fetch('api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=logout'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'index.php';
                } else {
                    alert('שגיאה בהתנתקות: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('שגיאה בהתנתקות');
            });
        }
    }
}

// تهيئة الـ navbar عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing navbar...');
    new OfficialNavbar();
});

// تهيئة إضافية عند تحميل الصفحة بالكامل
window.addEventListener('load', () => {
    console.log('Window loaded, checking navbar...');
    const navbar = document.querySelector('.official-navbar');
    if (navbar) {
        const buttons = navbar.querySelectorAll('.nav-link');
        console.log('Navbar found with', buttons.length, 'buttons');
        if (buttons.length === 0) {
            console.log('No buttons found, recreating navbar...');
            new OfficialNavbar();
        } else {
            // ضمان أن الـ navbar يعمل بشكل صحيح
            const collapse = navbar.querySelector('.navbar-collapse');
            const toggler = navbar.querySelector('.navbar-toggler');
            
            if (collapse && toggler) {
                if (window.innerWidth <= 767) {
                    // على الهاتف - إخفاء الـ navbar
                    collapse.classList.remove('show', 'navbar-visible');
                    collapse.classList.add('navbar-hidden');
                    toggler.setAttribute('aria-expanded', 'false');
                    collapse.style.display = 'none';
                    collapse.style.opacity = '0';
                    collapse.style.visibility = 'hidden';
                    collapse.style.transform = 'translateY(-10px)';
                } else {
                    // على الديسكتوب - إظهار الـ navbar
                    collapse.classList.add('show', 'navbar-visible');
                    collapse.classList.remove('navbar-hidden');
                    toggler.setAttribute('aria-expanded', 'true');
                    collapse.style.display = 'flex';
                    collapse.style.opacity = '1';
                    collapse.style.visibility = 'visible';
                    collapse.style.transform = 'translateY(0)';
                }
            }
        }
    } else {
        console.log('No navbar found, creating new one...');
        new OfficialNavbar();
    }
});

// جعل دالة logout متاحة عالمياً
window.logout = OfficialNavbar.logout;

// دالة لإنشاء الـ navbar بشكل مباشر
window.createNavbar = function() {
    console.log('Creating navbar directly...');
    new OfficialNavbar();
};

// دالة للتحقق من حالة الـ navbar
window.checkNavbar = function() {
    const navbar = document.querySelector('.official-navbar');
    if (navbar) {
        const buttons = navbar.querySelectorAll('.nav-link');
        const collapse = navbar.querySelector('.navbar-collapse');
        const isVisible = collapse && (collapse.classList.contains('show') || window.innerWidth >= 992);
        
        console.log('Navbar status:', {
            exists: true,
            buttonsCount: buttons.length,
            buttons: Array.from(buttons).map(btn => btn.textContent.trim()),
            isVisible: isVisible,
            screenWidth: window.innerWidth
        });
        return {
            exists: true,
            buttonsCount: buttons.length,
            buttons: Array.from(buttons).map(btn => btn.textContent.trim()),
            isVisible: isVisible,
            screenWidth: window.innerWidth
        };
    } else {
        console.log('Navbar does not exist');
        return { exists: false };
    }
};

// دالة لإجبار ظهور الـ navbar على البيسي
window.forceShowNavbar = function() {
    const navbar = document.querySelector('.official-navbar');
    if (navbar) {
        const collapse = navbar.querySelector('.navbar-collapse');
        if (collapse) {
            collapse.classList.add('show');
            collapse.style.display = 'flex';
            collapse.style.visibility = 'visible';
            collapse.style.opacity = '1';
            console.log('Forced navbar to show');
        }
    }
};

// إضافة تأثيرات إضافية للـ navbar
document.addEventListener('DOMContentLoaded', () => {
    // تأثير الظهور التدريجي
    const navbar = document.querySelector('.official-navbar');
    if (navbar) {
        navbar.style.opacity = '0';
        navbar.style.transform = 'translateY(-20px)';
        
        setTimeout(() => {
            navbar.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            navbar.style.opacity = '1';
            navbar.style.transform = 'translateY(0)';
        }, 100);
    }
    
    // تأثيرات النقر المتقدمة
    const navLinks = document.querySelectorAll('.official-navbar .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('mousedown', (e) => {
            e.target.style.transform = 'scale(0.95)';
        });
        
        link.addEventListener('mouseup', (e) => {
            e.target.style.transform = '';
        });
        
        link.addEventListener('mouseleave', (e) => {
            e.target.style.transform = '';
        });
    });
});

// دعم الوضع المظلم
if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.documentElement.setAttribute('data-theme', 'dark');
}

// مراقبة تغيير الوضع المظلم
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (e.matches) {
        document.documentElement.setAttribute('data-theme', 'dark');
    } else {
        document.documentElement.removeAttribute('data-theme');
    }
});
