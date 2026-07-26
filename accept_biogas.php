<?php

session_start();

include 'db.php';

$id = $_GET['id'];

$biogas_name = $_SESSION['biogas_name'];

$check_sql = "SELECT *
FROM food_donations
WHERE id='$id'";

$check_result = mysqli_query($conn,$check_sql);

$row = mysqli_fetch_assoc($check_result);

if($row['status'] == 'Biogas Collection Accepted')
{
    die("Already accepted by another Biogas Center");
}

$sql = "UPDATE food_donations
SET
status='Biogas Collection Accepted',
accepted_biogas='$biogas_name'
WHERE id='$id'";

mysqli_query($conn,$sql);

/* DONOR PHONE */

$donor_phone = preg_replace('/[^0-9]/', '', $row['phone']);

if(strlen($donor_phone) == 10)
{
    $donor_phone = "91".$donor_phone;
}

/* WHATSAPP MESSAGE */

$message = urlencode(
"✅ Food Donation Accepted

Dear ".$row['donor_name'].",

Good news! Your food donation has been accepted by ".$biogas_name." for biogas processing.

 Food Item: ".$row['food_name']."
 Quantity: ".$row['quantity']."
 Location: ".$row['location']."

Your contribution helps reduce food waste and supports sustainable energy production.

Thank you for being a part of We Help.

 We Help Team"
);
$whatsappUrl =
"https://api.whatsapp.com/send?phone=".$donor_phone."&text=".$message;

echo "
<a id='wa' href='$whatsappUrl' target='_blank'></a>
<script>
document.getElementById('wa').click();
window.location.href='biogas_dashboard.php';
</script>
";

exit();

?>