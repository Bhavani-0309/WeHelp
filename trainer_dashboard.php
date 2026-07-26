
<?php

session_start();

include 'db.php';

if(!isset($_SESSION['trainer_id']))
{
    die("Please Login First");
}

$trainer_id = $_SESSION['trainer_id'];

$sql = "SELECT requests.*, 

schools.school_name,
schools.address,
schools.contact,
schools.email,
schools.subject,
schools.mode,
schools.duration

FROM requests

JOIN schools
ON requests.school_id = schools.id

WHERE requests.trainer_id='$trainer_id'
AND requests.status='pending'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Trainer Dashboard</title>

<link rel="stylesheet" href="style_trainer.css">

<style>
body{

    display:block !important;

    padding:30px;

    min-height:100vh;
}

.container{

    display:block !important;
}
.card{

    width:80%;

    max-width:1000px;

    margin:30px auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:25px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);

    display:block;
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
margin-bottom:50px;
clear:both;
">
<h1 style="
color:#ffb000;
font-size:45px;
margin-bottom:10px;
">

📩 Trainer Requests

</h1>

<p style="
color:white;
font-size:18px;
">

View and manage incoming training requests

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
 <?php echo $row['school_name']; ?>
</h2>

<p>
<b>Subject Needed:</b>
<?php echo $row['subject']; ?>
</p>

<p>
<b>Location:</b>
<?php echo $row['address']; ?>
</p>

<p>
<b>Mode:</b>
<?php echo $row['mode']; ?>
</p>

<p>
<b>Duration:</b>
<?php echo $row['duration']; ?> Months
</p>

<p>
<b>Contact:</b>
<?php echo $row['contact']; ?>
</p>

<p>
<b>Email:</b>
<?php echo $row['email']; ?>
</p>

<a href="update_status.php?id=<?php echo $row['id']; ?>&status=accepted">

<button class="btn accept">
✅ Accept
</button>

</a>

<a href="update_status.php?id=<?php echo $row['id']; ?>&status=rejected">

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
