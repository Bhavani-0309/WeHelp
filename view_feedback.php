<?php

include 'db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM feedback ORDER BY id DESC"
);

?>

<h1>All Feedbacks</h1>

<table border="1">

<tr>

<th>Name</th>
<th>Email</th>
<th>Rating</th>
<th>Feedback</th>
<th>Date</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['rating']; ?></td>
<td><?php echo $row['feedback']; ?></td>
<td><?php echo $row['submitted_at']; ?></td>

</tr>

<?php
}
?>

</table>