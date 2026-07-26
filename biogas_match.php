<?php

include 'db.php';

$food_id = $_GET['id'];

$food_sql = "SELECT * FROM food_donations
WHERE id='$food_id'";

$food_result = mysqli_query($conn,$food_sql);

$food = mysqli_fetch_assoc($food_result);

$food_location = $food['location'];

/*
FIND BIOSGAS CENTERS
*/

$biogas_sql = "SELECT * FROM biogas_centers
WHERE location LIKE '%$food_location%'";

$biogas_result = mysqli_query($conn,$biogas_sql);

if(mysqli_num_rows($biogas_result) > 0)
{

?>

<!DOCTYPE html>

<html>

<head>

<title>Biogas Matching</title>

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
    url("food.jpeg");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    min-height:100vh;

    padding:30px;
}

.card{

    width:85%;

    max-width:1000px;

    margin:auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:35px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h1{

    color:#ffb000;

    text-align:center;

    margin-bottom:25px;
}

.biogas-box{

    background:rgba(255,255,255,0.10);

    padding:20px;

    margin:20px 0;

    border-radius:15px;

    border:1px solid rgba(255,255,255,0.2);
}

.biogas-box h2{

    color:#ffb000;

    margin-bottom:15px;
}

.biogas-box p{

    color:white;

    font-size:17px;

    margin:8px 0;
}

</style>

<meta http-equiv="refresh" content="5">

</head>

<body>

<div class="card">

<h1 style="color:orange;">
Nearby Biogas Centers Found
</h1>

<?php

while($biogas = mysqli_fetch_assoc($biogas_result))
{
    $biogas_phone = preg_replace('/[^0-9]/', '', $biogas['phone']);

if(strlen($biogas_phone) == 10)
{
    $biogas_phone = "91".$biogas_phone;
}

$message = urlencode(
"♻️ Expired Food Available for Biogas Collection

Dear Biogas Center,

An expired food donation is available for collection.

📍 Location: ".$food['location']."

🍱 Food Type: ".$food['food_name']."

📦 Quantity: ".$food['quantity']."

If your center can collect and utilize this food for biogas production, please review and accept the request.

Thank you,
We Help Platform"
);


$whatsappUrl =
"https://wa.me/".$biogas_phone."?text=".$message;

?>

<div class="biogas-box">

<h2>
<?php echo $biogas['center_name']; ?>
</h2>

<p>
Phone:
<?php echo $biogas['phone']; ?>
</p>

<p>
Location:
<?php echo $biogas['location']; ?>
</p>
<?php
if($food['status'] == 'Expired' || $food['status'] == 'Biogas Review')
{
?>
<a href="<?php echo $whatsappUrl; ?>" target="_blank">

<button style="
background:#25D366;
color:white;
border:none;
padding:10px 20px;
border-radius:25px;
cursor:pointer;
margin-top:10px;">

📱 Send WhatsApp Request

</button>

</a>
<?php
}
?>    

<?php

if($food['status'] == 'Biogas Collection Accepted')
{

    if($food['accepted_biogas'] == $biogas['center_name'])
    {

?>

<p style="color:green;font-weight:bold;">
Status: Accepted
</p>

<?php

    }
    else
    {

?>

<p style="color:red;font-weight:bold;">
Status: Not Selected
</p>

<?php

    }

}
else
{

?>

<p>
Status:
<?php echo $food['status']; ?>
</p>

<?php

}

?>

</div>

<?php

}

?>

</div>

</body>

</html>

<?php

}
else
{

?>

<!DOCTYPE html>
<html>

<head>

<title>No Biogas Center Found</title>

<style>

body{

    background-image:
    linear-gradient(
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)
    ),
    url("food.jpeg");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    font-family:Arial;
}

.card{

    width:700px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;
}

.card h1{

    color:#ff4d4d;
}

.card p{

    color:white;

    font-size:20px;

    margin-top:20px;
}

</style>

</head>

<body>

<div class="card">

<h1>
 No Nearby Biogas Centers Found
</h1>

<p>
No biogas collection centers are available in this area.
</p>

</div>

</body>

</html>

<?php

}

?>