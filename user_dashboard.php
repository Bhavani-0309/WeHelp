<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id']))
{
    die("Please Login First");
}

$user_id = $_SESSION['user_id'];
$user_sql = mysqli_query($conn,
"SELECT * FROM technical_users
WHERE id='$user_id'");

$user = mysqli_fetch_assoc($user_sql);

$service_type = $user['service_type'];
$location = $user['location'];
$required_date = $user['required_date'];
$required_from = $user['required_from'];
$required_to = $user['required_to'];
$min_budget = $user['min_budget'];
$max_budget = $user['max_budget'];

?>

<!DOCTYPE html>
<html>

<head>

<title>User Dashboard</title>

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
url("technical_resource.jpeg");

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

margin-bottom:30px;
}

.card{

width:80%;

margin:auto;

background:rgba(255,255,255,0.12);

backdrop-filter:blur(6px);

padding:25px;

border-radius:20px;

margin-bottom:20px;

color:white;
}

button{

background:#b67a00;

color:white;

border:none;

padding:10px 20px;

border-radius:30px;

cursor:pointer;
}

button:hover{

background:#ff9900;
}

</style>

</head>

<body>

<h1>Nearest Available Technicians</h1>

<div class="card">


<br>

<?php

$tech_sql = mysqli_query($conn,

"SELECT technicians.name

FROM technician_requests

JOIN technicians

ON technician_requests.technician_id = technicians.id

WHERE technician_requests.user_id='$user_id'

AND technician_requests.status='accepted'

LIMIT 1");

$tech = mysqli_fetch_assoc($tech_sql);

?>

<p>

Assigned Technician :

<?php

if($tech && mysqli_num_rows($tech_sql) > 0)
{
    echo $tech['name'];
}
else
{
    echo "Not Assigned Yet";
}

?>

</p>

</div>
<?php

$accepted_sql = mysqli_query($conn,

"SELECT technicians.*

FROM technician_requests

JOIN technicians

ON technician_requests.technician_id = technicians.id

WHERE technician_requests.user_id='$user_id'

AND technician_requests.status='accepted'

LIMIT 1");

$accepted = mysqli_fetch_assoc($accepted_sql);

if($accepted)
{
?>

<div class="card">

<h2><?php echo $accepted['name']; ?></h2>

<p>Service : <?php echo $accepted['service_type']; ?></p>

<p>Location : <?php echo $accepted['location']; ?></p>

<p>Phone : <?php echo $accepted['phone']; ?></p>

<p>Experience : <?php echo $accepted['experience']; ?> Years</p>

<button
style="background:green;cursor:not-allowed;">

Accepted

</button>

</div>

<?php
}
?>
<?php

$sql = "SELECT * FROM technicians
WHERE
service_type='$service_type'
AND available_date='$required_date'
AND LOWER(TRIM(location)) = LOWER(TRIM('$location'))
AND min_budget <= '$max_budget'
AND max_budget >= '$min_budget'
AND availability_status='available'";
$result = mysqli_query($conn,$sql);    



while($row = mysqli_fetch_assoc($result))
{    
    $tech_phone = preg_replace('/[^0-9]/', '', $row['phone']);

if(strlen($tech_phone) == 10)
{
    $tech_phone = "91".$tech_phone;
}

if(strtolower($service_type) == "plumber")
{
    $message = urlencode(
    "Plumber Service Request

Location: ".$location."

Required Date: ".$required_date."

Time: ".$required_from." - ".$required_to."

Budget: ₹".$min_budget." - ₹".$max_budget."

Please login to We Help and accept the request."
    );
}
elseif(strtolower($service_type) == "electrician")
{
    $message = urlencode(
    "Electrician Service Request

Location: ".$location."

Required Date: ".$required_date."

Time: ".$required_from." - ".$required_to."

Budget: ₹".$min_budget." - ₹".$max_budget."

Please login to We Help and accept the request."
    );
}
elseif(strtolower($service_type) == "carpenter")
{
    $message = urlencode(
    "Carpenter Service Request

Location: ".$location."

Required Date: ".$required_date."

Time: ".$required_from." - ".$required_to."

Budget: ₹".$min_budget." - ₹".$max_budget."

Please login to We Help and accept the request."
    );
}
else
{
    $message = urlencode(
    "Technical Service Request

Location: ".$location."

Required Date: ".$required_date."

Time: ".$required_from." - ".$required_to."

Please login to We Help and accept the request."
    );
}

$whatsappUrl =
"https://wa.me/".$tech_phone."?text=".$message;
    $check = mysqli_query($conn,

    "SELECT * FROM technician_requests

    WHERE user_id='$user_id'

    AND technician_id='".$row['id']."'");

    if(mysqli_num_rows($check)==0)
{

mysqli_query(

$conn,

"INSERT INTO technician_requests
(
user_id,
technician_id,
status
)

VALUES
(
'$user_id',
'".$row['id']."',
'pending'
)");

echo "<script>
window.open('$whatsappUrl','_blank');
</script>";

}
$user_from = strtotime(trim($user['required_from']));
$user_to   = strtotime(trim($user['required_to']));

$tech_from = strtotime(trim($row['available_from']));
$tech_to   = strtotime(trim($row['available_to']));

if($tech_from === false || $tech_to === false ||
   $user_from === false || $user_to === false)
{
    continue;
}

if($user_from < $tech_from || $user_to > $tech_to)
{
    continue;
}

?>

<div class="card">

<h2>

<?php echo $row['name']; ?>

</h2>

<br>

<p>
Service :
<?php echo $row['service_type']; ?>
</p>

<br>

<p>
Location :
<?php echo $row['location']; ?>
</p>

<br>

<p>
Experience :
<?php echo $row['experience']; ?>
 Years
</p>

<br>

<p>
Budget :
₹<?php echo $row['min_budget']; ?>
-
₹<?php echo $row['max_budget']; ?>
</p>

<br>

<p>
Available :
<?php echo $row['available_from']; ?>
-
<?php echo $row['available_to']; ?>
</p>

<br>

<p>
Phone :
<?php echo $row['phone']; ?>
</p>

<br>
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



<?php

$request_check = mysqli_query($conn,

"SELECT * FROM technician_requests

WHERE user_id='$user_id'

AND technician_id='".$row['id']."'");

$request = mysqli_fetch_assoc($request_check);

if($request)
{
    if($request['status']=="pending")
    {
        echo "<button style='background:orange;cursor:not-allowed;'>Requested</button>";
    }
    elseif($request['status']=="accepted")
    {
        echo "<button style='background:green;cursor:not-allowed;'>Accepted</button>";
    }
    elseif($request['status']=="rejected")
    {
        echo "<button style='background:red;cursor:not-allowed;'>Rejected</button>";
    }
    elseif($request['status']=="not_available")
{
    $checkTech = mysqli_query($conn,"
    SELECT availability_status
    FROM technicians
    WHERE id='".$row['id']."'
    ");

    $techData = mysqli_fetch_assoc($checkTech);

    if($techData['availability_status']=="available")
    {
        ?>
        <a href="technician_request.php?technician_id=<?php echo $row['id']; ?>">
            <button>Request Technician</button>
        </a>
        <?php
    }
    else
    {
        echo "<button style='background:gray;cursor:not-allowed;'>
        Not Available
        </button>";
    }
}
    elseif($request['status']=="completed")
{
    echo "<button style='background:blue;cursor:not-allowed;'>Completed</button>";
}
}
else
{
?>



<?php
}
?>

</div>

<?php

}

?>

</body>

</html>
