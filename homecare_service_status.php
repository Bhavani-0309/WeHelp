<?php

session_start();

include 'db.php';

if(!isset($_GET['id']) || !isset($_GET['status']))
{
    die("Invalid Request");
}

$id = (int)$_GET['id'];

$status = $_GET['status'];

if($status!='accepted' && $status!='rejected')
{
    die("Invalid Status");
}

/*
GET REQUEST DETAILS
*/

$request_query = mysqli_query($conn,

"SELECT *

FROM homecare_requests

WHERE id='$id'");

if(mysqli_num_rows($request_query)==0)
{
    die("Request Not Found");
}

$request = mysqli_fetch_assoc($request_query);

$limit = $request['members_needed'];

/*
COUNT ACCEPTED MEMBERS
*/

$count_query = mysqli_query($conn,

"SELECT *

FROM homecare_requests

WHERE request_user_id='".$request['request_user_id']."'

AND status='accepted'");

$accepted_count = mysqli_num_rows($count_query);

/*
IF POSITION ALREADY FILLED
*/

if(
$status=='accepted'
&&
$accepted_count >= $limit
)
{
    die("Position Already Filled");
}

/*
ACCEPT REQUEST
*/

if($status=='accepted')
{

    $update = mysqli_query($conn,
    "UPDATE homecare_requests
     SET status='accepted'
     WHERE id='$id'");

    if(!$update)
    {
        die("SQL Error : ".mysqli_error($conn));
    }

    /* GET ACCEPTED PROVIDER DETAILS */

    $provider_query = mysqli_query($conn,
    "SELECT * FROM homecare_service
     WHERE id='".$request['provider_id']."'");

    $provider = mysqli_fetch_assoc($provider_query);

    $provider_name = $provider['name'];
    $provider_contact = $provider['contact'];

    /* GET HOMECARE REQUEST USER */

    $user_query = mysqli_query($conn,
    "SELECT * FROM homecare_request_users
     WHERE id='".$request['request_user_id']."'");

    $user = mysqli_fetch_assoc($user_query);

    $phone = preg_replace('/[^0-9]/', '', $user['contact']);
    $phone = "91".$phone;

    /* SERVICE TYPE MESSAGE */

    if($request['service_required'] == 'Care Taker')
    {
        $message = rawurlencode(
"Hello,

Your Care Taker service request has been accepted.

Care Taker Name: $provider_name
Contact Number: $provider_contact

Please contact the Care Taker for further details.

Thank you."
        );
    }
    elseif($request['service_required'] == 'Nursing')
    {
        $message = rawurlencode(
"Hello,

Your Nursing service request has been accepted.

Nursing Staff Name: $provider_name
Contact Number: $provider_contact

Please contact the Nursing Staff for further details.

Thank you."
        );
    }
    else
    {
        $message = rawurlencode(
"Hello,

Your Home Care Service request has been accepted.

Provider Name: $provider_name
Contact Number: $provider_contact

Please contact the provider for further details.

Thank you."
        );
    }

    $whatsappUrl = "https://wa.me/".$phone."?text=".$message;

    /* POSITION FILLED CHECK */

    $accepted_query = mysqli_query($conn,
    "SELECT *
     FROM homecare_requests
     WHERE request_user_id='".$request['request_user_id']."'
     AND status='accepted'");

    $accepted_count = mysqli_num_rows($accepted_query);

    if($accepted_count >= $limit)
    {
        mysqli_query($conn,
        "UPDATE homecare_requests
         SET status='Position Filled'
         WHERE request_user_id='".$request['request_user_id']."'
         AND status='pending'
         AND id!='$id'");
    }

    ?>

<!DOCTYPE html>
<html>

<head>

<title>Home Care Request Accepted</title>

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

<h2>✅ Home Care Request Accepted Successfully</h2>

<p>
Click below to open WhatsApp message.
</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button class="btn whatsapp">
📱 Open WhatsApp
</button>

</a>

<br>

<a href="homecare_service_dashboard.php">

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
/*
REJECT REQUEST
*/

if($status=='rejected')
{

mysqli_query($conn,

"UPDATE homecare_requests

SET status='rejected'

WHERE id='$id'");

}

header("Location: homecare_service_dashboard.php");

exit();

?>
