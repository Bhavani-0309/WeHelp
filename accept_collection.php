<?php

include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE food_donations
SET status='Biogas Collection Accepted'
WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: biogas_dashboard.php");

?>