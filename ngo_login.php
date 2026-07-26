<?php

include 'db.php';

/*
GET LOGIN DATA
*/

$email = $_POST['email'];

$password = $_POST['password'];

/*
CHECK NGO
*/

$sql = "SELECT * FROM ngos
WHERE email='$email'
AND password='$password'";


$result = mysqli_query($conn, $sql);

/*
LOGIN CHECK
*/

if(mysqli_num_rows($result) > 0)
{

    session_start();

    $row = mysqli_fetch_assoc($result);

    $_SESSION['ngo_name'] = $row['ngo_name'];
    $_SESSION['ngo_address'] = $row['address'];


?>

<!DOCTYPE html>
<html>

<head>

<title>NGO Dashboard</title>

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

h1{
    color:#00ff66;
    margin-bottom:20px;
}

h2{
    color:#ffb000;
    margin-bottom:15px;
}

p{
    color:white;
    font-size:18px;
}

button{

    background:#b67a00;

    color:white;

    padding:15px 25px;

    border:none;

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

<h1> NGO Login Successful</h1>



<h2>
Welcome
<?php echo $row['ngo_name']; ?>
</h2>

<p>
You can now view food donation requests.
</p>

<br>

<a href="ngo_dashboard.php">

<button>

Open Dashboard

</button>

</a>

</div>

</body>

</html>

<?php

}
else
{
    echo "<h2 style='color:red; text-align:center;'>
    Invalid Email or Password
    </h2>";
}

?>