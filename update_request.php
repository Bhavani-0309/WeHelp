<?php

session_start();

include 'db.php';

$id = $_GET['id'];
$status = $_GET['status'];

/* GET REQUEST */

$request_query = mysqli_query($conn,
"SELECT * FROM technician_requests
WHERE id='$id'");

$request = mysqli_fetch_assoc($request_query);

if(!$request)
{
    die("Request Not Found");
}

/* UPDATE STATUS */

mysqli_query($conn,
"UPDATE technician_requests
SET status='$status'
WHERE id='$id'");

/* IF ACCEPTED */

if($status == "accepted")
{
    $technician_id = $request['technician_id'];

    /* GET USER DETAILS */

    $user_query = mysqli_query($conn,
    "SELECT * FROM technical_users
    WHERE id='".$request['user_id']."'");

    $user = mysqli_fetch_assoc($user_query);

    if(!$user)
    {
        die("User Not Found");
    }

    $phone = preg_replace('/[^0-9]/', '', $user['phone']);

    if(strlen($phone) == 10)
    {
        $phone = "91".$phone;
    }

    /* GET TECHNICIAN DETAILS */

    $tech_query = mysqli_query($conn,
    "SELECT * FROM technicians
    WHERE id='$technician_id'");

    $tech = mysqli_fetch_assoc($tech_query);

    if(!$tech)
    {
        die("Technician Not Found");
    }

    $tech_name = $tech['name'];
    $tech_phone = $tech['phone'];
    $service_type = $tech['service_type'];

    /* MESSAGE */

    if($service_type == "Plumber")
    {
        $message = urlencode(
"Dear Customer,

Your plumbing service request has been accepted.

Plumber Name: $tech_name
Contact Number: $tech_phone

The plumber will contact you shortly.

Thank you for using We Help."
        );
    }
    elseif($service_type == "Electrician")
    {
        $message = urlencode(
"Dear Customer,

Your electrical service request has been accepted.

Electrician Name: $tech_name
Contact Number: $tech_phone

The electrician will contact you shortly.

Thank you for using We Help."
        );
    }
    elseif($service_type == "Carpenter")
    {
        $message = urlencode(
"Dear Customer,

Your carpentry service request has been accepted.

Carpenter Name: $tech_name
Contact Number: $tech_phone

The carpenter will contact you shortly.

Thank you for using We Help."
        );
    }
    else
    {
        $message = urlencode(
"Dear Customer,

Your service request has been accepted.

Technician Name: $tech_name
Contact Number: $tech_phone

The technician will contact you shortly.

Thank you for using We Help."
        );
    }

    $whatsappUrl =
    "https://wa.me/".$phone."?text=".$message;

    /* MARK OTHER REQUESTS */

    mysqli_query($conn,
    "UPDATE technician_requests
    SET status='not_available'
    WHERE technician_id='$technician_id'
    AND status='pending'
    AND id!='$id'");

    ?>

<!DOCTYPE html>
<html>
<head>
<title>Technician Assigned</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
    text-align:center;
    padding-top:100px;
}

.card{
    width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

.btn{
    padding:15px 30px;
    font-size:18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    color:white;
    margin:10px;
}

.whatsapp{
    background:#25D366;
}

.dashboard{
    background:#007bff;
}

</style>

</head>

<body>

<div class="card">

<h2>✅ Service Request Accepted Successfully</h2>

<p>
Click below to open WhatsApp message.
</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button class="btn whatsapp">
📱 Open WhatsApp
</button>

</a>

<br>

<a href="technician_dashboard.php">

<button class="btn dashboard">
🏠 Back To Dashboard
</button>

</a>

</div>

</body>
</html>

<?php
exit();
}

header('Location: technician_dashboard.php');
exit();

?>