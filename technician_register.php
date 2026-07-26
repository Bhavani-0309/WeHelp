
<?php

include 'db.php';

$name = $_POST['name'];

$location = $_POST['location'];

$service_type = $_POST['service_type'];

$email = $_POST['email'];

$password = $_POST['password'];

$phone = $_POST['phone'];

$experience = $_POST['experience'];

$rate_per_hour = $_POST['rate_per_hour'];

$available_date = $_POST['available_date'];

$available_from =
$_POST['from_hour'].":".
$_POST['from_minute']." ".
$_POST['from_ampm'];

$available_to =
$_POST['to_hour'].":".
$_POST['to_minute']." ".
$_POST['to_ampm'];

$min_budget = $_POST['min_budget'];

$max_budget = $_POST['max_budget'];
// Phone validation
if(!preg_match('/^[6-9][0-9]{9}$/', $phone))
{
    die("Phone number must contain exactly 10 digits");
}

// Gmail validation
if(!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email))
{
    die("Enter a valid Gmail address");
}

// Duplicate email
$check_email = mysqli_query($conn,
"SELECT id FROM technicians WHERE email='$email'");

if(mysqli_num_rows($check_email) > 0)
{
    die("Email already registered");
}

// Duplicate phone
$check_phone = mysqli_query($conn,
"SELECT id FROM technicians WHERE phone='$phone'");

if(mysqli_num_rows($check_phone) > 0)
{
    die("Phone number already registered");
}
$sql = "INSERT INTO technicians
(
name,
location,
service_type,
email,
password,
phone,
experience,
min_budget,
max_budget,
available_date,
available_from,
available_to,
availability_status
)

VALUES

(
'$name',
'$location',
'$service_type',
'$email',
'$password',
'$phone',
'$experience',
'$min_budget',
'$max_budget',
'$available_date',
'$available_from',
'$available_to',
'available'
)";


if(mysqli_query($conn,$sql))
{
?>

<!DOCTYPE html>
<html>

<head>

<title>Registration Successful</title>

<style>

body{

    background-image:
    linear-gradient(
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)
    ),
    url("technical_resource.jpeg");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    font-family:Arial,sans-serif;
}

.card{

    width:500px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;
}

h1{

    color:#00ff66;

    margin-bottom:20px;
}

h2{

    color:white;
}

a{

    display:inline-block;

    margin-top:25px;

    background:#b67a00;

    color:white;

    text-decoration:none;

    padding:12px 25px;

    border-radius:30px;
}

a:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="card">

<h1>Registration Successful</h1>

<h2>
Welcome,
<?php echo $name; ?>
</h2>

<a href="technician_login.html">

Login Now

</a>

</div>

</body>

</html>

<?php
}
else
{
    echo mysqli_error($conn);
}

?>

