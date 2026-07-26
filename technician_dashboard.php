<?php

session_start();

include 'db.php';

if(!isset($_SESSION['technician_id']))
{
    die("Please Login First");
}

$technician_id = $_SESSION['technician_id'];


$sql = "

SELECT

technician_requests.*,

technical_users.name,
technical_users.location,
technical_users.service_type,
technical_users.phone,
technical_users.required_date,
technical_users.required_from,
technical_users.required_to,
technical_users.min_budget,
technical_users.max_budget,
technical_users.need_level,
technical_users.problem_description

FROM technician_requests

JOIN technical_users

ON technician_requests.user_id = technical_users.id

WHERE

technician_requests.technician_id='$technician_id'

AND technician_requests.status='pending'

";

$result = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html>

<head>

<title>Technician Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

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
background-attachment:fixed;

min-height:100vh;

padding:30px;
}

h1{

text-align:center;
color:#ffb000;
margin-bottom:30px;
font-size:40px;
}

.card{

width:80%;
margin:auto;
background:rgba(255,255,255,0.12);
backdrop-filter:blur(6px);
padding:25px;
border-radius:20px;
margin-bottom:20px;
color:white;
}

p{
margin:10px 0;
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

.accept:hover{
background:darkgreen;
}

.reject:hover{
background:darkred;
}

</style>

</head>

<body>

<h1>📩 User Requests</h1>

<?php

if(mysqli_num_rows($result)==0)
{
    echo "

    <div class='card'>

    <h2>No Requests Available</h2>

    </div>

    ";
}

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="card">

<h2>

<?php echo $row['name']; ?>

</h2>

<p>

<b>Service Needed :</b>

<?php echo $row['service_type']; ?>

</p>

<p>

<b>Location :</b>

<?php echo $row['location']; ?>

</p>

<p>

<b>Date :</b>

<?php echo $row['required_date']; ?>

</p>

<p>

<b>Time :</b>

<?php echo $row['required_from']; ?>

-

<?php echo $row['required_to']; ?>

</p>

<p>

<b>Budget :</b>

₹<?php echo $row['min_budget']; ?>

-

₹<?php echo $row['max_budget']; ?>

</p>

<p>

<b>Need Level :</b>

<?php echo $row['need_level']; ?>

</p>

<p>

<b>Problem :</b>

<?php echo $row['problem_description']; ?>

</p>

<p>

<b>Contact :</b>

<?php echo $row['phone']; ?>

</p>

<?php


?>

<a href="update_request.php?id=<?php echo $row['id']; ?>&status=accepted">

<button class="btn accept">

✅ Accept

</button>

</a>

<a href="update_request.php?id=<?php echo $row['id']; ?>&status=rejected">

<button class="btn reject">

❌ Reject

</button>

</a>
</div>
<?php
}
?>
<h1>✅ Accepted Jobs</h1>

<?php

$accepted_sql = mysqli_query($conn,

"SELECT

technician_requests.*,

technical_users.name,
technical_users.location,
technical_users.phone

FROM technician_requests

JOIN technical_users

ON technician_requests.user_id = technical_users.id

WHERE technician_requests.technician_id='$technician_id'

AND technician_requests.status='accepted'");

while($job = mysqli_fetch_assoc($accepted_sql))
{
?>

<div class="card">

<h2><?php echo $job['name']; ?></h2>

<p>Location : <?php echo $job['location']; ?></p>

<p>Phone : <?php echo $job['phone']; ?></p>

<a href="complete_job.php?request_id=<?php echo $job['id']; ?>">

<button class="btn accept">

✔ Complete Job

</button>

</a>

</div>
<?php
}
?>
<h1>✅ Completed Jobs</h1>

<?php

$completed_sql = mysqli_query($conn,

"SELECT
technician_requests.*,
technical_users.name,
technical_users.location,
technical_users.phone

FROM technician_requests

JOIN technical_users

ON technician_requests.user_id = technical_users.id

WHERE technician_requests.technician_id='$technician_id'

AND technician_requests.status='completed'");

while($completed = mysqli_fetch_assoc($completed_sql))
{
?>

<div class="card">

<h2><?php echo $completed['name']; ?></h2>

<p>Location : <?php echo $completed['location']; ?></p>

<p>Phone : <?php echo $completed['phone']; ?></p>

<button
style="background:blue;color:white;border:none;padding:10px 20px;border-radius:20px;">

Completed ✅

</button>

</div>

<?php
}
?>

</body>

</html>

