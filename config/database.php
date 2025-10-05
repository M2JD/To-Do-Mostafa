<?php
// إعدادات قاعدة البيانات
// هذا الملف يحتوي على إعدادات الاتصال بقاعدة البيانات

// تضمين ملف التكوين الرئيسي
require_once __DIR__ . '/config.php';

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'tasks_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// دالة الاتصال بقاعدة البيانات
function getDatabaseConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // تسجيل الخطأ في ملف السجل
        error_log("Database connection failed: " . $e->getMessage());
        
        // عرض رسالة خطأ للمستخدم
        die("خطأ في الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.");
    }
}

// دالة اختبار الاتصال بقاعدة البيانات
function testDatabaseConnection() {
    try {
        $pdo = getDatabaseConnection();
        return ['success' => true, 'message' => 'الاتصال بقاعدة البيانات نجح'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'فشل الاتصال بقاعدة البيانات: ' . $e->getMessage()];
    }
}

// دالة إنشاء قاعدة البيانات إذا لم تكن موجودة
function createDatabaseIfNotExists() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        $pdo->exec($sql);
        
        return true;
    } catch (PDOException $e) {
        error_log("Failed to create database: " . $e->getMessage());
        return false;
    }
}

// دالة تنفيذ ملف SQL
function executeSqlFile($filepath) {
    try {
        $pdo = getDatabaseConnection();
        $sql = file_get_contents($filepath);
        
        // تقسيم الاستعلامات
        $statements = explode(';', $sql);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Failed to execute SQL file: " . $e->getMessage());
        return false;
    }
}

// دالة التحقق من وجود الجداول
function checkTablesExist() {
    try {
        $pdo = getDatabaseConnection();
        $tables = ['users', 'categories', 'tasks', 'notification_settings', 'notification_logs'];
        
        foreach ($tables as $table) {
            $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$table]);
            if (!$stmt->fetch()) {
                return false;
            }
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Failed to check tables: " . $e->getMessage());
        return false;
    }
}

// دالة إحصائيات قاعدة البيانات
function getDatabaseStats() {
    try {
        $pdo = getDatabaseConnection();
        $stats = [];
        
        // عدد المستخدمين
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $stats['users'] = $stmt->fetch()['count'];
        
        // عدد المهام
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM tasks");
        $stats['tasks'] = $stmt->fetch()['count'];
        
        // عدد الفئات
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
        $stats['categories'] = $stmt->fetch()['count'];
        
        return $stats;
    } catch (PDOException $e) {
        error_log("Failed to get database stats: " . $e->getMessage());
        return false;
    }
}
?>