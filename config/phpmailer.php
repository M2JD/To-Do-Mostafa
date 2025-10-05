<?php
/**
 * ملف إعداد PHPMailer
 * يضمن تحميل PHPMailer مرة واحدة فقط
 */

// فحص شامل للكلاسات
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    // تحميل PHPMailer الحقيقي
    require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../PHPMailer/SMTP.php';
    require_once __DIR__ . '/../PHPMailer/Exception.php';
}

// دالة مساعدة لإنشاء كائن PHPMailer
function createPHPMailer() {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // إعدادات SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // المرسل
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        
        return $mail;
    } catch (Exception $e) {
        error_log("PHPMailer setup error: " . $e->getMessage());
        return false;
    }
}

// دالة إرسال إيميل بسيطة
function sendSimpleEmail($to, $toName, $subject, $message) {
    $mail = createPHPMailer();
    
    if (!$mail) {
        return false;
    }
    
    try {
        $mail->addAddress($to, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>
