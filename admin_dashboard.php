<?php

include 'db.php';

/*
GET ALL FOOD DONATIONS
*/

$sql = "SELECT * FROM food_donations";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
    color:green;
    margin-bottom:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ccc;
    padding:12px;
    text-align:center;
}

th{
    background:green;
    color:white;
}

img{
    width:100px;
    height:80px;
    object-fit:cover;
}

.accepted{
    color:green;
    font-weight:bold;
}

.rejected{
    color:red;
    font-weight:bold;
}

.pending{
    color:orange;
    font-weight:bold;
}

</style>

</head>

<body>

<h1>Admin Dashboard</h1>

<table>

<tr>

<th>ID</th>
<th>Donor Name</th>
<th>Food Name</th>
<th>Quantity</th>
<th>Condition</th>
<th>Location</th>
<th>Image</th>
<th>Status</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['donor_name']; ?></td>

<td><?php echo $row['food_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['food_condition']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<img src="uploads/<?php echo $row['food_image']; ?>">

</td>

<td>

<?php

$status = $row['status'];

if($status == "Accepted")
{
    echo "<span class='accepted'>
    $status
    </span>";
}
elseif($status == "Rejected - Send To Biogas")
{
    echo "<span class='rejected'>
    $status
    </span>";
}
else
{
    echo "<span class='pending'>
    $status
    </span>";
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