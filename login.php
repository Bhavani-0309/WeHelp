<?php

session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

/*
TRAINER LOGIN
*/

if($role == "trainer")
{
    $sql = "SELECT * FROM trainers

    WHERE email='$email'
    AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $trainer = mysqli_fetch_assoc($result);

        $_SESSION['trainer_id'] = $trainer['id'];

        header("Location: trainer_dashboard.php");
    }
    else
    {
        echo "Invalid Trainer Login";
    }
}

/*
SCHOOL LOGIN
*/

else
{
    $sql = "SELECT * FROM schools

    WHERE email='$email'
    AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $school = mysqli_fetch_assoc($result);

        $_SESSION['school_id'] = $school['id'];

        header("Location: school_dashboard.php");
    }
    else
    {
        echo "Invalid School Login";
    }
}

?>