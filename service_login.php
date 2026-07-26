<?php

session_start();

include 'db.php';

$email = $_POST['email'];

$password = $_POST['password'];

$sql = "SELECT * FROM servicesupport

WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    $service = mysqli_fetch_assoc($result);

    $_SESSION['service_id'] = $service['id'];

    header("Location: service_dashboard.php");
}
else
{
    echo "<h2>Invalid Email or Password ❌</h2>";
}

?>