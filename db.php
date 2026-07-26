<?php

$conn = mysqli_connect(
"sql308.infinityfree.com",
"if0_42074976",
"wehelp2026",
"if0_42074976_wehelp"
);

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

?>