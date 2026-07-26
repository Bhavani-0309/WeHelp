<?php

session_start();

include 'db.php';

if(!isset($_SESSION['otp_verified']))
{
    die("Please verify your email first.");
}

$name = $_POST['name'];
$skills = $_POST['skills'];
$subject = $_POST['subject'];
$qualification = $_POST['qualification'];
$location = $_POST['location'];

$mode = $_POST['mode'];
$experience = $_POST['experience'];
$email = $_POST['email'];

$contact = $_POST['contact'];
$password = $_POST['password'];

$duration = $_POST['duration'];

$start_time = $_POST['start_time'];
$start_period = $_POST['start_period'];

$end_time = $_POST['end_time'];
$end_period = $_POST['end_period'];

$timing =
$start_time . " " . $start_period .
" to " .
$end_time . " " . $end_period;
$certificate =
time() . "_" .
$_FILES['certificate']['name'];

$temp =
$_FILES['certificate']['tmp_name'];
$extension = strtolower(
pathinfo(
$_FILES['certificate']['name'],
PATHINFO_EXTENSION
)
);

    

if(!move_uploaded_file(
$temp,
"trainer_certificates/".$certificate
))
{
    die("Certificate Upload Failed");
}

/*$url = "https://trainer-ocr-api.onrender.com/verify";

$data = [
    'name' => $name,
    'qualification' => $qualification
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

$certificate_status = $result['status'];

$verification_score = $result['score']; 

$target =
"trainer_certificates/" . $certificate;
$certificate_status = "Verified";
$verification_score = 95; */ 

/*
INSERT DATA
*/

$sql = "INSERT INTO trainers

(
name,
skills,
subject,
qualification,
location,
timing,
mode,
experience,
email,
contact,
password,
duration,
start_time,
end_time,
certificate
)

VALUES

(
'$name',
'$skills',
'$subject',
'$qualification',
'$location',
'$timing',
'$mode',
'$experience',
'$email',
'$contact',
'$password',
'$duration',
'$start_time',
'$end_time',
'$certificate'
)";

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

    width:600px;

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
✅ Registration Successful
</h1>

<h3>
Trainer Details
</h3>

<p>
<b>Name:</b>
<?php echo $name; ?>
</p>

<p>
<b>Subject:</b>
<?php echo $subject; ?>
</p>

<p>
<b>Skills:</b>
<?php echo $skills; ?>
</p>

<p>
<b>Qualification:</b>
<?php echo $qualification; ?>
</p>

<p>
<b>Location:</b>
<?php echo $location; ?>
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
<b>Timing:</b>
<?php echo $timing; ?>
</p>
<p>
<b>Experience:</b>
<?php echo $experience; ?>
</p>

<p>
<b>Email:</b>
<?php echo $email; ?>
</p>

<p>
<b>Contact:</b>
<?php echo $contact; ?>
</p>

<p>

<b>Certificate:</b>

<a
href="trainer_certificates/<?php echo $certificate; ?>"
target="_blank"
style="
color:#00ff99;
font-weight:bold;
text-decoration:none;
">

View Certificate

</a>

</p>
<p>
<b>Verification Status:</b>
Pending ⏳
</p>
<br>

<a href="trainer_login.html">

<button>
Login Now
</button>

</a>

</div>

</body>
</html>