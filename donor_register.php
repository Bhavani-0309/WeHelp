<?php

include 'db.php';

/*
GET FORM DATA
*/

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$password = $_POST['password'];

/*
INSERT QUERY
*/

$sql = "INSERT INTO donors
(
name,
phone,
email,
address,
password
)

VALUES

(
'$name',
'$phone',
'$email',
'$address',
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

<title>Registration Success</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    text-align:center;
    padding:40px;
}

.card{
    background:white;
    width:450px;
    margin:auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

button{
    background:green;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:18px;
}

button:hover{
    background:darkgreen;
}

</style>

</head>

<body>

<div class="card">

<h1>✅ Registration Successful</h1>

<p><b>Name:</b> <?php echo $name; ?></p>

<p><b>Email:</b> <?php echo $email; ?></p>

<p><b>Phone:</b> <?php echo $phone; ?></p>

<br>

<a href="donor_login.html">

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