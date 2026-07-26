<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

function sendOTP($toEmail, $otp)
{
    $mail = new PHPMailer(true);

    try
    {
        $mail->isSMTP();

        $mail->Host = 'smtp-relay.brevo.com';

        $mail->SMTPAuth = true;

        $mail->Username = 'b00da8001@smtp-brevo.com';

        // Paste your SMTP Key here
        $mail->Password = 'YOUR_BREVO_SMTP_KEY';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        $mail->setFrom(
            'harshithaganta0707@gmail.com',
            'WE HELP Platform'
        );

        $mail->addAddress($toEmail);

        $mail->isHTML(true);

        $mail->Subject = 'WE HELP - Email Verification OTP';

        $mail->Body = "
        <h2>WE HELP Platform</h2>

        <p>Your Email Verification OTP is:</p>

        <h1 style='color:#28a745;'>$otp</h1>

        <p>Please do not share this OTP with anyone.</p>

        <p>Regards,<br>WE HELP Team</p>
        ";

        $mail->send();

        return true;
    }
    catch(Exception $e)
    {
        return false;
    }
}
?>