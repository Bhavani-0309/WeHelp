```php
<?php

session_start();

include 'db.php';

$school_id = $_SESSION['school_id'];

?>

<!DOCTYPE html>
<html>

<head>

<title>School Dashboard</title>

<link rel="stylesheet" href="style_trainer.css">

<style>

body{

    display:block !important;

    padding:30px;
}

.dashboard-header{

    text-align:center;

    margin-bottom:40px;
}

.dashboard-header h1{

    color:#ffb000;

    font-size:55px;

    margin-bottom:10px;
}

.dashboard-header p{

    color:white;

    font-size:20px;
}

.card{

    width:700px;

    margin:auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:35px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h2{

    color:white;

    text-align:center;

    margin-bottom:25px;
}

label{

    color:white;

    font-size:18px;

    font-weight:bold;
}

input{

    width:100%;

    padding:12px;

    margin-top:10px;

    margin-bottom:20px;

    border:none;

    border-radius:5px;
}

button{

    width:100%;

    padding:15px;

    background:#b67a00;

    color:white;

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

<div class="dashboard-header">

<h1>
🏫 School Dashboard
</h1>

<p>
Find and request qualified trainers automatically
</p>

</div>

<div class="card">

<h2>
🤖 AI Trainer Matching
</h2>

<form action="match_and_send.php"
method="POST">

<label>
Number of Trainers Needed:
</label>

<input
type="number"
name="trainers_needed"
min="1"
required>

<button type="submit">

Find Trainers Automatically (AI)

</button>

</form>

</div>

</body>
</html>
```