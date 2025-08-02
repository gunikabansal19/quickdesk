<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

function sendTicketEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);  // true enables exceptions

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';     // ✅ Use a real SMTP host like Gmail, SendGrid, etc.
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com'; // ✅ Your Gmail or SMTP login
        $mail->Password   = 'your-app-password';     // ⚠️ Use App Password, not your Gmail password!
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom('your-email@gmail.com', 'QuickDesk Support');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(false); // Set to true if you want to send HTML email
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
