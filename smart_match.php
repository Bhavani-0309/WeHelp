<?php

include 'db.php';

$food_id = $_GET['id'];

$food_sql = "SELECT * FROM food_donations
WHERE id='$food_id'";

$food_result = mysqli_query($conn, $food_sql);

$food = mysqli_fetch_assoc($food_result);

$food_location = $food['location'];
$volunteer_sql = "SELECT * FROM volunteers
WHERE LOWER(TRIM(location))
=
LOWER(TRIM('$food_location'))";

$volunteer_result = mysqli_query($conn,$volunteer_sql);

$ngo_sql = "SELECT * FROM ngos
WHERE LOWER(TRIM(address))
=
LOWER(TRIM('$food_location'))";

$ngo_result = mysqli_query($conn, $ngo_sql);

if(mysqli_num_rows($ngo_result) > 0)
{
  
    if(
    $food['status'] == "Pending"
)
{
    $update_sql = "UPDATE food_donations
    SET status='Matched With NGO'
    WHERE id='$food_id'";

    mysqli_query($conn, $update_sql);
}
    $food_result = mysqli_query(
        $conn,
        "SELECT * FROM food_donations WHERE id='$food_id'"
    );

    $food = mysqli_fetch_assoc($food_result);

?>

<!DOCTYPE html>
<html>

<head>

<title>NGO Matching</title>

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

    margin:30px auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:30px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h1{

    text-align:center;

    margin-bottom:25px;
}

.ngo-box{

    background:rgba(255,255,255,0.10);

    padding:20px;

    margin:20px 0;

    border-radius:15px;

    border:1px solid rgba(255,255,255,0.2);
}

.ngo-box h2{

    color:#ffb000;

    margin-bottom:15px;
}

.ngo-box p{

    color:white;

    font-size:17px;

    margin:8px 0;
}

button{

    background:#b67a00;

    color:white;

    padding:12px 25px;

    border:none;

    border-radius:30px;

    cursor:pointer;

    font-size:16px;
}

button:hover{

    background:#ff9900;
}

.available{

    color:#00ff66;

    font-weight:bold;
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

    color:#ffb000;

    font-weight:bold;
}

</style>

<meta http-equiv="refresh" content="60">

</head>

<body>

<div class="card">

<h1 style="color:green;">
Nearby NGOs Found  
</h1>
    

<?php

while($ngo = mysqli_fetch_assoc($ngo_result))
{

?>

<div class="ngo-box">

<h2>
<?php echo $ngo['ngo_name']; ?>
</h2>

<p>
Phone:
<?php echo $ngo['phone']; ?>
</p>

<p>
Location:
<?php echo $ngo['address']; ?>
</p>

<?php

$ngo_phone = preg_replace('/[^0-9]/', '', $ngo['phone']);

if(strlen($ngo_phone) == 10)
{
    $ngo_phone = "91".$ngo_phone;
}

if($food['donation_type'] == 'Food')
{
    $message = urlencode(
"🍱 New Food Donation Available

Donor Name: ".$food['donor_name']."

Food Name: ".$food['food_name']."

Quantity: ".$food['quantity']."

Location: ".$food['location']."

Please login to We Help and accept this food donation request."
    );
}
else
{
    $message = urlencode(
"👕 New Clothes Donation Available

Donor Name: ".$food['donor_name']."

Clothes Type: ".$food['clothes_type']."

Size Category: ".$food['size_category']."

Quantity: ".$food['quantity']."

Location: ".$food['location']."

Please login to We Help and accept this clothes donation request."
    );
}

$whatsappUrl =
"https://wa.me/".$ngo_phone."?text=".$message;

?>

<br>

<a href="<?php echo $whatsappUrl; ?>"
target="_blank"
onclick="showSuccess(<?php echo $ngo['id']; ?>)">

<button id="btn<?php echo $ngo['id']; ?>"
style="
background:#25D366;
color:white;
padding:10px 20px;
border:none;
border-radius:25px;
cursor:pointer;">

📱 Send WhatsApp Request

</button>

</a>

<span id="msg<?php echo $ngo['id']; ?>"
style="
display:none;
color:#00ff66;
font-weight:bold;
margin-left:10px;">

✅ Message Sent Successfully

</span>
    




<?php

if(
!empty($food['accepted_ngo']) &&
$food['accepted_ngo'] == $ngo['ngo_name']
)
{
?>

<p class="accepted">
✅ Accepted
</p>

<?php
}
elseif(!empty($food['accepted_ngo']))
{
?>

<p class="rejected">
❌ Not Selected
</p>

<?php
}
else
{
?>

<p class="pending">
Waiting For NGO Acceptance
</p>

<?php
}

?>



</div>

<?php

}

?>
<h1 style="color:blue;">
Nearby Volunteers Available
</h1>

<?php

if(mysqli_num_rows($volunteer_result) > 0)
{

while($volunteer = mysqli_fetch_assoc($volunteer_result))
{

?>

<div class="ngo-box">

<h2>
<?php echo $volunteer['name']; ?>
</h2>

<p>
Phone:
<?php echo $volunteer['phone']; ?>
</p>

<p>
Location:
<?php echo $volunteer['location']; ?>
</p>

<p>
Vehicle:
<?php echo $volunteer['vehicle_type']; ?>
</p>
<p>
Available From:
<?php echo $volunteer['available_from']; ?>
</p>

<p>
Available To:
<?php echo $volunteer['available_to']; ?>
</p>
<?php

$vol_phone = preg_replace('/[^0-9]/', '', $volunteer['phone']);

if(strlen($vol_phone) == 10)
{
    $vol_phone = "91".$vol_phone;
}

if($food['donation_type'] == 'Food')
{
    $vol_message = urlencode(
"🍱 Food Donation Pickup Required

Donor Name: ".$food['donor_name']."

Food Name: ".$food['food_name']."

Quantity: ".$food['quantity']."

Location: ".$food['location']."

Please volunteer for food pickup and delivery through We Help."
    );
}
else
{
    $vol_message = urlencode(
"👕 Clothes Donation Pickup Required

Donor Name: ".$food['donor_name']."

Clothes Type: ".$food['clothes_type']."

Size Category: ".$food['size_category']."

Quantity: ".$food['quantity']."

Location: ".$food['location']."

Please volunteer for clothes pickup and delivery through We Help."
    );
}

$vol_whatsapp =
"https://wa.me/".$vol_phone."?text=".$vol_message;

?>

<br>

<a href="<?php echo $vol_whatsapp; ?>"
target="_blank"
onclick="showVolunteerSuccess(<?php echo $volunteer['id']; ?>)">

<button id="volbtn<?php echo $volunteer['id']; ?>"
style="
background:#25D366;
color:white;
padding:10px 20px;
border:none;
border-radius:25px;
cursor:pointer;">

📱 Send Volunteer Request

</button>

</a>

<span id="volmsg<?php echo $volunteer['id']; ?>"
style="
display:none;
color:#00ff66;
font-weight:bold;
margin-left:15px;">

✅ Message Sent Successfully

</span>

<br><br>   
<?php

if(
!empty($food['assigned_volunteer']) &&
trim(strtolower($food['assigned_volunteer']))
==
trim(strtolower($volunteer['name']))
)
{
?>

<p class="accepted">
✅ Assigned Volunteer
</p>

<?php
}
elseif(!empty($food['assigned_volunteer']))
{
?>

<p class="rejected">
❌ Not Assigned
</p>

<?php
}
else
{
?>

<p class="available">
Available
</p>

<?php
}

?>

</div>

<?php

}

}
else
{

?>

<p style="color:red;">
No Volunteers Available Nearby
</p>

<?php

}

?>
<?php

$status_sql = "SELECT status
FROM food_donations
WHERE id='$food_id'";

$status_result = mysqli_query($conn,$status_sql);

$status_row = mysqli_fetch_assoc($status_result);

?>




</div>
  
    <script>

var foodId = <?php echo $food_id; ?>;

</script>
   <script>

var foodId = <?php echo $food_id; ?>;

function showSuccess(id)
{
    localStorage.setItem("ngo_"+foodId+"_"+id,"sent");

    document.getElementById("btn"+id).style.display="none";
    document.getElementById("msg"+id).style.display="inline";
}

function showVolunteerSuccess(id)
{
    localStorage.setItem("vol_"+foodId+"_"+id,"sent");

    document.getElementById("volbtn"+id).style.display="none";
    document.getElementById("volmsg"+id).style.display="inline";
}

window.onload=function()
{
    var ngoButtons=document.querySelectorAll("[id^='btn']");

    ngoButtons.forEach(function(btn){

        var id=btn.id.replace("btn","");

        if(localStorage.getItem("ngo_"+foodId+"_"+id)=="sent")
        {
            btn.style.display="none";
            document.getElementById("msg"+id).style.display="inline";
        }

    });

    var volButtons=document.querySelectorAll("[id^='volbtn']");

    volButtons.forEach(function(btn){

        var id=btn.id.replace("volbtn","");

        if(localStorage.getItem("vol_"+foodId+"_"+id)=="sent")
        {
            btn.style.display="none";
            document.getElementById("volmsg"+id).style.display="inline";
        }

    });

}

</script>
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

<title>No NGO Found</title>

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
    background-repeat:no-repeat;
    background-attachment:fixed;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    font-family:Arial,sans-serif;
}

.card{

    width:700px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h1{

    color:#ff4d4d;

    margin-bottom:20px;
}

p{

    color:white;

    font-size:18px;

    margin-bottom:20px;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:15px 25px;

    border-radius:30px;

    cursor:pointer;

    font-size:18px;
}

button:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="card">

<h1>
 No Nearby NGOs Available
</h1>

<p>
Click below to find nearby Old Age Homes and Shelters.
</p>

<a href="oldage_shelter.php?location=<?php echo urlencode($food_location); ?>">

<button>
Find Nearby Old Age Homes & Shelters
</button>

</a>

</div>
 

</body>

</html>

<?php
}
?>   