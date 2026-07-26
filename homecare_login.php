<?php

session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM homecare_request_users
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn,$sql);

if(!$result)
{
    die("SQL Error: ".mysqli_error($conn));
}

if(mysqli_num_rows($result)>0)
{
    $row = mysqli_fetch_assoc($result);

    $_SESSION['homecare_id'] = $row['id'];

    header("Location: homecare_dashboard.php");
    exit();
}
else
{
    echo "Invalid Login";
}
?>