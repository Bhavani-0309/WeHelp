<?php

include 'db.php';


session_start();



$ngo_name = $_SESSION['ngo_name'];

$getNgo = mysqli_query($conn,
"SELECT * FROM ngos WHERE ngo_name='$ngo_name'");

$ngo = mysqli_fetch_assoc($getNgo);

$ngo_address = $ngo['address'];



$food_sql = "SELECT * FROM food_donations
WHERE donation_type='Food'
AND location='$ngo_address'
AND status!='Biogas Collection Accepted'
AND status!='Biogas Review'";

$food_result = mysqli_query($conn, $food_sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>NGO Dashboard</title>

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

img{

    width:120px;

    height:90px;

    object-fit:cover;

    border-radius:10px;

    border:2px solid white;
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

.accepted{

    color:#00ff66;

    font-weight:bold;
}

.rejected{

    color:#ff4d4d;

    font-weight:bold;
}

</style>

</head>

<body>
    <h1>NGO Dashboard</h1>
<table>


<tr>


<th>Donor Name</th>
<th>Donation Type</th>
<th>Item Details</th>
<th>Quantity</th>
<th>Condition / Size</th>
<th>Location</th>

<th>Status</th>
<th>Accepted Ngo</th>
<th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($food_result))
{

?>

<tr>



<td><?php echo $row['donor_name']; ?></td>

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

<td>

<?php

if($row['donation_type']=="Food")
{
    echo $row['food_condition'];
}
else
{
    echo $row['size_category'];
}

?>

</td>

<td><?php echo $row['location']; ?></td>



<td>

<?php


if($row['status']=="Biogas Review")
{
    echo "<span style='color:orange;font-weight:bold;'>
    Biogas Review
    </span>";
}
elseif($row['status']=="Re-upload Required")
{
    echo "<span style='color:red;font-weight:bold;'>
    Re-upload Required
    </span>";
}
elseif($row['status']=="Pending NGO Review")
{
    echo "<span style='color:#4da6ff;font-weight:bold;'>
    Pending NGO Review
    </span>";
}
else
{
    echo $row['status'];
}

?>

</td>


<td>

<?php

if($row['accepted_ngo'] != "")
{
    echo $row['accepted_ngo'];
}
else
{
    echo "-";
}

?>

</td>

<td>

<?php

if($row['status'] == 'Accepted')
{

?>

<span style="color:green;font-weight:bold;">
Already Accepted
</span>

<?php

}
elseif($row['status'] == 'Sent To Biogas Center')
{

?>

<span style="color:red;font-weight:bold;">
Sent To Biogas
</span>

<?php

}
elseif($row['status']=="Re-upload Required")
{
?>

<span style="color:red;font-weight:bold;">
Waiting For New Image
</span>

<?php
}

 else
{
?>

<a href="accept_food.php?id=<?php echo $row['id']; ?>">

<button>
Accept Donation
</button>

</a>

<?php

if($row['donation_type'] == "Food")
{

?>

<br><br>

<a href="reject_food.php?id=<?php echo $row['id']; ?>">

<button style="background:red;">
Reject Donation
</button>

</a>

<?php

}

?>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</table>
<?php

$clothes_sql = "SELECT * FROM food_donations
WHERE donation_type='Clothes'
AND location='$ngo_address'";

$clothes_result = mysqli_query($conn,$clothes_sql);

?>

<br><br>

<h1>Clothes Donations</h1>

<table>

<tr>
<th>Donor Name</th>
<th>Clothes Type</th>
<th>Quantity</th>
<th>Size</th>
<th>Location</th>
<th>Image</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($clothes_result))
{
?>

<tr>

<td><?php echo $row['donor_name']; ?></td>

<td><?php echo $row['clothes_type']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['size_category']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>
<img src="uploads/<?php echo $row['food_image']; ?>">
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>
<a href="accept_food.php?id=<?php echo $row['id']; ?>">
<button>Accept Donation</button>
</a>
</td>

</tr>

<?php
}
?>

</table>
</body>

</html>