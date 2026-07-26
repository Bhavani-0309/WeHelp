
<?php

session_start();

include 'db.php';

$id = $_GET['id'];

$technician =
$_SESSION['technician_name'];

$sql = "UPDATE technical_users

SET

assigned_technician =
'$technician',

request_status =
'Accepted'

WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
header("Location: technician_dashboard.php");
exit();
}
else
{
echo mysqli_error($conn);
}

?>

