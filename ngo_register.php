<?php

session_start();

include 'db.php';

if(!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] != true)
{
    die("Please verify your email first.");
}

/*
GET FORM DATA
*/

/*
GET FORM DATA
*/

$ngo_name = $_POST['ngo_name'];
$contact_person = $_POST['contact_person'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$password = $_POST['password'];

// Phone validation
if(!preg_match('/^[6-9][0-9]{9}$/', $phone))
{
    die("Phone number must contain exactly 10 digits");
}

// Gmail validation
if(!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email))
{
    die("Enter a valid Gmail address");
}

// Duplicate email
$check_email = mysqli_query($conn,
"SELECT id FROM ngos WHERE email='$email'");

if(mysqli_num_rows($check_email) > 0)
{
    die("Email already registered");
}

// Duplicate phone
$check_phone = mysqli_query($conn,
"SELECT id FROM ngos WHERE phone='$phone'");

if(mysqli_num_rows($check_phone) > 0)
{
    die("Phone number already registered");
}
$ngo_document =
time() . "_" . $_FILES['ngo_document']['name'];

$temp_name =
$_FILES['ngo_document']['tmp_name'];

$target_file =
"ngo_documents/" . $ngo_document;

if(!move_uploaded_file($temp_name,$target_file))
{
    die("Upload Failed");
}

/*
INSERT QUERY
*/

$sql = "INSERT INTO ngos
(
ngo_name,
contact_person,
phone,
email,
address,
ngo_document,
verification_status,
password
)

VALUES

(
'$ngo_name',
'$contact_person',
'$phone',
'$email',
'$address',
'$ngo_document',
'Pending',
'$password'
)";

/*
RUN QUERY
*/

if(mysqli_query($conn, $sql))
{
    mysqli_query($conn,
    "DELETE FROM email_otp
    WHERE email='$email'");
?>

<!DOCTYPE html>
<html>

<head>

<title>Registration Success</title>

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

    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px;
}

.card{

    width:550px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h1{

    color:#00ff66;

    margin-bottom:25px;
}

.card p{

    color:white;

    font-size:18px;

    margin:12px 0;
}

button{

    background:#b67a00;

    color:white;

    padding:15px 25px;

    border:none;

    border-radius:30px;

    cursor:pointer;

    font-size:18px;

    font-weight:bold;
}

button:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="card">

<h1> NGO Registration Successful</h1>

<p style="color:#ffb000;">
Your NGO has been registered successfully.
</p>

<p><b>NGO Name:</b> <?php echo $ngo_name; ?></p>

<p><b>Email:</b> <?php echo $email; ?></p>

<p><b>Phone:</b> <?php echo $phone; ?></p>

<br>

<a href="ngo_login.html">
<p style="color:white;">
Verification Status:
<b style="color:orange;">
Pending Approval
</b>
</p>
<button>

Login Now

</button>

</a>

</div>

</body>

</html>

<?php

}
else
{
    echo "Database Error : " . mysqli_error($conn);
}

?>   