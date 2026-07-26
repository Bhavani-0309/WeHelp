<?php

include 'db.php';

/*
GET DATA
*/

$center_name = $_POST['center_name'];

$phone = $_POST['phone'];

$email = $_POST['email'];

$location = $_POST['location'];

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
"SELECT id FROM biogas_centers WHERE email='$email'");

if(mysqli_num_rows($check_email) > 0)
{
    die("Email already registered");
}

// Duplicate phone
$check_phone = mysqli_query($conn,
"SELECT id FROM biogas_centers WHERE phone='$phone'");

if(mysqli_num_rows($check_phone) > 0)
{
    die("Phone number already registered");
}
/*
INSERT QUERY
*/

$sql = "INSERT INTO biogas_centers
(
center_name,
phone,
email,
location,
password
)

VALUES

(
'$center_name',
'$phone',
'$email',
'$location',
'$password'
)";

/*
RUN QUERY
*/

if(mysqli_query($conn, $sql))
{

?>

<!DOCTYPE html>
<html>

<head>

<title>Success</title>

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

    margin-bottom:20px;
}

.card h2{

    color:#ffb000;

    margin-bottom:15px;
}

.card p{

    color:white;

    font-size:18px;

    margin:12px 0;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:15px 25px;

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

<h1 style="color:green;">
Biogas Center Registered Successfully
</h1>

<h2>
<?php echo $center_name; ?>
</h2>

<p>
Location:
<?php echo $location; ?>
</p>
<br><br>

<a href="biogas_login.html">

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
    echo mysqli_error($conn);
}

?>