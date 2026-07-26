<?php

include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];

$sql = "INSERT INTO feedback
(
name,
email,
rating,
feedback
)

VALUES

(
'$name',
'$email',
'$rating',
'$feedback'
)";

if(mysqli_query($conn,$sql))
{
?>

<!DOCTYPE html>
<html>

<head>

<title>Feedback Submitted</title>

<style>

body{

    background-image:
    linear-gradient(
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)
    ),
    url("feedback_help.jpeg");

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    height:100vh;

    font-family:Arial;
}

.card{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    color:white;
}

button{

    background:#b67a00;

    color:white;

    border:none;

    padding:12px 25px;

    border-radius:30px;

    cursor:pointer;
}

</style>

</head>

<body>

<div class="card">

<h1>
✅ Feedback Submitted Successfully
</h1>

<p>
Thank you for your valuable feedback.
</p>

<br>

<a href="index.html">

<button>
Back To Home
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