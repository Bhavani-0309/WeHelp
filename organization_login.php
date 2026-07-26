<?php

session_start();

include 'db.php';

$email = $_POST['email'];

$password = $_POST['password'];

$sql = "SELECT * FROM organizations

WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    $organization = mysqli_fetch_assoc($result);

    $_SESSION['organization_id']
    = $organization['id'];

    header("Location: organization_dashboard.php");
}
else
{
    echo "<h2>Invalid Email or Password ❌</h2>";
}

?>