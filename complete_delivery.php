<?php

include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE food_donations
SET delivery_status='Delivered Successfully'
WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
    header("Location: volunteer_dashboard.php");
}
else
{
    echo mysqli_error($conn);
}

?>