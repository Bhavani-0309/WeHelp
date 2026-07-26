<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include 'db.php';

if(!isset($_SESSION['otp_verified']))
{
    die("Please verify your email first.");
}

if($_SERVER['REQUEST_METHOD']=="POST")
{

$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$location = $_POST['location'];
$email = $_POST['email'];

$password = $_POST['password'];
$contact = $_POST['contact'];
$service_type = $_POST['service_type'];
$duration = $_POST['duration'];
$timing = $_POST['timing'];

$min_salary = $_POST['min_salary'];
$max_salary = $_POST['max_salary'];

$qualification = $_POST['qualification'];
$experience = $_POST['experience'];

$certificate_name = "";

if(isset($_FILES['certificate']))
{

    $extension = strtolower(
        pathinfo(
            $_FILES['certificate']['name'],
            PATHINFO_EXTENSION
        )
    );

    $allowed = ['pdf','jpg','jpeg','png'];

    if(!in_array($extension,$allowed))
    {
        die("Only PDF, JPG, JPEG and PNG files are allowed.");
    }

    $certificate_name =
    time()."_".$_FILES['certificate']['name'];

    if(!move_uploaded_file(
        $_FILES['certificate']['tmp_name'],
        "uploads/".$certificate_name
    ))
    {
        die("Aadhar Upload Failed");
    }

}

$sql = "INSERT INTO homecare_service
(
name,
age,
gender,
location,
email,
password,
contact,
service_type,
duration,
timing,
min_salary,
max_salary,
qualification,
certificate,
experience
)

VALUES
(
'$name',
'$age',
'$gender',
'$location',
'$email',
'$password',
'$contact',
'$service_type',
'$duration',
'$timing',
'$min_salary',
'$max_salary',
'$qualification',
'$certificate_name',
'$experience'
)";

if(mysqli_query($conn,$sql))
{
?>

<!DOCTYPE html>

<html>

<head>

<title>Registration Success</title>

<link rel="stylesheet" href="style_form.css">

<style>
body{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;

    background-image:
    linear-gradient(
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)
    ),
    url("volunteer.jpeg");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    font-family:Arial,sans-serif;
}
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

a{
text-decoration:none;
color:#00ff99;
font-weight:bold;
}

</style>

</head>

<body>

<div class="card">

<h1>✅ Registration Successful</h1>

<h2>Home Care Service Details</h2>

<p><b>Name:</b> <?php echo $name; ?></p>

<p><b>Age:</b> <?php echo $age; ?></p>

<p><b>Gender:</b> <?php echo $gender; ?></p>

<p><b>Service:</b> <?php echo $service_type; ?></p>

<p><b>Duration:</b> <?php echo $duration; ?> Days</p>

<p><b>Timing:</b> <?php echo $timing; ?></p>

<p>
<b>Budget Range:</b>

₹<?php echo $min_salary; ?>

*

₹<?php echo $max_salary; ?>

Per Day

</p>

<p><b>Qualification:</b> <?php echo $qualification; ?></p>

<p><b>Experience:</b> <?php echo $experience; ?></p>

<p><b>Location:</b> <?php echo $location; ?></p>

<p><b>Email:</b> <?php echo $email; ?></p>

<p>
<b>Aadhar:</b>

<a href="uploads/<?php echo $certificate_name; ?>" target="_blank">
View Uploaded Aadhar Proof
</a>
</p>

<br>

<a href="homecare_service_login.html">
<button>Login Now</button>
</a>

</div>

</body>
</html>
<?php
}
else
{
echo "Database Error : ".mysqli_error($conn);
}


}
?>