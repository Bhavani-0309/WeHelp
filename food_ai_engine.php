<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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

$food_result = mysqli_query($conn, $food_sql);

$food = mysqli_fetch_assoc($food_result);

$food_location = $food['location'];

$food_condition = $food['food_condition'];

/*
IF FOOD EXPIRED
*/

/*
CHECK DONATION TYPE
*/
/*
CHECK DONATION TYPE
*/

if($food['donation_type'] == "Clothes")
{
    mysqli_query($conn,
    "UPDATE food_donations
    SET status='AI Verified'
    WHERE id='$food_id'");

    header("Location: smart_match.php?id=$food_id");
    exit();
}

/*
FOOD LOGIC
*/

/*
NO AI IMAGE VERIFICATION
DIRECT NGO MATCHING
*/

mysqli_query($conn,
"UPDATE food_donations
SET status='Pending NGO Review'
WHERE id='$food_id'");

header("Location: smart_match.php?id=$food_id");
exit();




?>