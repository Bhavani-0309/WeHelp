<?php

session_start();

include 'db.php';

$id = $_GET['id'];

$volunteer = $_SESSION['volunteer_name'];

/* GET DONATION DETAILS */

$donation_sql = mysqli_query(
    $conn,
    "SELECT * FROM food_donations WHERE id='$id'"
);

$donation = mysqli_fetch_assoc($donation_sql);

if(!$donation)
{
    die("Donation Not Found");
}

/* UPDATE VOLUNTEER */

$sql = "UPDATE food_donations
        SET
        assigned_volunteer='$volunteer',
        delivery_status='Assigned To Volunteer'
        WHERE id='$id'";

if(mysqli_query($conn, $sql))
{
    /* DONOR PHONE */

    $phone = preg_replace('/[^0-9]/', '', $donation['phone']);

    if(strlen($phone) == 10)
    {
        $phone = "91".$phone;
    }

    /* WHATSAPP MESSAGE */

    $message = urlencode(
"Hello,

A volunteer ($volunteer) has been assigned for your donation pickup.

The volunteer will contact you shortly.

Thank you for supporting We Help."
    );

    $whatsappUrl =
    "https://wa.me/".$phone."?text=".$message;
?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Assigned</title>

<style>

body{
    font-family:Arial, sans-serif;
    text-align:center;
    padding-top:100px;
    background:#f5f5f5;
}

.card{
    width:500px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

.btn{
    padding:15px 30px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    color:white;
    font-size:18px;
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

<h2>✅ Volunteer Assigned Successfully</h2>

<p>
Click below to open WhatsApp message for the donor.
</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button class="btn whatsapp">
📱 Open WhatsApp
</button>

</a>

<br>

<a href="volunteer_dashboard.php">

<button class="btn dashboard">
🏠 Back To Dashboard
</button>

</a>

</div>

</body>

</html>

<?php
}
else
{
    echo "Error : ".mysqli_error($conn);
}
?>