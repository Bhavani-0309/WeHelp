<?php

session_start();

include 'db.php';

$email = $_POST['email'];

$password = $_POST['password'];

$sql = "SELECT * FROM trainers

WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    $trainer = mysqli_fetch_assoc($result);

    $_SESSION['trainer_id'] = $trainer['id'];

    

    header("Location: trainer_dashboard.php");

    exit();

}
else
{
    echo "Invalid Login";
}

?>