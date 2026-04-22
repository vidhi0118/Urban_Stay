<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendMail($to, $subject, $message, $attachmentPath = null) {

    $mail = new PHPMailer(true);

    try {
        // SMTP CONFIG
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'vidhipatel01809@gmail.com';
        $mail->Password   = 'zbcqonmyjrmfwrlw'; // App password
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // SENDER
        $mail->setFrom('vidhipatel01809@gmail.com', 'Urban Stay');

        // RECEIVER
        $mail->addAddress($to);

        // ATTACHMENT (PDF)
        if ($attachmentPath && file_exists($attachmentPath)) {
            $mail->addAttachment($attachmentPath);
        }

        // EMAIL CONTENT
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}