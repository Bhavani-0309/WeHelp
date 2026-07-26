<?php

session_start();

include 'db.php';

if(!isset($_SESSION['homecare_id']))
{
    die("Please Login First");
}

$request_user_id = $_SESSION['homecare_id'];

$patient_name = $_POST['patient_name'];
$patient_age = $_POST['patient_age'];
$patient_gender = $_POST['patient_gender'];

$health_condition = $_POST['health_condition'];

$service_required = $_POST['service_required'];

$duration = $_POST['duration'];

$timing = $_POST['timing'];

$min_budget = $_POST['min_budget'];

$max_budget = $_POST['max_budget'];

$need_level = $_POST['need_level'];

$members_needed = $_POST['members_needed'];

$user_query = mysqli_query(

$conn,

"SELECT * FROM homecare_request_users

WHERE id='$request_user_id'"

);

$user = mysqli_fetch_assoc($user_query);

$location = $user['location'];

$sql = "SELECT *

FROM homecare_service

WHERE service_type='$service_required'

AND location LIKE '%$location%'

AND duration >= '$duration'

AND timing='$timing'

AND max_salary >= '$min_budget'

AND min_salary <= '$max_budget'

ORDER BY experience DESC";

$result = mysqli_query($conn,$sql);

if(!$result)
{
    die("SQL Error : ".mysqli_error($conn));
}

$matched = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>AI Home Care Match</title>

<link rel="stylesheet" href="style_form.css">

<style>
body{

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
.result-container{

width:850px;

margin:auto;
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
<div class="result-container">
<h1 style="text-align:center;color:#ffb000;">

🤖 AI Home Care Match Results

</h1>

<?php

if($matched==0)
{
?>

<div class="card">

<h2>No Matching Providers Found</h2>

<p>

No Home Care Service providers matched your requirements.

</p>

</div>

<?php

exit();

}

while($provider = mysqli_fetch_assoc($result))
{

$provider_id = $provider['id'];
$provider_phone = preg_replace('/[^0-9]/', '', $provider['contact']);

if(strlen($provider_phone) == 10)
{
    $provider_phone = "91".$provider_phone;
}
if($service_required == "Care Taker")
{
    $message = urlencode(
    "Care Taker Request

Patient Name: ".$patient_name."

Age: ".$patient_age."

Location: ".$location."

Service Required: Care Taker

Duration: ".$duration." Days

Timing: ".$timing."

Please login to We Help and accept the request."
    );
}
else
{
    $message = urlencode(
    "Home Nursing Request

Patient Name: ".$patient_name."

Age: ".$patient_age."

Health Condition: ".$health_condition."

Location: ".$location."

Duration: ".$duration." Days

Timing: ".$timing."

Please login to We Help and accept the request."
    );
}
$whatsappUrl =
"https://wa.me/".$provider_phone."?text=".$message;

$check = mysqli_query(

$conn,

"SELECT id

FROM homecare_requests

WHERE request_user_id='$request_user_id'

AND provider_id='$provider_id'"

);

if(mysqli_num_rows($check)==0)
{

mysqli_query(

$conn,

"INSERT INTO homecare_requests

(
request_user_id,
provider_id,
patient_name,
patient_age,
patient_gender,
health_condition,
service_required,
location,
duration,
timing,
min_budget,
max_budget,
need_level,
members_needed,
status
)

VALUES

(
'$request_user_id',
'$provider_id',
'$patient_name',
'$patient_age',
'$patient_gender',
'$health_condition',
'$service_required',
'$location',
'$duration',
'$timing',
'$min_budget',
'$max_budget',
'$need_level',
'$members_needed',
'pending'
)"

);

}

?>

<div class="card">

<h2>

👨‍⚕️ <?php echo $provider['name']; ?>

</h2>

<p>

<b>Service:</b>

<?php echo $provider['service_type']; ?>

</p>

<p>

<b>Location:</b>

<?php echo $provider['location']; ?>

</p>

<p>

<b>Experience:</b>

<?php echo $provider['experience']; ?>

</p>

<p>

<b>Timing:</b>

<?php echo $provider['timing']; ?>

</p>

<p>

<b>Budget:</b>

₹<?php echo $provider['min_salary']; ?>

*

₹<?php echo $provider['max_salary']; ?>

</p>

<p style="color:lightgreen;">

✅ Request Sent Successfully

</p>
<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button style="
background:#25D366;
color:white;
border:none;
padding:10px 20px;
border-radius:25px;
cursor:pointer;">

📱 Send WhatsApp Request

</button>

</a>
</div>

<?php

}

$status_query = mysqli_query(

$conn,

"SELECT

homecare_requests.status,

homecare_service.name,

homecare_service.service_type

FROM homecare_requests

JOIN homecare_service

ON homecare_requests.provider_id =
homecare_service.id

WHERE homecare_requests.request_user_id =
'$request_user_id'

ORDER BY homecare_requests.id DESC"

);

?>

<h2 style="text-align:center;color:white;">

📊 Request Status

</h2>

<?php

while($status=mysqli_fetch_assoc($status_query))
{
?>

<div class="card">

<p>

<b>Provider:</b>

<?php echo $status['name']; ?>

</p>

<p>

<b>Service:</b>

<?php echo $status['service_type']; ?>

</p>

<p>

<b>Status:</b>

<?php

if($status['status']=="accepted")
{
    echo 'Accepted ✅';
}
elseif($status['status']=="rejected")
{
    echo 'Rejected ❌';
}
else
{
    echo 'Pending ⏳';
}

?>

</p>

</div>

<?php
}
?>
</div>
</body>

</html>