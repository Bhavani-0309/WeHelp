<?php
session_start();
include 'db.php';
$user_id = $_SESSION['homecare_id']; 
?>

<!DOCTYPE html>
<html>

<head>

<title>Home Care Request Dashboard</title>

<link rel="stylesheet" href="style_form.css">

<style>

.container{

width:850px;

background:rgba(255,255,255,0.12);

backdrop-filter:blur(6px);

padding:35px;

border-radius:20px;

box-shadow:0 0 20px rgba(0,0,0,0.4);
}

label{

color:white;

font-weight:bold;
}

input,
select{

width:100%;

padding:12px;

margin-top:8px;

margin-bottom:18px;
}

</style>

</head>

<body>

<div class="container">

<h1>
🏠 Home Care Request Portal
</h1>

<form action="homecare_match.php" method="POST">

<label>Patient Name</label>

<input type="text"
name="patient_name"
required>

<label>Patient Age</label>

<input type="number"
name="patient_age"
required>
 <label>Patient Gender</label>

<select name="patient_gender" required>

<option value="">
Select Gender
</option>

<option>Male</option>

<option>Female</option>

</select>

<label>Health Condition</label>

<select name="health_condition" required>

<option>Bedridden</option>

<option>Senior Citizen</option>

<option>Post Surgery Care</option>

<option>Disabled Care</option>

<option>Dementia Care</option>

</select>

<label>Required Service</label>

<select name="service_required" required>

<option>Nursing</option>

<option>Care Taker</option>

</select>

<label>Duration (Days)</label>

<input type="number"
name="duration"
required>

<label>Timing</label>

<select name="timing" required>

<option>Morning</option>

<option>Afternoon</option>

<option>Night</option>

<option>Full Day</option>

</select>

<label style="color:white;">
Budget Per Day
</label>

<div style="
display:flex;
gap:15px;
align-items:center;
margin-top:10px;
margin-bottom:20px;
">

<input
type="number"
name="min_budget"
placeholder="Min Budget"
required
style="
width:45%;
">

<span style="
color:white;
font-size:25px;
font-weight:bold;
">
-
</span>

<input
type="number"
name="max_budget"
placeholder="Max Budget"
required
style="
width:45%;
">

</div>

<label>Need Level</label>

<select name="need_level">

<option>Emergency</option>

<option>Non Emergency</option>

</select>

<label>Members Needed</label>

<input type="number"
name="members_needed"
required>

<button type="submit">

🤖 AI Match Services

</button>

</form>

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