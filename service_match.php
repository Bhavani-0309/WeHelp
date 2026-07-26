<?php

session_start();

include 'db.php';

/*
CHECK ORGANIZATION LOGIN
*/

if(!isset($_SESSION['organization_id']))
{
    die("Please Login First");
}

$organization_id = $_SESSION['organization_id'];

/*
GET FORM DATA
*/

$service_type = $_POST['service_needed'];

$need_level = $_POST['need_level'];
$members_needed = $_POST['members_needed'];
$duration = $_POST['duration'];

$timing = $_POST['timing'];
/*
GET ORGANIZATION DETAILS
*/

$org_query = mysqli_query($conn,

"SELECT * FROM organizations

WHERE id='$organization_id'");

$org = mysqli_fetch_assoc($org_query);

$location = $org['location'];

/*
AI MATCHING
*/

$sql = "SELECT *

FROM community_service

WHERE service_needed='$service_type'

AND location LIKE '%$location%'

AND duration >= '$duration'

AND timing='$timing'

ORDER BY experience DESC";

$result = mysqli_query($conn, $sql);

if(!$result)
{
    die("SQL Error: " . mysqli_error($conn));
}

$matched_services = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>AI Service Match</title>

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
}

h1{

    color:#ffb000;

    text-align:center;

    margin-bottom:25px;
}

h2,h3{

    color:white;
}

