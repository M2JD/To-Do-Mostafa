-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 07:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tasks_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `color` varchar(7) DEFAULT '#007bff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `color`, `created_at`, `updated_at`) VALUES
(11, 1, 'Test', '#28a745', '2025-10-04 13:56:29', '2025-10-04 13:56:29'),
(12, 1, 'Test2', '#dc3545', '2025-10-04 13:56:53', '2025-10-04 13:56:53'),
(13, 1, 'Test3', '#007bff', '2025-10-04 13:57:01', '2025-10-04 13:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `task_id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 5, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار إشعار - 12:58:46\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 10:58:56'),
(2, 1, 6, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: اختبار رقم 2', 0, '2025-10-05 10:59:38'),
(3, 1, 7, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: اختبار رقم 3', 0, '2025-10-05 11:00:06'),
(4, 1, 5, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار إشعار - 12:58:46\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:02:43'),
(5, 1, 7, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 3\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:02:45'),
(6, 1, 5, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار إشعار - 12:58:46\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:03:30'),
(7, 1, 7, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 3\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:03:32'),
(8, 1, 8, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: اختبار رقم 4', 0, '2025-10-05 11:04:10'),
(9, 1, 8, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 4\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:10:29'),
(10, 1, 8, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 4\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:14:11'),
(11, 1, 8, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 4\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:18:21'),
(12, 1, 8, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 4\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:18:38'),
(13, 1, 8, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار رقم 4\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:19:11'),
(14, 1, 10, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار إشعار فوري - 14:23:30\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:23:30'),
(15, 1, 11, 'task_due', '⏰ مهمة مستحقة الآن!', 'المهمة \'اختبار النظام التلقائي - 14:27:15\' مستحقة الآن. يرجى مراجعتها وإكمالها في أقرب وقت ممكن.', 0, '2025-10-05 11:27:15'),
(16, 1, 12, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'משימת בדיקה - 14:34:21\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 11:34:21'),
(17, 1, 13, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: משימת בדיקה - 14:36', 0, '2025-10-05 11:35:38'),
(18, 1, 14, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'משימת בדיקה מלאה - 14:42:22\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 11:42:22'),
(19, 1, 15, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'בדיקה סופית - 14:48:31\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 11:48:31'),
(20, 1, 16, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: בדיקה - 14:50', 0, '2025-10-05 11:49:28'),
(21, 1, 17, 'task_created', 'משימה חדשה נוספה', 'משימה חדשה נוספה עם הכותרת: בדיקה - 14:54', 0, '2025-10-05 11:53:31'),
(22, 1, 8, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'اختبار رقم 4\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 12:05:02'),
(23, 1, 13, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'משימת בדיקה - 14:36\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 12:05:04'),
(24, 1, 16, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'בדיקה - 14:50\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 12:05:06'),
(25, 1, 17, 'task_due', '⏰ משימה נוכחית!', 'המשימה \'בדיקה - 14:54\' נוכחית עכשיו. אנא בדוק והשלם אותה בהקדם האפשרי.', 0, '2025-10-05 12:05:08'),
(26, 1, 1, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'test\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:50'),
(27, 1, 2, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'test2\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:51'),
(28, 1, 3, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'test3\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:53'),
(29, 1, 4, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'test4\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:55'),
(30, 1, 7, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'اختبار رقم 3\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:56'),
(31, 1, 8, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'اختبار رقم 4\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:05:58'),
(32, 1, 13, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'משימת בדיקה - 14:36\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:06:00'),
(33, 1, 16, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'בדיקה - 14:50\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:06:02'),
(34, 1, 17, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'בדיקה - 14:54\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:06:04'),
(35, 1, 18, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'اختبار تلقائي - 15:07:39\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:09:52'),
(36, 1, 18, 'task_expired', '⏰ זמן המשימה הסתיים!', 'המשימה \'اختبار تلقائي - 15:07:39\' הסתיים הזמן שלה. אנא בדוק והשלם אותה בהקדם האפשרי או עדכן את התאריך.', 0, '2025-10-05 12:10:16'),
(37, 1, 20, 'task_created', 'משימה חדשה נוספה', 'משימה חדשה נוספה עם הכותרת: اختبار 102', 0, '2025-10-05 12:14:33'),
(38, 1, 21, 'task_deleted', 'تم حذف مهمة', 'تم حذف المهمة: اختبار نهائي - 15:14:58', 0, '2025-10-05 13:06:30'),
(39, 1, 20, 'task_updated', 'تم تحديث مهمة', 'تم تحديث مهمة: test 102', 0, '2025-10-05 13:10:05'),
(40, 1, 20, 'task_updated', 'تم تحديث مهمة', 'تم تحديث مهمة: test 102', 0, '2025-10-05 13:10:07'),
(41, 1, 20, 'task_updated', 'تم تحديث مهمة', 'تم تحديث مهمة: test 103', 0, '2025-10-05 13:18:15'),
(42, 1, 20, 'task_updated', 'משימה עודכנה', 'משימה עודכנה: test 104', 0, '2025-10-05 13:21:59');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) DEFAULT NULL,
  `type` enum('task_created','task_updated','task_deleted','task_due') NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_logs`
--

INSERT INTO `notification_logs` (`id`, `user_id`, `task_id`, `type`, `title`, `message`, `sent_at`) VALUES
(1, 1, 2, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: test2', '2025-10-04 15:45:50'),
(2, 1, 3, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: test3', '2025-10-04 15:49:54'),
(3, 1, 4, 'task_created', 'تم إضافة مهمة جديدة', 'تم إضافة مهمة جديدة بعنوان: test4', '2025-10-04 16:13:08');

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email_notifications` tinyint(1) DEFAULT 1,
  `browser_notifications` tinyint(1) DEFAULT 1,
  `in_app_notifications` tinyint(1) DEFAULT 1,
  `sound_notifications` tinyint(1) DEFAULT 1,
  `task_created` tinyint(1) DEFAULT 1,
  `task_updated` tinyint(1) DEFAULT 1,
  `task_deleted` tinyint(1) DEFAULT 1,
  `task_due` tinyint(1) DEFAULT 1,
  `check_interval` int(11) DEFAULT 5,
  `cooldown_period` int(11) DEFAULT 30,
  `show_once_per_task` tinyint(1) DEFAULT 1,
  `disable_on_navigation` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_settings`
--

INSERT INTO `notification_settings` (`id`, `user_id`, `email_notifications`, `browser_notifications`, `in_app_notifications`, `sound_notifications`, `task_created`, `task_updated`, `task_deleted`, `task_due`, `check_interval`, `cooldown_period`, `show_once_per_task`, `disable_on_navigation`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 30, 1, 1, '2025-10-04 15:37:19', '2025-10-04 15:38:36'),
(2, 2, 1, 1, 1, 1, 1, 1, 1, 1, 5, 30, 1, 1, '2025-10-04 15:37:19', '2025-10-04 15:37:19');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('Low','Medium','High') DEFAULT 'Medium',
  `status` enum('Pending','Done','Trash') DEFAULT 'Pending',
  `due_date` datetime DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `due_notification_sent` tinyint(1) DEFAULT 0,
  `overdue_notification_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `category_id`, `title`, `description`, `priority`, `status`, `due_date`, `completed_at`, `created_at`, `updated_at`, `due_notification_sent`, `overdue_notification_sent`) VALUES
(1, 1, 11, 'test', 'i will test', 'Medium', 'Pending', '2025-10-04 17:03:00', NULL, '2025-10-04 14:02:23', '2025-10-05 12:05:51', 0, 1),
(2, 1, 12, 'test2', 'i will try it now', 'High', 'Pending', '2025-10-04 18:46:00', NULL, '2025-10-04 15:45:50', '2025-10-05 12:05:53', 0, 1),
(3, 1, 13, 'test3', 'test3', 'Low', 'Pending', '2025-10-04 18:50:00', NULL, '2025-10-04 15:49:54', '2025-10-05 12:05:55', 0, 1),
(4, 1, 11, 'test4', 'asdsa', 'High', 'Pending', '2025-10-04 19:14:00', NULL, '2025-10-04 16:13:08', '2025-10-05 12:05:56', 0, 1),
(6, 1, 11, 'اختبار رقم 2', 'تجربة', 'Medium', 'Pending', NULL, NULL, '2025-10-05 10:59:38', '2025-10-05 10:59:38', 0, 0),
(7, 1, 11, 'اختبار رقم 3', '', 'Medium', 'Pending', '2025-10-05 14:01:00', NULL, '2025-10-05 11:00:06', '2025-10-05 12:05:58', 0, 1),
(8, 1, 11, 'اختبار رقم 4', 'تجربه انتهاء الوقت', 'High', 'Pending', '2025-10-05 14:20:00', NULL, '2025-10-05 11:04:10', '2025-10-05 12:06:00', 1, 1),
(10, 1, NULL, 'اختبار إشعار فوري - 14:23:30', 'مهمة اختبار لإرسال إشعار Gmail فوري', 'High', 'Pending', '2025-10-05 15:23:30', NULL, '2025-10-05 11:23:30', '2025-10-05 11:23:32', 1, 0),
(11, 1, NULL, 'اختبار النظام التلقائي - 14:27:15', 'مهمة اختبار للنظام التلقائي', 'High', 'Pending', '2025-10-05 15:27:15', NULL, '2025-10-05 11:27:15', '2025-10-05 11:27:17', 1, 0),
(12, 1, NULL, 'משימת בדיקה - 14:34:21', 'משימת בדיקה להתראות בעברית', 'High', 'Pending', '2025-10-05 15:34:21', NULL, '2025-10-05 11:34:21', '2025-10-05 11:34:23', 1, 0),
(13, 1, 11, 'משימת בדיקה - 14:36', '', 'Medium', 'Pending', '2025-10-05 14:36:00', NULL, '2025-10-05 11:35:38', '2025-10-05 12:06:02', 1, 1),
(14, 1, NULL, 'משימת בדיקה מלאה - 14:42:22', 'משימת בדיקה מלאה לכל המערכת', 'High', 'Pending', '2025-10-05 15:42:22', NULL, '2025-10-05 11:42:22', '2025-10-05 11:42:24', 1, 0),
(15, 1, NULL, 'בדיקה סופית - 14:48:31', 'בדיקה סופית של כל המערכת', 'High', 'Pending', '2025-10-05 15:48:31', NULL, '2025-10-05 11:48:31', '2025-10-05 11:48:33', 1, 0),
(16, 1, 11, 'בדיקה - 14:50', '', 'Medium', 'Pending', '2025-10-05 14:50:00', NULL, '2025-10-05 11:49:28', '2025-10-05 12:06:04', 1, 1),
(17, 1, NULL, 'בדיקה - 14:54', '', 'Medium', 'Pending', '2025-10-05 15:02:00', NULL, '2025-10-05 11:59:00', '2025-10-05 12:06:05', 1, 1),
(18, 1, NULL, 'اختبار تلقائي - 15:07:39', 'משימה לבדיקת המערכת האוטומטית', 'High', 'Pending', '2025-10-05 15:08:39', NULL, '2025-10-05 12:07:39', '2025-10-05 12:10:18', 0, 1),
(19, 1, NULL, 'اختبار مضمون - 15:11:29', 'משימה לבדיקת המערכת המובטחת', 'High', 'Pending', '2025-10-05 15:13:00', NULL, '2025-10-05 12:11:29', '2025-10-05 12:12:18', 0, 0),
(20, 1, 11, 'test 104', 'tttt', 'High', 'Pending', '2025-10-05 15:16:00', NULL, '2025-10-05 12:14:33', '2025-10-05 13:21:59', 0, 0),
(21, 1, NULL, 'اختبار نهائي - 15:14:58', 'משימה לבדיקת המערכת הסופית', 'High', 'Trash', '2025-10-05 15:15:18', NULL, '2025-10-05 12:14:58', '2025-10-05 13:06:30', 0, 0),
(22, 1, NULL, 'اختبار رمز الأمان - 15:44:54', 'משימה לבדיקת קוד האבטחה', 'Medium', 'Done', NULL, '2025-10-05 13:05:41', '2025-10-05 12:44:54', '2025-10-05 13:05:41', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email_notifications` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `email_notifications`, `created_at`, `updated_at`) VALUES
(1, 'test', 'test@gmail.com', '$2y$10$9aWYVINnoyGRnVShrs3jeO/Q9c.3gLj.E7JvW5gizXwTRHs16m5zS', 1, '2025-10-04 13:15:33', '2025-10-05 17:34:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_category` (`user_id`,`name`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_sent_at` (`sent_at`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_settings` (`user_id`),
  ADD KEY `idx_notification_settings_user_id` (`user_id`),
  ADD KEY `idx_notification_settings_email` (`email_notifications`),
  ADD KEY `idx_notification_settings_browser` (`browser_notifications`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_priority` (`priority`),
  ADD KEY `idx_due_date` (`due_date`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_due_notification` (`due_notification_sent`),
  ADD KEY `idx_overdue_notification` (`overdue_notification_sent`),
  ADD KEY `idx_overdue_notification_sent` (`overdue_notification_sent`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notification_settings`
--
ALTER TABLE `notification_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD CONSTRAINT `notification_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_logs_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
