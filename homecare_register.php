<?php

include 'db.php';

$name = $_POST['name'];
$location = $_POST['location'];
$email = $_POST['email'];
$password = $_POST['password'];
$contact = $_POST['contact'];

$sql = "INSERT INTO homecare_request_users
(
name,
location,
email,
password,
contact
)

VALUES
(
'$name',
'$location',
'$email',
'$password',
'$contact'
)";

if(!mysqli_query($conn,$sql))
{
    die("Database Error : ".mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Registration Completed</title>

<link rel="stylesheet" href="style_form.css">

<style>

.card{

    width:650px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:35px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

p{

    color:white;

    font-size:18px;

    margin:12px 0;
}

h3{

    color:white;

    margin-bottom:20px;
}

a{
    text-decoration:none;
}

</style>

</head>

<body>

<div class="card">

<h1>
✅ Registration Completed
</h1>

<h3>
Home Care Request User Details
</h3>

<p>
<b>Name:</b>
<?php echo $name; ?>
</p>

<p>
<b>Location:</b>
<?php echo $location; ?>
</p>

<p>
<b>Email:</b>
<?php echo $email; ?>
</p>

<p>
<b>Contact:</b>
<?php echo $contact; ?>
</p>

<br>

<a href="homecare_login.html">

<button>
Login Now
</button>

</a>

</div>

</body>

</html>