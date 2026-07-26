<?php

session_start();

include 'db.php';

$organization_id =
$_SESSION['organization_id'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Organization Dashboard</title>

<link rel="stylesheet" href="style_form.css">

<style>

body{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;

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
}
.card{

    width:700px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:35px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h2{

    color:white;

    text-align:center;

    margin-bottom:25px;
}

select,
input{

    width:100%;

    padding:12px;

    margin-top:8px;

    margin-bottom:20px;

    border:none;

    border-radius:5px;
}

</style>

</head>

<body>

<div class="card">

<h1>
🏢 Organization Dashboard
</h1>

<h2>
Request Service Support
</h2>

<form action="ai_match_service.php"
method="POST">

<label>
Service Needed:
</label>

<select name="service_needed" required>

<option value="">
Select Service
</option>

<option>
Care Taker
</option>

<option>
Nursing
</option>

</select>

<label>
Need Level:
</label>

<select name="need_level" required>

<option value="">
Select Need Level
</option>

<option>
Emergency
</option>

<option>
Non Emergency
</option>

</select>

<label>
Number of Members Needed:
</label>

<input
type="number"
name="members_needed"
min="1"
required>

    <label>
Duration Needed (Days):
</label>

<input
type="number"
name="duration"
min="1"
placeholder="Enter Duration in Days"
required>
    <label>
Preferred Timing:
</label>

<select name="timing" required>

<option value="">
Select Timing
</option>

<option>
Morning
</option>

<option>
Afternoon
</option>

<option>
Night
</option>

<option>
Full Day
</option>

</select>
<button type="submit">
🤖 AI Match Services
</button>

</form>
<br><br>
<a href="request_history.php">
<button type="button">
📊 View Request History
</button>
</a>
<br><br>
<h2>Request Status</h2>

<table border="1">

<tr>

<th>Service</th>
<th>Location</th>
<th>Status</th>

</tr>

<?php

$sql =
"SELECT * FROM service_requests
WHERE organization_id='$organization_id'";

$result =
mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['service_needed']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php

}

?>

</table>

</div>
<script>

document.querySelectorAll('input[type=number]')
.forEach(function(input)
{
    input.addEventListener('wheel', function(e)
    {
        e.preventDefault();
    });
});

</script>
</body>
</html>