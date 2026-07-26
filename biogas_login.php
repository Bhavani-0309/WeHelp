<?php

include 'db.php';

/*
GET LOGIN DATA
*/

$email = $_POST['email'];

$password = $_POST['password'];

/*
CHECK CENTER
*/

$sql = "SELECT * FROM biogas_centers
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
    $_SESSION['biogas_name'] = $row['center_name'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Biogas Dashboard</title>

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

    margin:15px 0;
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

<h1 style="color:green;">
Login Successful
</h1>

<h2>
Welcome
<?php echo $row['center_name']; ?>
</h2>

<p>
You can now receive food waste requests.
</p>
<br><br>

<a href="biogas_dashboard.php">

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