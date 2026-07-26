<?php

session_start();

include 'db.php';

$id = $_GET['id'];

$ngo_name = $_SESSION['ngo_name'];

/* CHECK DONATION */

$check_sql = "SELECT * FROM food_donations WHERE id='$id'";
$check_result = mysqli_query($conn, $check_sql);

$row = mysqli_fetch_assoc($check_result);

if($row['status'] == 'Accepted')
{
    die("Already accepted by another NGO");
}

/* UPDATE DONATION */

$sql = "UPDATE food_donations
        SET
        status='Accepted',
        accepted_ngo='$ngo_name',
        delivery_status='Waiting For Volunteer'
        WHERE id='$id'";

if(mysqli_query($conn, $sql))
{
    /* DONOR PHONE */

    $phone = preg_replace('/[^0-9]/', '', $row['phone']);

    if(strlen($phone) == 10)
    {
        $phone = "91".$phone;
    }

    /* DONATION TYPE */

    $donation_type = $row['donation_type'];

    if($donation_type == 'Food')
    {
        $message = urlencode(
"Hello,

Your Food Donation has been accepted by NGO $ngo_name.

Thank you for helping people in need."
        );
    }
    elseif($donation_type == 'Clothes')
    {
        $message = urlencode(
"Hello,

Your Clothes Donation has been accepted by NGO $ngo_name.

Thank you for supporting those in need."
        );
    }
    else
    {
        $message = urlencode(
"Hello,

Your Donation has been accepted by NGO $ngo_name.

Thank you."
        );
    }

    $whatsappUrl = "https://wa.me/".$phone."?text=".$message;
?>

<!DOCTYPE html>
<html>
<head>
<title>Donation Accepted</title>

<style>
body{
    font-family:Arial;
    text-align:center;
    padding-top:100px;
    background:#f5f5f5;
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

<h2>✅ Donation Accepted Successfully</h2>

<p>Click below to open WhatsApp message.</p>

<a href="<?php echo $whatsappUrl; ?>" target="_blank">
    <button class="btn whatsapp">
        📱 Open WhatsApp
    </button>
</a>

<br>

<a href="ngo_dashboard.php">
    <button class="btn dashboard">
        🏠 Back To Dashboard
    </button>
</a>

</body>
</html>

<?php
}
else
{
    echo "Error : ".mysqli_error($conn);
}
?>