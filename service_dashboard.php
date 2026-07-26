<?php

session_start();

include 'db.php';

$service_id = $_SESSION['service_id'];

$sql = "SELECT service_requests.*,

organizations.foundation_name,
organizations.location,
organizations.contact1,
organizations.contact2

FROM service_requests

JOIN organizations
ON service_requests.organization_id
= organizations.id

WHERE service_requests.service_id
='$service_id'
AND service_requests.status='pending'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Service Dashboard</title>

<link rel="stylesheet" href="style_form.css">

<style>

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

.accept:hover{

    background:darkgreen;
}

.reject:hover{

    background:darkred;
}

</style>

</head>

<body>
<div style="
width:100%;
text-align:center;
margin-top:20px;
">
<div style="
text-align:center;
margin-bottom:30px;
">

<h1 style="
color:#ffb000;
font-size:45px;
margin-bottom:10px;
">

📩 Service Requests

</h1>

<p style="
color:white;
font-size:18px;
">

View and manage incoming service requests

</p>

</div>
<?php

if(mysqli_num_rows($result) == 0)
{
    echo "

    <div class='card'>

    <h2>
    No Requests Available
    </h2>

    </div>

    ";
}

while($row = mysqli_fetch_assoc($result))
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

<p>
<b>Members Needed:</b>
<?php echo $row['members_needed']; ?>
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
</div>
</body>
</html>