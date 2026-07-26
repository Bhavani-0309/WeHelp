<?php

include 'db.php';

$school_name = $_POST['school_name'];
$address = $_POST['address'];
$email = $_POST['email'];

$contact = $_POST['contact'];
$skills = $_POST['skills'];
$subject = $_POST['subject'];
$category = $_POST['category'];
$mode = $_POST['mode'];
$duration = $_POST['duration'];
$start_time = $_POST['start_time'];

$start_period = $_POST['start_period'];

$end_time = $_POST['end_time'];

$end_period = $_POST['end_period'];

$timing =
$start_time . " " . $start_period .
" to " .
$end_time . " " . $end_period;
$password = $_POST['password'];


/*
INSERT
*/

$sql = "INSERT INTO schools

(school_name, address, email,
contact, skills,subject, category,
mode, duration,timing, start_time, end_time, password)

VALUES

('$school_name', '$address',
'$email', '$contact','$skills',
'$subject', '$category',
'$mode', '$duration', '$timing', '$start_time', '$end_time',
'$password' )";

if(!mysqli_query($conn, $sql))
{
    die("Database Error: " . mysqli_error($conn));
}

?>


<!DOCTYPE html>
<html>

<head>

<title>Registration Success</title>

<link rel="stylesheet" href="style_trainer.css">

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

h3{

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
✅ Registration Successful
</h1>

<h3>
School Details
</h3>

<p>
<b>School Name:</b>
<?php echo $school_name; ?>
</p>

<p>
<b>Skill Wanted:</b>
<?php echo $skills; ?>
</p>
<p>
<b>Subject:</b>
<?php echo $subject; ?>
</p>

<p>
<b>Category:</b>
<?php echo $category; ?>
</p>

<p>
<b>Address:</b>
<?php echo $address; ?>
</p>

<p>
<b>Mode:</b>
<?php echo $mode; ?>
</p>

<p>
<b>Duration:</b>
<?php echo $duration; ?> Days
</p>

<p>
<b>Available Timing:</b>
<?php echo $timing; ?> 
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

<a href="school_login.html">

<button>
Login Now
</button>

</a>

</div>

</body>
</html>
