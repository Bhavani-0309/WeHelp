<?php

include 'db.php';

/*
GET EXPIRED FOOD REQUESTS
*/

$sql = "SELECT * FROM food_donations
WHERE food_condition='Expired'";
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Biogas Dashboard</title>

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

</style>
</head>

<body>

<h1>Biogas Dashboard</h1>

<table>

<tr>


<th>Donor Name</th>
<th>Food Name</th>
<th>Quantity</th>
<th>Location</th>
<th>Image</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>



<td><?php echo $row['donor_name']; ?></td>

<td><?php echo $row['food_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<img src="uploads/<?php echo $row['food_image']; ?>">

</td>

<td>

<?php echo $row['status']; ?>

</td>

<td>

<?php

if($row['status'] == 'Biogas Collection Accepted')
{
?>

<span style="color:lightgreen;font-weight:bold;">
Collection Accepted
</span>

<?php
}
else
{
?>

<a href="accept_biogas.php?id=<?php echo $row['id']; ?>">

<button>

Accept Collection

</button>

</a>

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