<?php

include 'db.php';

/*
GET FOOD ID
*/

$food_id = $_GET['id'];

/*
GET FOOD DETAILS
*/

$food_sql = "SELECT * FROM food_donations
WHERE id='$food_id'";

$food_result = mysqli_query($conn,$food_sql);

$food = mysqli_fetch_assoc($food_result);

$food_location = $food['location'];

$food_condition = $food['food_condition'];

?>

<!DOCTYPE html>
<html>

<head>

<title>AI Food Matching</title>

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

    width:700px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h1{
    margin-bottom:20px;
}

h2,h3,p{
    color:white;
    margin:12px 0;
}

.success{
    color:#00ff66;
}

.warning{
    color:#ffb000;
}

.error{
    color:#ff4d4d;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:15px 25px;

    border-radius:30px;

    cursor:pointer;

    font-size:18px;

    margin-top:20px;
}

button:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="card">

<?php

/*
EXPIRED FOOD
*/

if($food_condition == "Expired")
{

?>

<h1 class="error">
♻️ Food Sent To Biogas Center
</h1>

<p>
This food is expired and cannot be distributed.
</p>

<a href="biogas_match.php?id=<?php echo $food_id; ?>">

<button>
View Biogas Centers
</button>

</a>

<?php

}
else
{

/*
FIND NGO
*/

$ngo_sql = "SELECT * FROM ngos
WHERE address LIKE '%$food_location%'
LIMIT 1";

$ngo_result = mysqli_query($conn,$ngo_sql);

/*
NGO FOUND
*/

if(mysqli_num_rows($ngo_result) > 0)
{

$ngo = mysqli_fetch_assoc($ngo_result);

?>

<h1 class="success">
 Nearest NGO Matched Successfully
</h1>

<h2>
 NGO Name:
<?php echo $ngo['ngo_name']; ?>
</h2>

<h3>
 Contact:
<?php echo $ngo['phone']; ?>
</h3>

<h3>
 Address:
<?php echo $ngo['address']; ?>
</h3>

<br>

<a href="smart_match.php?id=<?php echo $food_id; ?>">

<button>
View Matching Details
</button>

</a>

<?php

}
else
{

?>

<h1 class="warning">
 No Nearby NGO Found
</h1>

<h2>
Redirecting To Biogas Centers
</h2>

<br>

<a href="biogas_match.php?id=<?php echo $food_id; ?>">

<button>
Find Biogas Centers
</button>

</a>

<?php

}

}

?>

</div>

</body>

</html>
