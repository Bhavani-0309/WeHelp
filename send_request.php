<?php
include 'db.php';

$trainer_id = $_GET['trainer_id'];
$school_id = $_GET['school_id'];

$sql = "INSERT INTO requests (trainer_id, school_id, status)
VALUES ('$trainer_id', '$school_id', 'pending')";

mysqli_query($conn, $sql);

header("Location: school_dashboard.php");
exit();
?>