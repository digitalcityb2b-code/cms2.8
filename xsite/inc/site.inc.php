<?php
function sendEmail($emailData = array())
{
    require_once(ABSLIBPATH. "/lib/phpmailer/MXPHPMailer.php");
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPDebug = false; //true
    // $mail->Host     = 'smtp.sendgrid.net';  // Specify main and backup SMTP servers
    // $mail->SMTPAuth = true;                               // Enable SMTP authentication
    // $mail->Username = 'chaitanya.kakade.dev@gmail.com';                 // SMTP username
    // $mail->Password = 'maxdigi132';                 // SMTP password

    $mail->Host     = 'smtp.gmail.com';  // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                 // Enable SMTP authentication
    $mail->Username = 'info@maxdigi.com';             // SMTP username
    $mail->Password = 'MX#OFFHR7733';                 // SMTP password
    $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
    $mail->Port = 25;

    if ($emailData['fromEmail'] && $emailData['fromName']) {
        $mail->From = $emailData['fromEmail'];
        $mail->FromName = $emailData['fromName'];
    }
    $mail->FromName = 'Kynd';
    $mail->From = $mail->Username ;
    $mail->SetFrom($mail->From, $mail->FromName);

    if (isset($emailData['toEmail']) && sizeof($emailData['toEmail']) > 0) {
        foreach ($emailData['toEmail'] as $email => $name) {
            $mail->AddAddress($email, $name);
        }
    }

    if (isset($emailData['ccEmail']) && sizeof($emailData['ccEmail']) > 0) {
        foreach ($emailData['ccEmail'] as $email => $name) {
            $mail->AddCC($email, $name);
        }
    }

    if (isset($emailData['bccEmail']) && sizeof($emailData['bccEmail']) > 0) {
        foreach ($emailData['bccEmail'] as $email => $name) {
            $mail->AddBCC($email, $name);
        }
    }

    if ($emailData['attachment'] != "") {
        $attachment = explode(",", $emailData['attachment']);
        foreach ($attachment as $file) {
            $mail->AddAttachment($file);
        }
    }

    $mail->Subject = $emailData['subject'];
    $mail->Body    = $emailData['body'];
    $mail->ContentType = "text/html";

    if ($mail->Send()) {
        return true;
    } else {
        return false;
    }
}
