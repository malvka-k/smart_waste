<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";
include "send_mail.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$success = "";

if(isset($_POST['submit'])){

    $priority = $_POST['priority'] ?? 'Medium';
    if($priority == "High"){
    $resolution_days = 1;
} elseif($priority == "Medium"){
    $resolution_days = 3;
} else {
    $resolution_days = 5;
}
$deadline_date = date('Y-m-d H:i:s', strtotime("+$resolution_days days"));

    $user_id = $_SESSION['user_id'];
   $issue_type = htmlspecialchars($_POST['issue_type'] ?? '');
$district = htmlspecialchars($_POST['district'] ?? '');
$local_body_type = htmlspecialchars($_POST['local_body_type'] ?? '');
$local_body_name = htmlspecialchars($_POST['local_body_name'] ?? '');
$location = htmlspecialchars($_POST['location'] ?? '');
$description = htmlspecialchars($_POST['description'] ?? '');

    $lat = isset($_POST['lat']) && $_POST['lat'] !== '' ? (float)$_POST['lat'] : 0.0;
    $lon = isset($_POST['lon']) && $_POST['lon'] !== '' ? (float)$_POST['lon'] : 0.0;

    // ❌ Location check
    if(empty($_POST['lat']) || empty($_POST['lon'])){

        $success = "<span style='color:red'>❌ Please select your location on the map!</span>";

    } else {

        // 📸 Image upload
        $image = '';

if(!empty($_FILES['image']['name'])){
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if(in_array($ext, $allowed)){
        $image = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image);
    } else {
        $success = "❌ Only JPG, PNG, GIF allowed!";
    }
}

        // ✅ SQL
        $current_time = date('Y-m-d H:i:s');
        
        $stmt = $conn->prepare("INSERT INTO complaints 
(user_id, issue_type, district, local_body_type, local_body_name, location, lattitude, longitude, description, image, priority, resolution_days,deadline_date, status, date_reported)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?, 'Pending', NOW())");

$stmt->bind_param(
    "isssssddsssis",
    $user_id,
    $issue_type,
    $district,
    $local_body_type,
    $local_body_name,
    $location,
    $lat,
    $lon,
    $description,
    $image,
    $priority,
    $resolution_days,
    $deadline_date
);
        // 🚀 Execute
       if($stmt->execute()){

            $complaint_id = $conn->insert_id;

            $result = $conn->query("SELECT email FROM users WHERE id='$user_id'");
            $row = $result->fetch_assoc();
            $user_email = $row['email'];

            // ⚠️ YOUR EMAIL MESSAGE (unchanged)
            $message = "
            <p>Dear Citizen,</p>
            <p>Thank you for reporting the waste issue. Your complaint has been successfully registered with the following details:</p>
            <ul>
                <li><strong>Complaint ID:</strong> SWD$complaint_id</li>
                <li><strong>Status:</strong> Pending</li>
                <li><strong>District:</strong> $district</li>
                <li><strong>Local Body Type:</strong> $local_body_type</li>
                <li><strong>Local Body Name:</strong> $local_body_name</li>
                <li><strong>Issue Type:</strong> $issue_type</li>
                <li><strong>Description:</strong> $description</li>
            </ul>
            <p>Our <strong>$local_body_name</strong> team will review the issue and take action soon. 🌿</p>
            <p>We will keep you updated on the progress. Thank you for helping us keep our area clean!</p>
            <p>Regards,<br>
            $local_body_name Waste Management Department<br>
            Smart Waste Portal</p>
            ";

            try {
                $mailSent = sendMail($user_email, "Complaint Registered - SWD$complaint_id", $message);

                if($mailSent){
                    $success = "Complaint submitted! ID: SWD$complaint_id. ✅ Email sent.";
                } else {
                    $success = "Complaint submitted! ID: SWD$complaint_id. ❌ Email failed.";
                }

            } catch(Exception $e){
                $success = "Complaint submitted! ID: SWD$complaint_id. ❌ Email error: ".$e->getMessage();
            }

        } else {
            $success = "❌ SQL ERROR: " . $conn->error;
        }
    }
}
?>
    
    

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Report Waste Issue</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(rgba(2, 18, 11, 0.5), rgba(6, 13, 18, 0.5)),
                url('images/complaint.jpg') no-repeat center;
    background-size:cover;
    min-height:100vh;
    display:flex;
}

/* LEFT FORM */
.left{
    width:35%;
    padding:30px;
    color:white;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border-radius:20px;
    margin:20px;
    position:relative;
}

