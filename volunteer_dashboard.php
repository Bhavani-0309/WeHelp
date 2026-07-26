<?php

session_start();

include 'db.php';

$volunteer = $_SESSION['volunteer_name'];

$getVolunteer = mysqli_query($conn,
"SELECT * FROM volunteers
WHERE name='$volunteer'");

$volunteerData =
mysqli_fetch_assoc($getVolunteer);
$volunteer_from =
strtotime($volunteerData['available_from']);

$volunteer_to =
strtotime($volunteerData['available_to']);

$sql = "SELECT * FROM food_donations
WHERE delivery_status='Waiting For Volunteer'
OR delivery_status='Assigned To Volunteer'
OR delivery_status='Delivered Successfully'";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Dashboard</title>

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
    url("food.jpeg");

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

    font-size:45px;

    margin-bottom:30px;
}

table{

    width:95%;

    margin:auto;

    border-collapse:collapse;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

th{

    background:#b67a00;

    color:white;

    padding:15px;

    font-size:18px;
}

td{

    padding:12px;

    text-align:center;

    color:white;

    border-bottom:1px solid rgba(255,255,255,0.15);
}

tr:hover{

    background:rgba(255,255,255,0.08);
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:10px 18px;

    border-radius:30px;

    cursor:pointer;

    font-weight:bold;
}

button:hover{

    background:#ff9900;
}

.complete{

    background:#0066cc;
}

.complete:hover{

    background:#0080ff;
}

.pending{

    color:#ffb000;

    font-weight:bold;
}

.assigned{

    color:#4da6ff;

    font-weight:bold;
}

.delivered{

    color:#00ff66;

    font-weight:bold;
}

</style>

</head>

<body>

<h1>Volunteer Delivery Dashboard</h1>

<table>

<tr>


<th>Donation Type</th>
<th>Item Details</th>
<th>Quantity</th>
<th>Location</th>
<th>Available From</th>
<th>Available To</th>
<th>Accepted NGO</th>
<th>Assigned Volunteer</th>
<th>Delivery Status</th>
<th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>



<td>
<?php echo $row['donation_type']; ?>
</td>

<td>

<?php

if($row['donation_type']=="Food")
{
    echo $row['food_name'];
}
else
{
    echo $row['clothes_type'];
}

?>

</td>

<td>
<?php echo $row['quantity']; ?>
</td>

<td><?php echo $row['location']; ?></td>
<td><?php echo $row['available_from']; ?></td>

<td><?php echo $row['available_to']; ?></td>
<td><?php echo $row['accepted_ngo']; ?></td>

<td>

<?php

if($row['assigned_volunteer'] != "")
{
    echo $row['assigned_volunteer'];
}
else
{
    echo "-";
}

?>

</td>

<td>

<?php

if($row['delivery_status'] == 'Waiting For Volunteer')
{
    echo "<span class='pending'>
    Waiting For Volunteer
    </span>";
}
elseif($row['delivery_status'] == 'Assigned To Volunteer')
{
    echo "<span class='assigned'>
    Assigned To Volunteer
    </span>";
}
else
{
    echo "<span class='delivered'>
    Delivered Successfully
    </span>";
}

?>

</td>

<td>

<?php

if($row['delivery_status'] == 'Waiting For Volunteer')
{

?>

<a href="accept_delivery.php?id=<?php echo $row['id']; ?>">

<button>

Accept Delivery

</button>

</a>

<?php

}
elseif($row['delivery_status'] == 'Assigned To Volunteer')
{

?>

<a href="complete_delivery.php?id=<?php echo $row['id']; ?>">

<button class="complete">

Mark Delivered

</button>

</a>

<?php

}
else
{

?>

<span style="color:green;font-weight:bold;">

Completed

</span>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</table>

</body>

</html>