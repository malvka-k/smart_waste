<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendMail($to, $subject, $message){

    $mail = new PHPMailer(true);

    try{
        // 🔧 SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;

        $mail->Username   = "smartcitywastehelp@gmail.com"; // your email
        $mail->Password   = "nzcq gopp qfwh lcls"; // 🔴 replace with new app password

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ✅ SENDER DETAILS
        $mail->setFrom("smartcitywastehelp@gmail.com", "Smart Waste Management System");
        $mail->addReplyTo("smartcitywastehelp@gmail.com", "Smart Waste Management System");

        // ✅ UNIQUE MESSAGE ID (PREVENTS GMAIL THREADING)
        $mail->MessageID = '<' . time() . '@smartwaste.local>';

        // ✅ EXTRA HEADERS (ANTI-QUOTED FIX)
        $mail->addCustomHeader('X-Auto-Response-Suppress', 'All');
        $mail->addCustomHeader('Precedence', 'bulk');
        $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());

        // ✅ RECEIVER
        $mail->addAddress($to);

        // ✅ EMAIL FORMAT
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // ✅ BODY
        $mail->Body    = $message;

        // ✅ FALLBACK (PLAIN TEXT)
        $mail->AltBody = strip_tags($message);

        // 🚀 SEND MAIL
        $mail->send();

        return true;

    } catch (Exception $e){
        echo "Mail Error: " . $mail->ErrorInfo;
        return false;
    }
}
?>