.card{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:25px;

    margin:20px auto;

    border-radius:20px;

    width:80%;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

p{

    color:white;

    font-size:17px;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:30px;

    cursor:pointer;

    font-size:16px;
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

.pending{

    color:#ffcc00;

    font-weight:bold;
}

a{

    color:#ffb000;

    text-decoration:none;

    font-weight:bold;
}



</style>

</head>

<body>

<h1>
🤖 AI Service Match Results
</h1>

<div class="card">

<h3>
Selected Service:
<?php echo $service_type; ?>
</h3>

<h3>
Need Level:
<?php echo $need_level; ?>
</h3>

<h3>
Members Needed:
<?php echo $members_needed; ?>
</h3>

<h3>
Duration Needed:
<?php echo $duration; ?> Days
</h3>

<h3>
Preferred Timing:
<?php echo $timing; ?>
</h3>
</div>

<?php

$request_group_id = uniqid("REQ");

$_SESSION['last_request_group'] = $request_group_id;

/*echo "<h2 style='color:red'>";

echo "GROUP ID : ".$request_group_id;
echo "</h2>";*/

$count = 0;


while($service = mysqli_fetch_assoc($result))
{


    $service_id = $service['id'];

    /*
    CHECK DUPLICATE REQUEST
    */

 $check = mysqli_query($conn,

"SELECT id
FROM service_requests

WHERE service_id='$service_id'

AND organization_id='$organization_id'

AND request_group_id='$request_group_id'");


/*AND status= 'pending'");*/

    /*
    INSERT REQUEST
    */

if(mysqli_num_rows($check) == 0)
{
    mysqli_query(

    $conn,

    "INSERT INTO service_requests
    (
    service_id,
    organization_id,
    status,
    members_needed,
    request_group_id
    )

    VALUES
    (
    '$service_id',
    '$organization_id',
    'pending',
    '$members_needed',
    '$request_group_id'
    )"

    );
    
   
}
else
{
    continue;
}

    $count++;

?>

<div class="card">

<h2>
 <?php echo $service['name']; ?>
</h2>

<p>
<b>Service:</b>
<?php echo $service['service_needed']; ?>
</p>



<p>
<b>Duration:</b>
<?php echo $service['duration']; ?> Days
</p>

<p>
<b>Timing:</b>
<?php echo $service['timing']; ?>
</p>
<?php


?>
<p>
<b>Qualification:</b>
<?php echo $service['qualification']; ?>
</p>

<p>
<b>Experience:</b>
<?php echo $service['experience']; ?>
</p>

<p>
<b>Location:</b>
<?php echo $service['location']; ?>
</p>

<p>
<b>Email:</b>
<?php echo $service['email']; ?>
</p>

<p>
<b>Contact:</b>
<?php echo $service['contact']; ?>
</p>

<p style="color:green;">
✅ Request Sent Successfully
</p>

</div>

<?php
}

if($count == 0 )
{
?>

<div class="card">

<h2>
 No Matching Services Found
</h2>

<p>
No matching <?php echo $service_type; ?> volunteers found for

Location: <?php echo $location; ?>

Duration: <?php echo $duration; ?> Days

Timing: <?php echo $timing; ?>
</p>

<p>
You can view nearby hospitals for emergency support.
</p>

<a href="hospital_finder.php?location=<?php echo urlencode($location); ?>">

<button>
 Find Nearby Hospitals
</button>

</a>

</div>

<?php
}
?>

<hr>

<hr>
<?php

if($matched_services == 0)
{
?>
<br>

<a href="organization_dashboard.php">

<button type="button">
⬅ Back To Dashboard
</button>

</a>

</body>
</html>

<?php
exit();
}
?>
<h2>
📊 Service Request Status
</h2>

<?php

/*
GET REQUEST STATUS
ONLY FOR SELECTED SERVICE TYPE
*/

$status_query = mysqli_query($conn,

"SELECT
service_requests.id,
service_requests.status,

community_service.name,
community_service.service_needed,
community_service.location,
community_service.experience,
community_service.contact,
community_service.certificate

FROM service_requests

JOIN community_service

ON service_requests.service_id =
community_service.id

WHERE service_requests.request_group_id =
'$request_group_id'

AND community_service.service_needed =
'$service_type'

ORDER BY service_requests.id");

if(mysqli_num_rows($status_query) == 0)
{
    echo "<h3>No Requests Sent Yet</h3>";
}

$accepted = 0;
$rejected = 0;
$total = mysqli_num_rows($status_query);
echo "<h3 style='color:yellow'>";
echo "Current Group: ".$request_group_id;
echo "</h3>";
while($status = mysqli_fetch_assoc($status_query))
{
?>

<div class="card">

<h3>
👨‍⚕️ <?php echo $status['name']; ?>
</h3>

<p>
<b>Service:</b>
<?php echo $status['service_needed']; ?>
</p>

<p>
<b>Location:</b>
<?php echo $status['location']; ?>
</p>

<p>
<b>Experience:</b>
<?php echo $status['experience']; ?>
</p>

<p>
<b>Contact:</b>
<?php echo $status['contact']; ?>
</p>

<p>
<b>Certificate:</b>

<a href="./uploads/<?php echo $status['certificate']; ?>"
target="_blank">

View Certificate

</a>

</p>

<p>

<b>Status:</b>

<?php

if($status['status'] == 'accepted')
{
    $accepted++;

    echo "<span class='accepted'>
    Accepted ✅
    </span>";
}
elseif($status['status'] == 'rejected')
{
    $rejected++;

    echo "<span class='rejected'>
    Rejected ❌
    </span>";
}
elseif($status['status'] == 'Requirement Fulfilled')
{
    echo "<span style='color:#00bfff;font-weight:bold;'>
    Requirement Fulfilled
    </span>";
}
else
{
    echo "<span class='pending'>
    Pending ⏳
    </span>";
}

?>

</p>

</div>

<?php
}
?>
<?php

if($total > 0 && $accepted == 0 && $rejected == $total)
{
?>

<div class="card">

<h2>
No Service Support Accepted
</h2>

<p>
All matched service providers rejected the request.
</p>

<p>
Nearby hospitals may help in this situation.
</p>

<a href="hospital_finder.php?location=<?php echo urlencode($location); ?>">

<button>
 Find Nearby Hospitals
</button>

</a>

</div>

<?php
}
?>
<br>

<a href="organization_dashboard.php">

<button type="button">
⬅ Back To Dashboard
</button>
</a>

</body>
</html>