/* TOP NAV */
.top-nav{
    display:flex;
    gap:10px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.nav-link{
    padding:8px 12px;
    border-radius:8px;
    background:#f59e0b;
    color:white;
    text-decoration:none;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.nav-link:hover{
    background:#d97706;
}

/* Back button */
.back-btn{
    padding:8px 12px;
    border-radius:8px;
    background:#22c55e;
    color:white;
    border:none;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.back-btn:hover{
    background:#16a34a;
}

/* RIGHT MAP */
.right{
    width:60%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:20px;
}

/* MAP BOX */
.map-box{
    width:100%;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding:15px;
    border-radius:20px;
}

/* MAP */
#map{
    height:250px;
    width:100%;
    border-radius:15px;
    margin-top:10px;
}

/* INPUTS & SELECT */
input, select, textarea{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:none;
    border-radius:10px;
    background: rgba(255,255,255,0.25);
    color:#004d00; /* dark green text for readability */
    backdrop-filter: blur(5px);
}

/* Placeholder text color */
::placeholder{
    color: #e0f2e9;
}

/* Select dropdown options */
select option{
    color: #004d00; /* dark green options */
}

/* BUTTONS */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#22c55e;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition: 0.3s;
}

button:hover{
    background:#16a34a;
}

/* STATUS */
#locStatus{
    color:#22c55e;
    font-size:14px;
}

/* SUCCESS */
.success{
    color:#90ee90;
}

/* IMAGE PREVIEW */
#imgPreview{
    width:100px;
    border-radius:10px;
    margin-bottom:12px;
    display:none;
}
</style>

</head>

<body>

<!-- LEFT SIDE -->
<div class="left">

<div class="top-nav">
    <button class="back-btn" onclick="window.history.back()">← Back</button>
    <a href="my_complaints.php" class="nav-link">📝 View My Complaints</a>
    <a href="logout.php" class="nav-link">🔒 Logout</a>
</div>

<h2>🌿 Report Waste Issue</h2>

