<?php

session_start();

include 'db.php';
$email = trim($_POST['email']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM technical_users
WHERE TRIM(email)='$email'
AND TRIM(password)='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0)
{
    $row = mysqli_fetch_assoc($result);

    $_SESSION['user_name'] =
    $row['name'];

    $_SESSION['user_email'] =
    $row['email'];
    $_SESSION['user_id'] =
    $row['id'];
    header("Location: user_dashboard.php");
    exit();
}
else
{
    echo "
    <h2 style='color:red;
    text-align:center;
    margin-top:100px;'>
    Invalid Email or Password
    </h2>
    ";
}
?>