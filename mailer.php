<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';


function sendMail($to, $subject, $body)
{
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'paavanvyas57@gmail.com';   // your Gmail
        $mail->Password = 'hzkpswiwhmjefxmf';           // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        // Must match authenticated Gmail or verified alias
        $mail->setFrom('paavanvyas57@gmail.com', 'Paavan Vyas - PHP Lecture - DEMO');
        $mail->addAddress($to);

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Expose real error instead of just false
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
