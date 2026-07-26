<?php

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html>

<head>

<title>AI Analysis Result</title>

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

.container{

    width:800px;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:40px;

    border-radius:20px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h1{

    color:#ff9900;

    font-size:50px;

    margin-bottom:20px;
}

h2{

    color:white;

    margin-top:15px;

    margin-bottom:20px;
}

p{

    color:white;

    font-size:20px;

    margin-bottom:15px;

    line-height:1.6;
}

.btn{

    display:inline-block;

    background:#b67a00;

    color:white;

    text-decoration:none;

    padding:15px 30px;

    border-radius:30px;

    margin-top:20px;

    font-size:18px;

    transition:0.3s;
}

.btn:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<div class="container">

<h1>AI Analysis Result</h1>

<h2>Possibly Expired Food Detected</h2>

<p>

The uploaded food image appears darker than expected.

</p>

<p>

The AI could not confidently verify freshness.

This donation has been forwarded for Biogas Review.

</p>

<a href="biogas_match.php?id=<?php echo $id; ?>" class="btn">

Continue To Biogas Review

</a>

</div>

</body>

</html>