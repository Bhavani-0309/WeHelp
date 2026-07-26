<?php

session_start();

include 'db.php';

if(!isset($_GET['id']) || !isset($_GET['status']))
{
    die("Invalid Request");
}

$id = (int)$_GET['id'];
$status = $_GET['status'];

if($status != 'accepted' && $status != 'rejected')
{
    die("Invalid Status");
}

/*
GET REQUEST DETAILS
*/

$request_query = mysqli_query($conn,

"SELECT * FROM service_requests
WHERE id='$id'");

if(mysqli_num_rows($request_query)==0)
{
    die("Request Not Found");
}

$request = mysqli_fetch_assoc($request_query);

/*
CHECK MEMBER LIMIT ONLY FOR ACCEPT
*/

if($status == 'accepted')
{
    $organization_id = $request['organization_id'];

    $limit = $request['members_needed'];

    $service_type = $request['service_needed'];

$count_query = mysqli_query($conn,

"SELECT COUNT(*) AS total

FROM service_requests

WHERE organization_id='$organization_id'

AND service_needed='$service_type'

AND status='accepted'");

    $count_data = mysqli_fetch_assoc($count_query);

    $accepted_count = $count_data['total'];

    /*
    REQUIREMENT ALREADY FULFILLED
    */

    if($accepted_count >= $limit)
    {
?>

<!DOCTYPE html>
<html>

<head>

<title>Requirement Fulfilled</title>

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
}

.card{
    width:700px;
    max-width:90%;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(6px);
    padding:35px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

p{
    color:white;
    font-size:18px;
}

</style>

</head>

<body>

<div class="card">

<h1 style="color:#00ff99;">
✅ Requirement Fulfilled
</h1>

<p>
Required members have already accepted this request.
</p>

<br>

<a href="community_service_dashboard.php">

<button>
⬅ Back To Dashboard
</button>

</a>

</div>

</body>

</html>

<?php
        exit();
    }
}

/*
UPDATE STATUS
*/

$update = mysqli_query($conn,

"UPDATE service_requests

SET status='$status'

WHERE id='$id'");

if(!$update)
{
    die("SQL Error : ".mysqli_error($conn));
}

/*
BACK TO DASHBOARD
*/

if($status == 'accepted')
{
    /* ORGANIZATION DETAILS */

    $org_query = mysqli_query($conn,
    "SELECT * FROM organizations
     WHERE id='".$request['organization_id']."'");

    $org = mysqli_fetch_assoc($org_query);

    /* ORGANIZATION CONTACT1 */

    $phone = trim($org['contact1']);

    $phone = preg_replace('/[^0-9]/', '', $phone);

    if(strlen($phone) == 10)
    {
        $phone = "91".$phone;
    }

    /* COMMUNITY SERVICE PROVIDER */

    $provider_query = mysqli_query($conn,
    "SELECT * FROM community_service_users
     WHERE id='".$request['provider_id']."'");

    $provider = mysqli_fetch_assoc($provider_query);

    $provider_name = trim($provider['organization_name']);
    $provider_contact = trim($provider['contact']);

    /* MESSAGE */

    if($request['service_needed'] == 'Care Taker')
    {
        $message = urlencode(
"Dear Organization,

Your Care Taker service request has been accepted.

Care Taker Name: $provider_name

Contact Number: $provider_contact

The assigned Care Taker will contact you shortly."
        );
    }
    elseif($request['service_needed'] == 'Nursing')
    {
        $message = urlencode(
"Dear Organization,

Your Nursing service request has been accepted.

Nursing Staff Name: $provider_name

Contact Number: $provider_contact

The assigned Nursing professional will contact you shortly."
        );
    }
    else
    {
        $message = urlencode(
"Dear Organization,

Your Community Service request has been accepted.

Provider Name: $provider_name

Contact Number: $provider_contact

The service provider will contact you shortly."
        );
    }

    $whatsappUrl = "https://wa.me/".$phone."?text=".$message;

   $whatsappUrl = "https://wa.me/".$phone."?text=".$message;
?>

<!DOCTYPE html>
<html>
<head>
<title>Request Accepted</title>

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

<h2>✅ Request Accepted Successfully</h2>

<p>
Click below to open WhatsApp message for the organization.
</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">
    <button class="btn whatsapp">
        📱 Open WhatsApp
    </button>
</a>

<br>

<a href="community_service_dashboard.php">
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

?> 