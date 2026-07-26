<?php

include 'db.php';

$id = $_GET['id'];

$status = $_GET['status'];

/*
GET CURRENT REQUEST
*/

$request =
mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT *

FROM requests

WHERE id='$id'")
);

$group_id =
$request['request_group_id'];

$limit =
$request['trainers_needed'];

/*
COUNT ACCEPTED TRAINERS
IN SAME REQUEST GROUP
*/

$count_query =
mysqli_query($conn,

"SELECT *

FROM requests

WHERE request_group_id='$group_id'

AND status='accepted'");

$accepted_count =
mysqli_num_rows($count_query);

/*
CHECK LIMIT
*/

if(
$status == 'accepted'
&&
$accepted_count >= $limit
)
{
?>

<!DOCTYPE html>
<html>

<head>

<title>Position Filled</title>

<link rel="stylesheet" href="style_trainer.css">

<style>

.card{

    width:600px;

    margin:120px auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h1{

    color:#ff4d4d;

    font-size:45px;
}

.card p{

    color:white;

    font-size:22px;

    margin:25px 0;
}

.card button{

    background:#b67a00;

    color:white;

    border:none;

    padding:15px 30px;

    border-radius:30px;

    font-size:18px;

    cursor:pointer;
}

.card button:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="card">

<h1>
🚫 Position Filled
</h1>

<p>
The required number of trainers
has already been assigned.
</p>

<a href="trainer_dashboard.php">

<button>
Back To Dashboard
</button>

</a>

</div>

</body>

</html>

<?php

exit();
}

/*
UPDATE STATUS
*/

mysqli_query($conn,

"UPDATE requests

SET status='$status'

WHERE id='$id'");

/*
WHATSAPP MESSAGE WHEN ACCEPTED
*/

if($status == 'accepted')
{
    /* SCHOOL DETAILS */

    $school_query = mysqli_query($conn,

    "SELECT * FROM schools

    WHERE id='".$request['school_id']."'");

    $school = mysqli_fetch_assoc($school_query);

    $phone = preg_replace('/[^0-9]/', '', $school['contact']);

    if(substr($phone,0,2) != '91')
    {
        $phone = '91'.$phone;
    }

    /* TRAINER DETAILS */

    $trainer_query = mysqli_query($conn,

    "SELECT * FROM trainers

    WHERE id='".$request['trainer_id']."'");

    $trainer = mysqli_fetch_assoc($trainer_query);

    $trainer_name = $trainer['name'];
    $trainer_contact = $trainer['contact'];

    
   $trainer_type = $trainer['trainer_type'];

if($trainer_type == 'Teaching')
{
    $message = urlencode(
"Dear Sir/Madam,

We are pleased to inform you that your Teaching Trainer request has been successfully accepted.

Trainer Details:
Name: $trainer_name
Contact Number: $trainer_contact

The assigned Teaching Trainer will contact you shortly regarding classes and schedule.

Regards,
We Help Team"
    );
}
elseif($trainer_type == 'Sports')
{
    $message = urlencode(
"Dear Sir/Madam,

We are pleased to inform you that your Sports Trainer request has been successfully accepted.

Trainer Details:
Name: $trainer_name
Contact Number: $trainer_contact

The assigned Sports Trainer will contact you shortly regarding training sessions and schedule.

Regards,
We Help Team"
    );
}
else
{
    $message = urlencode(
"Dear Sir/Madam,

Your Trainer request has been accepted.

Trainer Name: $trainer_name
Contact Number: $trainer_contact

The trainer will contact you shortly.

Regards,
We Help Team"
    );
}
    

    $whatsappUrl =
    "https://wa.me/".$phone."?text=".$message;

   ?>

<!DOCTYPE html>
<html>

<head>

<title>Trainer Assigned</title>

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

<h2>✅ Trainer Assigned Successfully</h2>

<p>
Click below to open WhatsApp message.
</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button class="btn whatsapp">
📱 Open WhatsApp
</button>

</a>

<br>

<a href="trainer_dashboard.php">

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
RETURN
*/

header("Location: trainer_dashboard.php");
exit();

?>