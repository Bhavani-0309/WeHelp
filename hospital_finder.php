<?php

$location = $_GET['location'] ?? '';

if(empty($location))
{
    die("Location Not Found");
}

$location_url =
"https://nominatim.openstreetmap.org/search?q="
. urlencode($location)
. "&format=jsonv2&limit=1";

$options = [
    "http" => [
        "header" => "User-Agent: WeHelpPlatform"
    ]
];

$context = stream_context_create($options);

$location_response =
file_get_contents(
$location_url,
false,
$context
);

$location_data =
json_decode(
$location_response,
true
);

if(empty($location_data))
{
    die("Location Not Found");
}

$org_lat = $location_data[0]['lat'];
$org_lon = $location_data[0]['lon'];

$hospital_url =
"https://nominatim.openstreetmap.org/search?q=hospital+in+"
. urlencode($location)
. "&format=jsonv2&limit=20";

$hospital_response =
file_get_contents(
$hospital_url,
false,
$context
);

$hospitals =
json_decode(
$hospital_response,
true
);

function distance(
$lat1,
$lon1,
$lat2,
$lon2
)
{
    $earth = 6371;

    $dLat =
    deg2rad($lat2 - $lat1);

    $dLon =
    deg2rad($lon2 - $lon1);

    $a =
    sin($dLat/2) *
    sin($dLat/2)

    +

    cos(deg2rad($lat1))
    *
    cos(deg2rad($lat2))

    *

    sin($dLon/2)
    *
    sin($dLon/2);

    $c =
    2 *
    atan2(
        sqrt($a),
        sqrt(1-$a)
    );

    return $earth * $c;
}

foreach($hospitals as &$hospital)
{
    $hospital['distance'] =
    distance(
        $org_lat,
        $org_lon,
        $hospital['lat'],
        $hospital['lon']
    );
}

usort(
$hospitals,

function($a,$b)
{
    return
    $a['distance']
    <=>
    $b['distance'];
}
);

?>
<!DOCTYPE html>
<html>

<head>
<title>Nearby Hospitals</title>

<style>

body{

    background-image:

    linear-gradient(
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)
    ),

    url("volunteer.jpeg");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    font-family:Arial,sans-serif;

    padding:30px;
}

h1{

    color:#ffb000;

    text-align:center;

    margin-bottom:30px;
}

.card{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:25px;

    margin:20px auto;

    width:80%;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h3{

    color:#ffb000;
}

.card p{

    color:white;

    font-size:17px;
}

.card a{

    color:#ffb000;

    font-weight:bold;

    text-decoration:none;
}

</style>

</head>
<body>

<h1> Nearby Hospitals</h1>

<?php

foreach($hospitals as $hospital)
{
?>

<div class="card">

<h3>Hospital</h3>

<p>

<b>Hospital Address:</b>

<br><br>

<?php
echo $hospital['display_name'];
?>

</p>

<p>

<b>Distance:</b>

<?php
echo round(
$hospital['distance'],
2
);
?>

KM

</p>

<a target="_blank"

href="https://www.google.com/maps?q=<?php
echo $hospital['lat'];
?>,<?php
echo $hospital['lon'];
?>">

View On Map

</a>

</div>

<?php
}
?>

<div style="text-align:center;">

<a href="organization_dashboard.php">

<button style="
background:#b67a00;
color:white;
border:none;
padding:12px 20px;
border-radius:30px;
cursor:pointer;
">

Back To Dashboard

</button>

</a>

</div>
</body>
</html>