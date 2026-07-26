<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$foundation_name = $_POST['foundation_name'];

$location = $_POST['location'];

$email = $_POST['email'];

$password = $_POST['password'];

$contact1 = $_POST['contact1'];

$contact2 = $_POST['contact2'];

$established_year = $_POST['established_year'];

/*
INSERT QUERY
*/

$sql = "INSERT INTO organizations

(foundation_name, location,
email, password,
contact1, contact2,
established_year)

VALUES

('$foundation_name',
'$location',
'$email',
'$password',
'$contact1',
'$contact2',
'$established_year')";

/*
CHECK INSERT
*/

if(mysqli_query($conn, $sql))
{
?>

<!DOCTYPE html>
<html>

<head>

<title>Registration Success</title>

<link rel="stylesheet" href="style_form.css">

<style>

.card{

    width:600px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:35px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h2{
    color:white;
    margin-bottom:20px;
}

p{
    color:white;
    font-size:18px;
    margin:12px 0;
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

<h2>
Organization Details
</h2>

<p>
<b>Foundation:</b>
<?php echo $foundation_name; ?>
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
<b>Established Year:</b>
<?php echo $established_year; ?>
</p>

<p>
<b>Contact 1:</b>
<?php echo $contact1; ?>
</p>

<p>
<b>Contact 2:</b>
<?php echo $contact2; ?>
</p>

<br>

<a href="organization_login.html">

<button>
Login Now
</button>

</a>

</div>

</body>
</html>

<?php
}
else
{
    echo "Database Error: " . mysqli_error($conn);
}
?>