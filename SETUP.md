# دليل الإعداد - Setup Guide

## المتطلبات الأساسية

### 1. متطلبات الخادم
- **PHP**: 7.4 أو أحدث
- **MySQL**: 5.7 أو أحدث
- **Apache/Nginx**: خادم ويب
- **Composer**: لإدارة التبعيات (اختياري)

### 2. إضافات PHP المطلوبة
- PDO
- PDO_MySQL
- OpenSSL
- cURL
- JSON
- mbstring

## خطوات الإعداد

### 1. إعداد قاعدة البيانات

```sql
-- إنشاء قاعدة البيانات
CREATE DATABASE task_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- استخدام قاعدة البيانات
USE task_management;

-- تشغيل ملف schema.sql
SOURCE database/schema.sql;
```

### 2. تكوين الإعدادات

#### تحديث `config/database.php`:
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_management');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_CHARSET', 'utf8mb4');
?>
```

#### تحديث `config/phpmailer.php`:
```php
<?php
// إعدادات SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_app_password');
define('SMTP_ENCRYPTION', 'tls');
?>
```

### 3. إعداد Cron Jobs

#### للـ Linux/Mac:
```bash
# فتح crontab
crontab -e

# إضافة المهمة (كل دقيقة)
* * * * * php /path/to/WebMostafa/cron/send_notifications.php
```

#### للـ Windows:
استخدم Task Scheduler لجدولة المهمة.

### 4. إعداد الأذونات

```bash
# إعطاء أذونات الكتابة لمجلد logs
chmod 755 logs/
chmod 644 logs/*.log
```

## اختبار التثبيت

### 1. اختبار قاعدة البيانات
- قم بزيارة `system_check.php` للتحقق من الاتصال

### 2. اختبار الإيميلات
- قم بإنشاء مهمة جديدة مع موعد انتهاء قريب
- تحقق من وصول الإشعارات

### 3. اختبار الواجهة
- قم بزيارة `index.php`
- سجل دخولك واختبر جميع الميزات

## استكشاف الأخطاء

### مشاكل شائعة:

#### 1. خطأ في قاعدة البيانات
```
SQLSTATE[HY000] [2002] Connection refused
```
**الحل**: تحقق من إعدادات قاعدة البيانات في `config/database.php`

#### 2. خطأ في الإيميلات
```
SMTP Error: Could not authenticate
```
**الحل**: تحقق من إعدادات SMTP في `config/phpmailer.php`

#### 3. خطأ في الأذونات
```
Permission denied
```
**الحل**: تحقق من أذونات الملفات والمجلدات

## الأمان

### 1. حماية الملفات الحساسة
```bash
# حماية ملفات الإعدادات
chmod 600 config/database.php
chmod 600 config/phpmailer.php
```

### 2. تحديث كلمات المرور الافتراضية
- غيّر كلمات المرور في ملفات الإعدادات
- استخدم كلمات مرور قوية

### 3. النسخ الاحتياطي
```bash
# نسخ احتياطي لقاعدة البيانات
mysqldump -u username -p task_management > backup.sql

# نسخ احتياطي للملفات
tar -czf project_backup.tar.gz WebMostafa/
```

## التطوير

### 1. إعداد بيئة التطوير
```bash
# تثبيت التبعيات
composer install

# تشغيل الخادم المحلي
php -S localhost:8000
```

### 2. اختبار التغييرات
- استخدم `test-navbar.html` لاختبار الـ navbar
- استخدم `system_check.php` لفحص النظام

## الدعم

للحصول على المساعدة:
1. راجع ملف `README.md`
2. تحقق من ملفات السجلات في `logs/`
3. استخدم `system_check.php` للتشخيص

---

**تم التطوير لطلاب الجامعة** 🎓
