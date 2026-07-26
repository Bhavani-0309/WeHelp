<?php

$location = $_GET['location'] ?? '';

if(empty($location))
{
    die("Location Not Found");
}

/*
GET LATITUDE & LONGITUDE
*/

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

$lat = $location_data[0]['lat'];
$lon = $location_data[0]['lon'];

/*
OVERPASS API
*/

$query = '
[out:json];
(
node["amenity"="social_facility"](around:15000,'.$lat.','.$lon.');
way["amenity"="social_facility"](around:15000,'.$lat.','.$lon.');
relation["amenity"="social_facility"](around:15000,'.$lat.','.$lon.');
);
out center;
';

$overpass_url =
"https://overpass-api.de/api/interpreter";

$postdata =
http_build_query(
[
'data' => $query
]
);

$options = [
'http' => [
'method' => 'POST',
'header' =>
"Content-type: application/x-www-form-urlencoded\r\n"
.
"User-Agent: WeHelpPlatform\r\n",
'content' => $postdata
]
];

$context =
stream_context_create($options);

$response =
file_get_contents(
$overpass_url,
false,
$context
);

$data =
json_decode(
$response,
true
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Nearby Old Age Homes & Shelters</title>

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

    padding:30px;
}

h1{

    text-align:center;

    color:#ffb000;

    margin-bottom:30px;

    font-size:45px;
}

.card{

    width:85%;

    max-width:900px;

    margin:20px auto;

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(6px);

    padding:25px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.card h3{

    color:#ffb000;

    margin-bottom:15px;
}

.card p{

    color:white;

    font-size:18px;

    margin:10px 0;
}

a{

    display:inline-block;

    margin-top:15px;

    background:#b67a00;

    color:white;

    text-decoration:none;

    padding:12px 25px;

    border-radius:30px;

    font-weight:bold;
}

a:hover{

    background:#ff9900;
}

</style>

</head>

<body>

<h1>Nearby Old Age Homes & Shelters</h1>

<?php

if(
isset($data['elements'])
&&
count($data['elements']) > 0
)
{

foreach($data['elements'] as $place)
{

$name =
$place['tags']['name']
??
"Social Facility";

$type =
$place['tags']['social_facility']
??
"Not Specified";

if(isset($place['lat']))
{
    $plat = $place['lat'];
    $plon = $place['lon'];
}
elseif(isset($place['center']))
{
    $plat = $place['center']['lat'];
    $plon = $place['center']['lon'];
}
else
{
    continue;
}

?>

<div class="card">

<h3>
<?php echo $name; ?>
</h3>

<p>

<b>Type:</b>

<?php echo $type; ?>

</p>

<a
target="_blank"
href="https://www.google.com/maps?q=<?php echo $plat; ?>,<?php echo $plon; ?>"
>

View On Map

</a>

</div>

<?php

}

}
else
{

?>

<div class="card">

<h3>
No Old Age Homes / Shelters Found Nearby
</h3>

<p>
No social facilities were found in this area.
</p>

</div>

<?php

}

?>

</body>
</html>