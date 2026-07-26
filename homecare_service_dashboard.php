<?php

session_start();

include 'db.php';

if(!isset($_SESSION['homecare_service_id']))
{
    die("Please Login First");
}

$provider_id = $_SESSION['homecare_service_id'];

$sql = "SELECT *

FROM homecare_requests

WHERE provider_id='$provider_id'

ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Home Care Service Dashboard</title>

<link rel="stylesheet" href="style_form.css">

<style>
body{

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

padding:30px;

margin:0;
}
.card{

width:800px;

background:rgba(255,255,255,0.12);

backdrop-filter:blur(6px);

padding:25px;

margin:20px auto;

border-radius:20px;

box-shadow:0 0 20px rgba(0,0,0,0.4);

}

h2{

color:#ffb000;

}

p{

color:white;

font-size:17px;

}

.btn{

padding:12px 25px;

border:none;

border-radius:30px;

cursor:pointer;

color:white;

font-size:16px;

margin:10px;

}

.accept{

background:green;

}

.reject{

background:red;

}

.dashboard-container{

width:100%;

display:block;

}
</style>

</head>

<body>
<div class="dashboard-container">
<h1 style="
text-align:center;
color:#ffb000;
margin-bottom:40px;
">
🏥 Home Care Service Dashboard
</h1>

<?php

if(mysqli_num_rows($result)==0)
{
?>

<div class="card">

<h2>No Requests Available</h2>

</div>

<?php
}

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="card">

<h2>

👤 <?php echo $row['patient_name']; ?>

</h2>

<p>

<b>Patient Age:</b>

<?php echo $row['patient_age']; ?>

</p>

<p>

<b>Patient Gender:</b>

<?php echo $row['patient_gender']; ?>

</p>

<p>

<b>Health Condition:</b>

<?php echo $row['health_condition']; ?>

</p>

<p>

<b>Required Service:</b>

<?php echo $row['service_required']; ?>

</p>

<p>

<b>Duration:</b>

<?php echo $row['duration']; ?> Days

</p>

<p>

<b>Timing:</b>

<?php echo $row['timing']; ?>

</p>

<p>

<b>Budget Range:</b>

₹<?php echo $row['min_budget']; ?>

-

₹<?php echo $row['max_budget']; ?>

Per Day

</p>

<p>

<b>Need Level:</b>

<?php echo $row['need_level']; ?>

</p>

<p>

<b>Members Needed:</b>

<?php echo $row['members_needed']; ?>

</p>

<p>

<b>Status:</b>

<?php echo ucfirst($row['status']); ?>

</p>

<?php



if($row['status']=="pending")
{
?>

<a href="homecare_service_status.php?id=<?php echo $row['id']; ?>&status=accepted">

<button class="btn accept">
✅ Accept
</button>

</a>

<a href="homecare_service_status.php?id=<?php echo $row['id']; ?>&status=rejected">

<button class="btn reject">
❌ Reject
</button>

</a>

<?php
}
elseif($row['status']=="accepted")
{
?>
<p style="color:#00ff66;font-size:20px;font-weight:bold;">
Accepted ✅
</p>
<?php
}
elseif($row['status']=="Position Filled")
{
?>
<p style="color:#00bfff;font-size:20px;font-weight:bold;">
Position Filled 🔒
</p>

<p style="color:white;">
This requirement has already been fulfilled.
</p>
<?php
}
elseif($row['status']=="rejected")
{
?>
<p style="color:red;font-size:20px;font-weight:bold;">
Rejected ❌
</p>




<?php
}
?>

</div>

<?php
}
?>
</div>
</body>
</html>