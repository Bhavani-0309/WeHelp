<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

/*
GET FORM DATA
*/

$donor_name = $_POST['donor_name'];
$phone = $_POST['phone'];

$donation_type = $_POST['donation_type'];

$food_name = $_POST['food_name'] ?? '';
$food_condition = $_POST['food_condition'] ?? '';

$clothes_type = $_POST['clothes_type'] ?? '';
$clothes_item = $_POST['clothes_item'] ?? '';
$size_category = $_POST['size_category'] ?? '';

if($donation_type=="Food")
{
    $quantity = $_POST['food_quantity'];
}
else
{
    $quantity = $_POST['clothes_quantity'];
}
$location = $_POST['location'];
$pickup_date = $_POST['pickup_date'] ?? '';
$onesignal_id = $_POST['onesignal_id'] ?? '';

$available_from =
($_POST['from_hour'] ?? '') . ":" .
($_POST['from_minute'] ?? '') . " " .
($_POST['from_ampm'] ?? '');

$available_to =
($_POST['to_hour'] ?? '') . ":" .
($_POST['to_minute'] ?? '') . " " .
($_POST['to_ampm'] ?? '');
/*
IMAGE UPLOAD
*/

if($donation_type == "Clothes")
{
    $image_name = $_FILES['food_image']['name'];

    $temp_name = $_FILES['food_image']['tmp_name'];

    $folder = "uploads/" . $image_name;

    move_uploaded_file($temp_name, $folder);
}
else
{
    $image_name = "";
}

/*
STATUS
*/

if($donation_type == "Clothes")
{
    $status = "Pending NGO Review";
}
else
{
    $status = "Pending";
}

// Phone validation
if(!preg_match('/^[6-9][0-9]{9}$/', $phone))
{
    die("Phone number must contain exactly 10 digits");
}

// Duplicate phone
$check_phone = mysqli_query($conn,
"SELECT id FROM food_donations WHERE phone='$phone'");

if(mysqli_num_rows($check_phone) > 0)
{
    die("Phone number already registered");
}
/*
INSERT QUERY
*/

$sql = "INSERT INTO food_donations
(
donor_name,
phone,
donation_type,
food_name,
food_condition,
clothes_type,
clothes_item,
size_category,
quantity,
location,
pickup_date,
available_from,
available_to,
food_image,
status,
onesignal_id
)

VALUES

(
'$donor_name',
'$phone',
'$donation_type',
'$food_name',
'$food_condition',
'$clothes_type',
'$clothes_item',
'$size_category',
'$quantity',
'$location',
'$pickup_date',
'$available_from',
'$available_to',
'$image_name',
'$status',
'$onesignal_id'
)";
/*
RUN QUERY
*/

if(mysqli_query($conn, $sql))
{

    /*
    GET LAST INSERTED FOOD ID
    */

    $food_id = mysqli_insert_id($conn);

if($food_condition == "Expired")
{
    mysqli_query($conn,
    "UPDATE food_donations
    SET status='Biogas Review'
    WHERE id='$food_id'");

    header("Location: biogas_match.php?id=$food_id");
    exit();
}
else
{
    header("Location: smart_match.php?id=$food_id");
    exit();
}

}
else
{
    echo "Database Error : " . mysqli_error($conn);
}

?>