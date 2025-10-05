// نظام الإشعارات الصوتية والمرئية
class NotificationSystem {
    constructor() {
        this.audioContext = null;
        this.isPlaying = false;
        this.notificationSound = null;
        this.checkInterval = null;
        this.lastCheckTime = null;
        this.notifiedTasks = new Set(); // لتتبع المهام التي تم إشعارها
        this.notificationSettings = {
            checkInterval: 5 * 60 * 1000, // 5 دقائق بدلاً من دقيقة واحدة
            showOncePerTask: true, // إظهار إشعار واحد فقط لكل مهمة
            maxNotificationsPerSession: 10, // حد أقصى للإشعارات في الجلسة
            notificationCooldown: 30 * 60 * 1000, // 30 دقيقة بين الإشعارات للمهمة نفسها
            pageNavigationDelay: 30 * 1000, // 30 ثانية تأخير عند التنقل
            disableOnNavigation: true // تعطيل الإشعارات عند التنقل السريع
        };
        
        this.lastPageChange = Date.now();
        this.navigationTimeout = null;
        
        this.init();
    }
    
    async init() {
        // تهيئة الصوت
        await this.initAudio();
        
        // بدء فحص المهام المستحقة
        this.startChecking();
        
        // إضافة CSS للإشعارات
        this.addNotificationStyles();
        
        console.log('מערכת התראות הותחלה בהצלחה');
    }
    
    async initAudio() {
        try {
            // إنشاء سياق الصوت
            this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
            
            // إنشاء نغمة إشعار
            this.createNotificationSound();
            
        } catch (error) {
            console.warn('لا يمكن تهيئة الصوت:', error);
        }
    }
    
    createNotificationSound() {
        // إنشاء نغمة إشعار جميلة
        const duration = 0.5;
        const sampleRate = this.audioContext.sampleRate;
        const buffer = this.audioContext.createBuffer(1, sampleRate * duration, sampleRate);
        const data = buffer.getChannelData(0);
        
        // إنشاء نغمة متدرجة
        for (let i = 0; i < sampleRate * duration; i++) {
            const t = i / sampleRate;
            // نغمة متدرجة من 800Hz إلى 1200Hz
            const frequency = 800 + (400 * t);
            data[i] = Math.sin(2 * Math.PI * frequency * t) * Math.exp(-t * 3) * 0.3;
        }
        
        this.notificationSound = buffer;
    }
    
    playNotificationSound() {
        if (!this.audioContext || !this.notificationSound || this.isPlaying) {
            return;
        }
        
        try {
            this.isPlaying = true;
            
            // تشغيل النغمة
            const source = this.audioContext.createBufferSource();
            source.buffer = this.notificationSound;
            source.connect(this.audioContext.destination);
            source.start();
            
            // إعادة تعيين حالة التشغيل
            source.onended = () => {
                this.isPlaying = false;
            };
            
        } catch (error) {
            console.warn('لا يمكن تشغيل الصوت:', error);
            this.isPlaying = false;
        }
    }
    
