
<?php

session_start();

include 'db.php';

$email = trim($_POST['email']);

$password =trim($_POST['password']);

$sql = "SELECT * FROM technicians
WHERE trim(email)='$email'
AND trim(password)='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0)
{
    $row = mysqli_fetch_assoc($result);

    $_SESSION['technician_name']
    = $row['name'];

    $_SESSION['technician_email']
    = $row['email'];

    $_SESSION['service_type']
    = $row['service_type'];
    $_SESSION['technician_id'] =
    $row['id'];
 header("Location: technician_dashboard.php");
exit();

    
}
else
{
?>

<!DOCTYPE html>
<html>

<head>
<title>Login Failed</title>
</head>

<body style="
background:#111;
color:white;
text-align:center;
padding-top:100px;
font-family:Arial;
">

<h2 style="color:red;">
Invalid Email or Password
</h2>

<br>

<a href="technician_login.html"
style="
color:orange;
font-size:20px;
">

Try Again

</a>

</body>

</html>

<?php
}
?>

