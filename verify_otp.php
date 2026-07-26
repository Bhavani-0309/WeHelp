<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$userOTP = $_POST['otp'];

$sql = "SELECT * FROM email_otp
WHERE email='$email'
AND otp='$userOTP'
AND created_at >= NOW() - INTERVAL 30 SECOND";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
    $_SESSION['otp_verified']=true;

    mysqli_query($conn,
    "DELETE FROM email_otp
    WHERE email='$email'");

    echo "Verified";
}
else
{
    echo "Invalid OTP or OTP Expired";
}
?>