<?php if($success != ""){ ?>
<p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<select name="issue_type" required>
<option value="">Select Issue Type</option>
<option value="Garbage">🗑 Garbage</option>
<option value="Drainage">🚰 Drainage</option>
<option value="Waterlogging">🌧 Waterlogging</option>
</select>

<textarea name="description" placeholder="📝 Describe issue..." required></textarea>

<!-- DISTRICT -->
<select name="district" id="district" required>
    <option value="">Select District</option>
    <option value="Kasaragod">Kasaragod</option>
    <option value="Kannur">Kannur</option>
    <option value="Kozhikode">Kozhikode</option>
    <option value="Wayanad">Wayanad</option>
    <option value="Malappuram">Malappuram</option>
    <option value="Palakkad">Palakkad</option>
    <option value="Thrissur">Thrissur</option>
    <option value="Ernakulam">Ernakulam</option>
    <option value="Idukki">Idukki</option>
    <option value="Kottayam">Kottayam</option>
    <option value="Alappuzha">Alappuzha</option>
    <option value="Pathanamthitta">Pathanamthitta</option>
    <option value="Kollam">Kollam</option>
    <option value="Thiruvananthapuram">Thiruvananthapuram</option>
</select>

<!-- LOCAL BODY TYPE -->
<select name="local_body_type" id="local_body_type" required>
    <option value="">Select Local Body Type</option>
    <option value="Municipality">Municipality</option>
    <option value="Panchayath">Panchayath</option>
    <option value="Corporation">Corporation</option>
</select>

<!-- LOCAL BODY NAME -->
<select name="local_body_name" id="local_body_name" required>
    <option value="">Select Local Body Name</option>
</select>

<div style="display:flex; gap:10px; align-items:center;">
    <input type="file" name="image" id="imageInput" accept="image/*" style="flex:1;">
    <img id="imgPreview" src="#" alt="Your uploaded image">
</div>
<input type="text" id="location" name="location" placeholder="📍 Location" required>

<input type="hidden" name="lat" id="lat" value="0.0">
<input type="hidden" name="lon" id="lon" value="0.0">

<select name="priority" required>
    <option value="">Select Priority</option>
    <option value="Low">🟢 Low</option>
    <option value="Medium">🟡 Medium</option>
    <option value="High">🔴 High</option>
</select>
<p id="daysText" style="color:yellow; font-weight:bold;"></p>

<button type="submit" name="submit">🚀 Submit Complaint</button>

</form>

</div>

<!-- RIGHT SIDE -->
<div class="right">

<div class="map-box">



<button type="button" onclick="getLocation()">📡 Use Current Location</button>

<p id="locStatus"></p>
<p style="color:yellow;">
📍 If location is not exact, please drag the marker to correct place.
</p>


<div id="map"></div>

</div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
// IMAGE PREVIEW
document.getElementById('imageInput').addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.getElementById('imgPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// DYNAMIC LOCAL BODY NAMES FOR ALL KERALA DISTRICTS
const localBodies = {
    "Kasaragod": {
        "Municipality": ["Kasaragod Municipality", "Kanhangad Municipality", "Nileshwar Municipality"],
        "Panchayath": ["Ajanur","Badiyadka Panchayath","Balal Panchayath","Bedadka Panchayath","Bellor Panchayath","Chemnad Panchayath","Chengala Panchayath","Cheruvathur Panchayath","Delampady Panchayath",
        "East Eleri Panchayath","Enmakaje Panchayath","Kallar Panchayath","Karadka Panchayath","Kayyur-Cheemeni Panchayath","Kinanoor Panchayath","Kodom-Belur Panchayath",
         "Kumbadje Panchayath","Kumbala Panchayath","Kuttikkol Panchayath","Madur Panchayath","Manjeswaram Panchayath","Mangalpady Panchayath","Meenja Panchayath",
            "Padne Panchayath",
            "Panathady Panchayath",
            "Paivalige Panchayath",
            "Pilicode Panchayath",
            "Puthige Panchayath",
            "Pullur Periya Panchayath",
            "Thrikaripur Panchayath",
            "Udma Panchayath",
            "Valiyaparamba Panchayath",
            "Vorkady Panchayath",
            "West Eleri Panchayath",
            "Kodom Belur Panchayath",
            "Mogral Puthur Panchayath"],
        "Corporation": []
    },
    "Kannur": {
        "Municipality": ["Kannur Municipality","Thalassery Municipality","Payyannur Municipality","Thaliparamba Municipality",
        "Taliparamba Municipality",
        "Mattannur Municipality",
        "Iritty Municipality",
        "Kuthuparamba Municipality",
        "Chokli Municipality"],
        "Panchayath": ["Ayyankunnu Panchayath",
        "Chalil Panchayath",
        "Chandragiri Panchayath",
        "Chengal Panchayath",
        "Chokli Panchayath",
        "Dharmadom Panchayath",
        "Eruvessi Panchayath",
        "Iritty Panchayath",
        "Kadambur Panchayath",
        "Kalliasseri Panchayath",
        "Kanhirode Panchayath",
        "Karivellur Panchayath",
        "Karthikappally Panchayath",
        "Kottayam Panchayath",
        "Kottiyoor Panchayath",
        "Kuthuparamba Panchayath",
        "Madayi Panchayath",
        "Mattannur Panchayath",
        "Muzhakkunnu Panchayath",
        "Naduvil Panchayath",
        "Nayathode Panchayath",
        "Padiyur Panchayath",
        "Pallikkara Panchayath",
        "Payyannur Panchayath",
        "Peringome Panchayath",
        "Puthiyangadi Panchayath",
        "Puthur Panchayath",
        "Thalassery Panchayath",
        "Thimiri Panchayath",
        "Valiyavelicham Panchayath",
        "Vellur Panchayath",
        "Vengad Panchayath",
        "Cherupuzha Panchayath",
        "Kolacherry Panchayath",
        "Konnakuzhi Panchayath",
        "Koodali Panchayath",
        "Kottayam Panchayath",
        "Kannavam Panchayath",
        "Karimbam Panchayath",
        "Kanakkary Panchayath",
        "Kasaragod Panchayath",
        "Kayyur-Cheemeni Panchayath",
        "Kavvayi Panchayath",
        "Madikai Panchayath",
        "Mogral Panchayath",
        "Meenja Panchayath",
        "Nileshwar Panchayath",
        "Peringathur Panchayath",
        "Pilicode Panchayath",
        "Puthige Panchayath",
        "Sreekandapuram Panchayath",
        "Taliparamba Panchayath",
        "Thavam Panchayath",
        "Thrikaripur Panchayath",
        "Thodannur Panchayath",
        "Udayagiri Panchayath",
        "Uppala Panchayath",
        "Vellarikundu Panchayath",
        "Vorkady Panchayath",
        "West Eleri Panchayath",
        "East Eleri Panchayath",
        "Cheruvathur Panchayath",
        "Madayi Panchayath",
        "Puttumanoor Panchayath",
        "Vengad Panchayath",
        "Pallikkara Panchayath",
        "Ayyankunnu Panchayath",
        "Mattannur Panchayath"],
        "Corporation": ["Kannur Corporation"]
    },
    "Kozhikode": {
        "Municipality": ["Vatakara Municipality","Koyilandy Municipality","Kozhikode Municipality"],
        "Panchayath": ["Koduvally","Mukkam","Purameri","Chathamangalam"],
        "Corporation": ["Kozhikode Corporation"]
    },
    "Wayanad": {
        "Municipality": [],
        "Panchayath": ["Sulthan Bathery","Mananthavady","Kalpetta","Vythiri"],
        "Corporation": []
    },
    "Malappuram": {
        "Municipality": ["Tirur Municipality","Ponnani Municipality","Perinthalmanna Municipality"],
        "Panchayath": ["Pulamanthole","Perinthalmanna","Kottakkal","Malappuram"],
        "Corporation": ["Malappuram Corporation"]
    },
    "Palakkad": {
        "Municipality": ["Palakkad Municipality","Chittur Municipality"],
        "Panchayath": ["Alathur","Ottapalam","Shoranur"],
        "Corporation": ["Palakkad Corporation"]
    },
    "Thrissur": {
        "Municipality": ["Guruvayur Municipality","Kunnamkulam Municipality","Chavakkad Municipality"],
        "Panchayath": ["Kodungallur","Chalakudy","Mullassery"],
        "Corporation": ["Thrissur Corporation"]
    },
    "Ernakulam": {
        "Municipality": ["Aluva Municipality","Perumbavoor Municipality","North Paravur Municipality"],
        "Panchayath": ["Kunnathunad","Kothamangalam","Muvattupuzha"],
        "Corporation": ["Kochi Corporation"]
    },
    "Idukki": {
        "Municipality": ["Thodupuzha Municipality"],
        "Panchayath": ["Udumbanchola","Vagamon","Idukki","Peermade"],
        "Corporation": []
    },
    "Kottayam": {
        "Municipality": ["Changanassery Municipality","Kanjirappally Municipality"],
        "Panchayath": ["Meenachil","Vaikom","Kottayam"],
        "Corporation": ["Kottayam Corporation"]
    },
    "Alappuzha": {
        "Municipality": ["Alappuzha Municipality","Cherthala Municipality"],
        "Panchayath": ["Kuttanad","Ambalappuzha","Chengannur"],
        "Corporation": ["Alappuzha Corporation"]
    },
    "Pathanamthitta": {
        "Municipality": ["Adoor Municipality","Pandalam Municipality"],
        "Panchayath": ["Konni","Ranni","Thiruvalla"],
        "Corporation": []
    },
    "Kollam": {
        "Municipality": ["Punalur Municipality","Paravur Municipality","Kottarakkara Municipality"],
        "Panchayath": ["Kundara","Chathannoor","Karunagappally"],
        "Corporation": ["Kollam Corporation"]
    },
    "Thiruvananthapuram": {
        "Municipality": ["Neyyattinkara Municipality","Varkala Municipality","Attingal Municipality"],
        "Panchayath": ["Kattakada","Kilimanoor","Nedumangad"],
        "Corporation": ["Thiruvananthapuram Corporation"]
    }
};

function updateLocalBodyNames() {
    const district = document.getElementById('district').value;
    const type = document.getElementById('local_body_type').value;
    const lbNameSelect = document.getElementById('local_body_name');
    lbNameSelect.innerHTML = '<option value="">Select Local Body Name</option>';

    if(district && type && localBodies[district] && localBodies[district][type]){
        localBodies[district][type].forEach(lbName => {
            const option = document.createElement('option');
            option.value = lbName;
            option.textContent = lbName;
            lbNameSelect.appendChild(option);
        });
    }
}

document.getElementById('district').addEventListener('change', updateLocalBodyNames);
document.getElementById('local_body_type').addEventListener('change', updateLocalBodyNames);

// Map
let map = L.map('map', {
    scrollWheelZoom: true
}).setView([12.4996, 74.9869], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

let marker = L.marker([12.4996, 74.9869], {draggable:true}).addTo(map);

let status = document.getElementById("locStatus");

// Button click location
function getLocation(){
    status.innerText = "📍 Getting your location...";
    status.style.color = "#22c55e";

    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(pos=>{
            let lat = pos.coords.latitude;
            let lon = pos.coords.longitude;

            map.setView([lat,lon],15);
            marker.setLatLng([lat,lon]);
            updateLocation(lat,lon);

            status.innerText = "✅ Current location detected";
        }, ()=>{
            status.innerText = "❌ Permission denied";
            status.style.color = "red";
        });
    } else{
        status.innerText = "❌ Geolocation not supported";
        status.style.color = "red";
    }
}

// Drag marker
marker.on('dragend', ()=>{
    let p = marker.getLatLng();
    updateLocation(p.lat,p.lng);
});

// Click map
map.on('click', e=>{
    marker.setLatLng(e.latlng);
    updateLocation(e.latlng.lat,e.latlng.lng);
});

// Update location
function updateLocation(lat,lon){
    console.log("LAT:", lat, "LON:", lon);
    document.getElementById("lat").value = lat;
    document.getElementById("lon").value = lon;

    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`)
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("location").value = data.display_name;
    });
}

</script>

</body>
</html>