    startChecking() {
        // فحص فوري عند تحميل الصفحة (مع تأخير قصير)
        setTimeout(() => {
            this.checkDueTasks();
        }, 2000); // تأخير ثانيتين عند تحميل الصفحة
        
        // فحص كل 5 دقائق (بدلاً من كل دقيقة)
        this.checkInterval = setInterval(() => {
            this.checkDueTasks();
        }, this.notificationSettings.checkInterval);
        
        // فحص عند العودة للصفحة (مع تأخير ذكي)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.handlePageReturn();
            }
        });
        
        // تتبع التنقل بين الصفحات
        this.trackPageNavigation();
        
        // تتبع النقرات على الروابط
        this.trackLinkClicks();
    }
    
    handlePageReturn() {
        const timeSinceLastChange = Date.now() - this.lastPageChange;
        
        // إذا مر أكثر من دقيقة منذ آخر تغيير صفحة، فحص الإشعارات
        if (timeSinceLastChange > 60000) {
            setTimeout(() => {
                this.checkDueTasks();
            }, this.notificationSettings.pageNavigationDelay);
        }
        // إذا كان التنقل سريع، تجاهل الإشعارات
        else {
            console.log('התראות הוזנחו בגלל ניווט מהיר');
        }
    }
    
    trackPageNavigation() {
        // تتبع تغيير الصفحة
        this.lastPageChange = Date.now();
        
        // إعادة تعيين التوقيت عند كل تنقل
        if (this.navigationTimeout) {
            clearTimeout(this.navigationTimeout);
        }
        
        this.navigationTimeout = setTimeout(() => {
            this.lastPageChange = Date.now();
        }, 1000);
    }
    
    trackLinkClicks() {
        // تتبع النقرات على جميع الروابط
        document.addEventListener('click', (event) => {
            const target = event.target.closest('a');
            if (target && target.href) {
                this.lastPageChange = Date.now();
                console.log('נעקב לחיצה על קישור:', target.href);
            }
        });
        
        // تتبع النقرات على الأزرار
        document.addEventListener('click', (event) => {
            const target = event.target.closest('button');
            if (target && (target.onclick || target.getAttribute('onclick'))) {
                this.lastPageChange = Date.now();
                console.log('נעקב לחיצה על כפתור');
            }
        });
    }
    
    async checkDueTasks() {
        // فحص إذا كان التنقل سريع
        const timeSinceLastChange = Date.now() - this.lastPageChange;
        if (this.notificationSettings.disableOnNavigation && timeSinceLastChange < 10000) {
            console.log('התראות הוזנחו בגלל ניווט מהיר');
            return;
        }
        
        try {
            const response = await fetch('api/notifications.php?action=get_due_tasks');
            const data = await response.json();
            
            if (data.success && data.tasks.length > 0) {
                // تصفية المهام التي لم يتم إشعارها بعد
                const newTasks = data.tasks.filter(task => {
                    const taskKey = `${task.id}_${task.due_date}`;
                    
                    // إذا كان الإعداد يمنع الإشعارات المكررة
                    if (this.notificationSettings.showOncePerTask) {
                        return !this.notifiedTasks.has(taskKey);
                    }
                    
                    // فحص فترة التهدئة
                    const lastNotification = localStorage.getItem(`notification_${taskKey}`);
                    if (lastNotification) {
                        const timeDiff = Date.now() - parseInt(lastNotification);
                        return timeDiff > this.notificationSettings.notificationCooldown;
                    }
                    
                    return true;
                });
                
                if (newTasks.length > 0) {
                    // تشغيل الصوت مرة واحدة فقط
                    this.playNotificationSound();
                    
                    // عرض الإشعارات الجديدة فقط
                    this.showNotifications(newTasks);
                    
                    // تسجيل المهام التي تم إشعارها
                    newTasks.forEach(task => {
                        const taskKey = `${task.id}_${task.due_date}`;
                        this.notifiedTasks.add(taskKey);
                        localStorage.setItem(`notification_${taskKey}`, Date.now().toString());
                    });
                    
                    // تحديث آخر وقت فحص
                    this.lastCheckTime = new Date();
                    
                    console.log(`הוענקו ${newTasks.length} משימות חדשות מתוך ${data.tasks.length}`);
                }
            }
            
        } catch (error) {
            console.error('שגיאה בבדיקת משימות נוכחיות:', error);
        }
    }
    
    showNotifications(tasks) {
        // تحديد عدد الإشعارات القصوى
        const maxNotifications = Math.min(tasks.length, 3); // حد أقصى 3 إشعارات في المرة الواحدة
        
        tasks.slice(0, maxNotifications).forEach((task, index) => {
            // تأخير الإشعارات بشكل تدريجي
            setTimeout(() => {
                this.showNotification(task);
            }, index * 1000); // ثانية واحدة بين كل إشعار
        });
        
        // إذا كان هناك مهام أكثر، عرض إشعار مجمع
        if (tasks.length > maxNotifications) {
            setTimeout(() => {
                this.showGroupedNotification(tasks.slice(maxNotifications));
            }, maxNotifications * 1000 + 1000);
        }
    }
    
    showNotification(task) {
        // إنشاء عنصر الإشعار
        const notification = document.createElement('div');
        notification.className = 'task-notification';
        
        // تحديد نوع الإشعار
        const isOverdue = new Date(task.due_date) < new Date();
        const notificationType = isOverdue ? 'overdue' : 'due';
        
        // إنشاء محتوى الإشعار
        notification.innerHTML = `
            <div class="notification-content">
                <div class="notification-icon">
                    <i class="fas fa-${isOverdue ? 'exclamation-triangle' : 'bell'}"></i>
                </div>
                <div class="notification-text">
                    <h6>${isOverdue ? 'משימה מאוחרת!' : 'משימה מגיעה לזמן'}</h6>
                    <p>${task.title}</p>
                    <small>תאריך יעד: ${this.formatDate(task.due_date)}</small>
                </div>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-primary" onclick="window.location.href='tasks.php?id=${task.id}'">
                        צפה
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="this.parentElement.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        // إضافة فئة النوع
        notification.classList.add(`notification-${notificationType}`);
        
        // إضافة الإشعار للصفحة
        let container = document.getElementById('notification-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notification-container';
            container.className = 'notification-container';
            document.body.appendChild(container);
        }
        
        container.appendChild(notification);
        
        // تأثير الظهور
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // إزالة الإشعار بعد 10 ثوان
        setTimeout(() => {
            if (notification.parentElement) {
                notification.classList.add('hide');
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 10000);
        
        // إضافة تأثير اهتزاز للصفحة
        this.vibratePage();
    }
    
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('he-IL', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    showGroupedNotification(remainingTasks) {
        const notification = document.createElement('div');
        notification.className = 'task-notification notification-grouped';
        
        const isOverdue = remainingTasks.some(task => new Date(task.due_date) < new Date());
        const notificationType = isOverdue ? 'overdue' : 'due';
        
        notification.innerHTML = `
            <div class="notification-content">
                <div class="notification-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="notification-text">
                    <h6>${isOverdue ? 'משימות מאוחרות נוספות!' : 'משימות נוספות מגיעות לזמן'}</h6>
                    <p>יש לך ${remainingTasks.length} משימות נוספות</p>
                    <small>לחץ לצפייה בכל המשימות</small>
                </div>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-primary" onclick="window.location.href='tasks.php'">
                        צפה בכל המשימות
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="this.parentElement.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        notification.classList.add(`notification-${notificationType}`);
        
        let container = document.getElementById('notification-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notification-container';
            container.className = 'notification-container';
            document.body.appendChild(container);
        }
        
        container.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.classList.add('hide');
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 15000); // 15 ثانية للإشعار المجمع
    }
    
    vibratePage() {
        // تأثير اهتزاز خفيف للصفحة
        if (navigator.vibrate) {
            navigator.vibrate([200, 100, 200]);
        }
        
        // تأثير بصري للصفحة
        document.body.style.animation = 'notificationPulse 0.5s ease-in-out';
        setTimeout(() => {
            document.body.style.animation = '';
        }, 500);
    }
    
    addNotificationStyles() {
        const styles = `
            <style>
                .notification-container {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    max-width: 400px;
                }
                
                .task-notification {
                    background: white;
                    border-radius: 15px;
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
                    margin-bottom: 15px;
                    transform: translateX(100%);
                    opacity: 0;
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    border-right: 4px solid #007bff;
                    overflow: hidden;
                }
                
                .task-notification.show {
                    transform: translateX(0);
                    opacity: 1;
                }
                
                .task-notification.hide {
                    transform: translateX(100%);
                    opacity: 0;
                }
                
                .task-notification.notification-overdue {
                    border-right-color: #dc3545;
                    background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 100%);
                }
                
                .task-notification.notification-due {
                    border-right-color: #ffc107;
                    background: linear-gradient(135deg, #fffbf0 0%, #fff3cd 100%);
                }
                
                .notification-content {
                    display: flex;
                    align-items: center;
                    padding: 20px;
                    gap: 15px;
                }
                
                .notification-icon {
                    font-size: 24px;
                    color: #007bff;
                    min-width: 30px;
                    text-align: center;
                }
                
                .notification-overdue .notification-icon {
                    color: #dc3545;
                }
                
                .notification-due .notification-icon {
                    color: #ffc107;
                }
                
                .notification-text {
                    flex: 1;
                }
                
                .notification-text h6 {
                    margin: 0 0 8px 0;
                    font-size: 16px;
                    font-weight: 700;
                    color: #333;
                }
                
                .notification-text p {
                    margin: 0 0 5px 0;
                    font-size: 14px;
                    color: #666;
                    font-weight: 600;
                }
                
                .notification-text small {
                    font-size: 12px;
                    color: #888;
                }
                
                .notification-actions {
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                }
                
                .notification-actions .btn {
                    padding: 6px 12px;
                    font-size: 12px;
                    border-radius: 20px;
                    font-weight: 600;
                }
                
                @keyframes notificationPulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.02); }
                    100% { transform: scale(1); }
                }
                
                @media (max-width: 768px) {
                    .notification-container {
                        top: 10px;
                        right: 10px;
                        left: 10px;
                        max-width: none;
                    }
                    
                    .task-notification {
                        transform: translateY(-100%);
                    }
                    
                    .task-notification.show {
                        transform: translateY(0);
                    }
                    
                    .task-notification.hide {
                        transform: translateY(-100%);
                    }
                }
            </style>
        `;
        
        document.head.insertAdjacentHTML('beforeend', styles);
    }
    
    // دالة لإيقاف النظام
    stop() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
        }
    }
    
    // دالة لاختبار النظام
    testNotification() {
        const testTask = {
            id: 'test',
            title: 'משימת בדיקה',
            due_date: new Date().toISOString(),
            category_name: 'בדיקות'
        };
        
        this.playNotificationSound();
        this.showNotification(testTask);
    }
    
    // دالة لإعادة تعيين الإشعارات
    resetNotifications() {
        this.notifiedTasks.clear();
        
        // مسح البيانات المحفوظة محلياً
        const keys = Object.keys(localStorage);
        keys.forEach(key => {
            if (key.startsWith('notification_')) {
                localStorage.removeItem(key);
            }
        });
        
        console.log('אופסו כל ההתראות');
    }
    
    // دالة لتحديث إعدادات الإشعارات
    updateSettings(newSettings) {
        this.notificationSettings = { ...this.notificationSettings, ...newSettings };
        console.log('הגדרות התראות עודכנו:', this.notificationSettings);
    }
}

// إنشاء مثيل من نظام الإشعارات
const notificationSystem = new NotificationSystem();

// تصدير للاستخدام العام
window.NotificationSystem = notificationSystem;

// دوال للاستخدام العام
window.testNotification = () => {
    notificationSystem.testNotification();
};

window.resetNotifications = () => {
    notificationSystem.resetNotifications();
};

window.updateNotificationSettings = (settings) => {
    notificationSystem.updateSettings(settings);
};

// دالة لإيقاف الإشعارات مؤقتاً
window.pauseNotifications = () => {
    notificationSystem.stop();
    console.log('התראות הושהה זמנית');
};

// دالة لاستئناف الإشعارات
window.resumeNotifications = () => {
    notificationSystem.startChecking();
    console.log('התראות חודשו');
};
