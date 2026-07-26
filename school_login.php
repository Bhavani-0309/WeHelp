<?php

session_start();

include 'db.php';

$email = $_POST['email'];

$password = $_POST['password'];

/*
CHECK SCHOOL LOGIN
*/

$sql = "SELECT * FROM schools

WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    $school = mysqli_fetch_assoc($result);

    /*
    STORE SCHOOL SESSION
    */

    $_SESSION['school_id'] = $school['id'];

    /*
    GO TO DASHBOARD
    */

    header("Location: school_dashboard.php");
}
else
{
    echo "<h2>Invalid Login ❌</h2>";
}

?>