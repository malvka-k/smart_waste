<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || 
   !in_array($_SESSION['role'], ['admin','district_admin'])){
    header("Location: login.php");
    exit();
}

// ✅ FIX 1: check id properly
if(!isset($_GET['id'])){
    die("Invalid request");
}

$id = $_GET['id'];

// ✅ FIX 2: fetch complaint safely
if($_SESSION['role'] == 'district_admin'){
    $district = $_SESSION['district'];
    $result = $conn->query("SELECT * FROM complaints WHERE id='$id' AND district='$district'");
} else {
    $result = $conn->query("SELECT * FROM complaints WHERE id='$id'");
}

if(!$result || $result->num_rows == 0){
    die("Invalid complaint");
}

$data = $result->fetch_assoc();

// ✅ FIX 3: default lat/lon if empty
$lat = !empty($data['lattitude']) ? $data['lattitude'] : 11.2588;
$lon = !empty($data['longitude']) ? $data['longitude'] : 75.7804;
?>

<!DOCTYPE html>
<html>
<head>
<title>View Complaint Location</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{ margin:0; }
#map{ height:80vh; width:100%; }
</style>
</head>

<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <div style="padding:10px;">
    <button onclick="history.back()" class="btn btn-secondary">
        ⬅ Back
    </button>
</div>
    <div style="padding:15px; background:#f4f6f8; font-family:Arial;">
    <h3 style="color:#198754;">📍 Complaint Location Details</h3>

    <p><b>Complaint ID:</b> SWD<?php echo $data['id']; ?></p>
    <p><b>Issue:</b> <?php echo htmlspecialchars($data['issue_type']); ?></p>
    <p><b>Status:</b> <?php echo htmlspecialchars($data['status']); ?></p>

    <p><b>Location:</b> 
        <?php 
        if(!empty($data['location'])){
            echo htmlspecialchars($data['location']);
        } else {
            echo "Location not available";
        }
        ?>
    </p>
    <a target="_blank"
href="https://www.google.com/maps?q=<?php echo $lat; ?>,<?php echo $lon; ?>"
class="btn btn-primary btn-sm">
📍 Open in Google Maps
</a>

    <p><b>District:</b> <?php echo htmlspecialchars($data['district']); ?></p>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// ✅ FIX 4: ensure numbers
let lat = parseFloat("<?php echo $lat; ?>");
let lon = parseFloat("<?php echo $lon; ?>");

// fallback if invalid
if(isNaN(lat) || isNaN(lon)){
    lat = 11.2588;
    lon = 75.7804;
}

let map = L.map('map').setView([lat, lon], 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

let marker = L.marker([lat, lon]).addTo(map);

// ✅ FIX 5: safe popup (no JS break)
marker.bindPopup(`
    <b>Complaint ID:</b> SWD<?php echo $data['id']; ?><br>
    <b>Issue:</b> <?php echo htmlspecialchars($data['issue_type']); ?><br>
    <b>Status:</b> <?php echo htmlspecialchars($data['status']); ?><br>
    <b>Location:</b> <?php echo htmlspecialchars($data['location']); ?>
`).openPopup();

</script>

</body>
</html>