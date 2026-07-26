<?php

include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE food_donations
SET status='Sent To Biogas Center'
WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
    header("Location: ngo_dashboard.php");
}
else
{
    echo mysqli_error($conn);
}

?>