<?php

session_start();
include 'db.php';

if(!isset($_SESSION['technician_id']))
{
    die("Please Login First");
}

$request_id = $_GET['request_id'];

$request = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM technician_requests
WHERE id='$request_id'")
);

$technician_id = $request['technician_id'];

mysqli_query($conn,
"UPDATE technician_requests
SET status='completed'
WHERE id='$request_id'");

mysqli_query($conn,
"UPDATE technicians
SET availability_status='available'
WHERE id='$technician_id'");

mysqli_query($conn,
"UPDATE technician_requests
SET status='pending'
WHERE technician_id='$technician_id'
AND status='not_available'");
header("Location: technician_dashboard.php");
exit();

?>