<?php
session_start();

include 'db.php';
include 'mail_config.php';

$email = $_POST['email'] ?? '';

if(empty($email))
{
    echo "Email Required";
    exit();
}

// Generate 6-digit OTP
$otp = rand(100000,999999);
// Remove old OTP
mysqli_query($conn,
"DELETE FROM email_otp
WHERE email='$email'");

mysqli_query($conn,
"INSERT INTO email_otp(email,otp)
VALUES('$email','$otp')");


// Send Email
if(sendOTP($email,$otp))
{
    echo "OTP Sent";
}
else
{
    echo "Failed";
}
?>