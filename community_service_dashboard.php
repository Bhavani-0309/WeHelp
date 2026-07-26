<?php

session_start();

include 'db.php';

$service_id =
$_SESSION['community_service_id'];

$sql = "SELECT service_requests.*,

organizations.foundation_name,
organizations.location,
organizations.contact1,
organizations.contact2

FROM service_requests

JOIN organizations

ON service_requests.organization_id
= organizations.id

WHERE service_requests.provider_id
='$service_id'

AND service_requests.status='pending'";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Community Service Dashboard</title>

<link rel="stylesheet" href="style_form.css">

<style>
 body{

display:block !important;

background-image:
linear-gradient(
rgba(0,0,0,0.55),
rgba(0,0,0,0.55)
),
url("volunteer.jpeg");

background-size:cover;
background-position:center;
background-attachment:fixed;

padding:30px;

margin:0;
}
.card{

width:750px;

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

</style>

</head>

<body>

<h1 style="
text-align:center;
color:#ffb000;
">

🤝 Community Service Dashboard

</h1>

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

🏢 <?php echo $row['foundation_name']; ?>

</h2>

<p>

<b>Location:</b>

<?php echo $row['location']; ?>

</p>

<p>

<b>Contact 1:</b>

<?php echo $row['contact1']; ?>

</p>

<p>

<b>Contact 2:</b>

<?php echo $row['contact2']; ?>

</p>



<b>Duration Needed:</b>

<?php echo $row['duration']; ?>

Days

</p>

<p>

<b>Timing Needed:</b>

<?php echo $row['timings']; ?>

</p>

<a href="service_status.php?id=<?php echo $row['id']; ?>&status=accepted">

<button class="btn accept">

✅ Accept

</button>

</a>

<a href="service_status.php?id=<?php echo $row['id']; ?>&status=rejected">

<button class="btn reject">

❌ Reject

</button>

</a>

</div>

<?php
}
?>

</body>
</html>