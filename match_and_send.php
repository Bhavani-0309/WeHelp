<?php

include 'db.php';

session_start();

/*
CHECK LOGIN
*/

if(!isset($_SESSION['school_id']))
{
    die("Please Login First");
}

$school_id = $_SESSION['school_id'];

$trainers_needed =
$_POST['trainers_needed'];

$request_group_id =
uniqid("TRN");

/*
GET LOGGED-IN SCHOOL
*/

$school_query = mysqli_query($conn,

"SELECT * FROM schools
WHERE id='$school_id'");

$school = mysqli_fetch_assoc($school_query);

if(!$school)
{
    die("School Not Found");
}

$subject = $school['subject'];
$mode = $school['mode'];
$location = $school['address'];
$skills = $school['skills'];

$duration = $school['duration'];

/*
AI MATCHING
*/

$sql = "SELECT * FROM trainers

WHERE skills='$skills'

AND subject='$subject'

AND mode='$mode'

AND location LIKE '%$location%' 

AND duration >= '$duration'";

$result = mysqli_query($conn, $sql);
if(!$result)
{
    die("SQL Error : " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>

<head>

<title>AI Trainer Analyzer</title>


<link rel="stylesheet" href="style_trainer.css">

<style>

body{

    display:block !important;

    padding:30px;
}

.dashboard-header{

    text-align:center;

    margin-bottom:40px;
}

.dashboard-header h1{

    color:#ffb000;

    font-size:55px;
}

.dashboard-header p{

    color:white;

    font-size:20px;
}

.card{

    width:80%;

    margin:20px auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:25px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h2,
.card h3{

    color:#ffb000;
}

.card p{

    color:white;

    font-size:17px;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:30px;

    cursor:pointer;

    font-size:16px;
}

button:hover{

    background:#ff9900;
}

.accepted{
    color:#00ff66;
    font-weight:bold;
}

.rejected{
    color:#ff4d4d;
    font-weight:bold;
}

.pending{
    color:#ffcc00;
    font-weight:bold;
}

</style>


</head>

<body>

<div class="dashboard-header">

<h1>
🤖 AI Trainer Match Results
</h1>

<p>
View matched trainers and request status
</p>

</div>

<div class="card">

<h3>
Skill:
<?php echo $skills; ?>
</h3>

<h3>
Subject:
<?php echo $subject; ?>
</h3>

<h3>
Mode:
<?php echo $mode; ?>
</h3>

<h3>
Location:
<?php echo $location; ?>
</h3>

<h3>
Duration:
<?php echo $duration; ?> Days
</h3>

<h3>
Trainers Needed:
<?php echo $trainers_needed; ?>
</h3>

</div>

<?php


$count = 0;

while($trainer = mysqli_fetch_assoc($result))
{
    $trainer_id = $trainer['id'];
    $trainer_phone = preg_replace('/[^0-9]/', '', $trainer['contact']);

if(strlen($trainer_phone) == 10)
{
    $trainer_phone = "91".$trainer_phone;
}

$school_name = $school['school_name']; // mee table lo column name verify cheyyi

if(strtolower($trainer['skills']) == "sports")
{
    $message = urlencode(
    "Sports Trainer Requirement

School: ".$school_name."

Location: ".$location."

Mode: ".$mode."

Duration: ".$duration." Days

Trainers Needed: ".$trainers_needed."

Please login to We Help and accept the request."
    );
}
else
{
    $message = urlencode(
    "Teaching Trainer Requirement

School: ".$school_name."

Subject: ".$subject."

Skills: ".$skills."

Location: ".$location."

Mode: ".$mode."

Duration: ".$duration." Days

Trainers Needed: ".$trainers_needed."

Please login to We Help and accept the request."
    );
}

$whatsappUrl =
"https://wa.me/".$trainer_phone."?text=".$message;

    /*
    CHECK DUPLICATE REQUEST
    */

    $check = mysqli_query($conn,

    "SELECT * FROM requests

    WHERE trainer_id='$trainer_id'
    AND school_id='$school_id'");

    if(mysqli_num_rows($check) == 0)
    {
        mysqli_query($conn,

        "INSERT INTO requests(
            trainer_id,
            school_id,
            status,
            trainers_needed,
            request_group_id
        )

        VALUES

        (
        '$trainer_id',
        '$school_id',
        'pending',
        '$trainers_needed',
        '$request_group_id'
        )");
    }

    $count++;

?>

<div class="card">

<h2><?php echo $trainer['name']; ?></h2>

<p><b>Subject:</b>
<?php echo $trainer['subject']; ?></p>

<p><b>Skills:</b>
<?php echo $trainer['skills']; ?></p>

<p><b>Qualification:</b>
<?php echo $trainer['qualification']; ?></p>

<p><b>Experience:</b>
<?php echo $trainer['experience']; ?></p>

<p><b>Location:</b>
<?php echo $trainer['location']; ?></p>

<p><b>Mode:</b>
<?php echo $trainer['mode']; ?></p>

<p><b>Timing:</b>
<?php echo $trainer['timing']; ?></p>

<p style="color:green;">
✅ Request Sent Automatically
</p>
<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button style="
background:#25D366;
color:white;
margin-top:10px;
border:none;
padding:10px 20px;
border-radius:25px;
cursor:pointer;">

📱 Send WhatsApp Request

</button>

</a>    

</div>

<?php
}

if($count == 0)
{
    echo "

<div class='card'>

<h2>
No Matching Trainers Found ❌
</h2>

</div>

";
}
else
{
    echo "

<div class='card'>

<h2>
$count Trainers Matched Successfully ✅
</h2>

</div>

";
}

?>

<a href="school_dashboard.php">
<button>Go Back Dashboard</button>
</a>
<div class="dashboard-header">

<h1>
📊 Request Status
</h1>

</div>
<?php

/*
GET REQUESTS WITH TRAINER DETAILS
*/

$status_query = mysqli_query($conn,

"SELECT requests.status,

trainers.name,
trainers.subject,
trainers.location,
trainers.mode,
trainers.contact

FROM requests

JOIN trainers
ON requests.trainer_id = trainers.id

WHERE requests.school_id='$school_id'");

if(mysqli_num_rows($status_query) == 0)
{
    echo "<h3>No Requests Sent Yet</h3>";
}

while($status = mysqli_fetch_assoc($status_query))
{

?>
<div class="card">

<h3>
 <?php echo $status['name']; ?>
</h3>

<p>
<b>Subject:</b>
<?php echo $status['subject']; ?>
</p>

<p>
<b>Location:</b>
<?php echo $status['location']; ?>
</p>

<p>
<b>Mode:</b>
<?php echo $status['mode']; ?>
</p>

<p>
<b>Contact:</b>
<?php echo $status['contact']; ?>
</p>

<p>

<b>Status:</b>

<?php

if($status['status'] == 'accepted')
{
    echo "<span class='accepted'>
    Accepted ✅
    </span>";
}
elseif($status['status'] == 'rejected')
{
    echo "<span class='rejected'>
    Rejected ❌
    </span>";
}
else
{
    echo "<span class='pending'>
    Pending ⏳
    </span>";
}

?>

</p>

</div>

<?php
}
?>

</body>
</html>