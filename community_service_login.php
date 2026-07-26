<?php

session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM community_service_users

WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    $service = mysqli_fetch_assoc($result);

    $_SESSION['community_service_id']
    = $service['id'];

    header("Location: community_service_dashboard.php");
    exit();
}
else
{
    echo "<h2>Invalid Email or Password ❌</h2>";
}

?>