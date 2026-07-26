
<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id']))
{
    die("Please Login First");
}

$user_id = $_SESSION['user_id'];

$technician_id = $_GET['technician_id'];

/* Check if request already exists */

$check = mysqli_query($conn,

"SELECT * FROM technician_requests

WHERE user_id='$user_id'

AND technician_id='$technician_id'");

if(mysqli_num_rows($check) == 0)
{
    mysqli_query($conn,

    "INSERT INTO technician_requests
    (
    user_id,
    technician_id,
    status
    )

    VALUES
    (
    '$user_id',
    '$technician_id',
    'pending'
    )");
}

/* Redirect back to dashboard */

header("Location:user_dashboard.php");

exit();

?>
