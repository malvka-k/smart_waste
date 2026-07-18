<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch complaint
$result = $conn->query("SELECT * FROM complaints WHERE id='$id' AND user_id='$user_id'");

if($result->num_rows == 0){
    echo "<h3 style='color:white;text-align:center;'>Invalid Complaint</h3>";
    exit();
}

$row = $result->fetch_assoc();


// ================= UPDATE LOGIC =================
if(isset($_POST['update'])){

    $issue = $_POST['issue_type'];
    $desc = $_POST['description'];

    // keep old location if empty
    $location = !empty($_POST['location']) ? $_POST['location'] : $row['location'];

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "uploads/".$image);

        $sql = "UPDATE complaints 
                SET issue_type='$issue', description='$desc', location='$location', image='$image'
                WHERE id='$id' AND user_id='$user_id'";
    } else {
        $sql = "UPDATE complaints 
                SET issue_type='$issue', description='$desc', location='$location'
                WHERE id='$id' AND user_id='$user_id'";
    }

    if($conn->query($sql)){
        $message = "Updated successfully";

        // reload updated data
        $result = $conn->query("SELECT * FROM complaints WHERE id='$id' AND user_id='$user_id'");
        $row = $result->fetch_assoc();

    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Complaint</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
    margin:0;
    padding:0;
    font-family:'Segoe UI',sans-serif;
    background: url('images/bg.jpg') no-repeat center center fixed;
    background-size: cover;
}

body::before{
    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
    z-index:-1;
}

.glass{
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 30px;
}

label{
    color:white;
    margin-top:10px;
}

.form-control, textarea, select{
    border-radius:10px;
}

.btn{
    border-radius:25px;
}

.btn-success{
    background: linear-gradient(45deg,#28a745,#00ff88);
    border:none;
}

.btn-warning{
    background: linear-gradient(45deg,#ffc107,#ff9800);
    border:none;
}

.btn-primary{
    background: linear-gradient(45deg,#007bff,#00c6ff);
    border:none;
}

#map{
    height:300px;
    border-radius:15px;
}
</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
<div class="glass col-md-6">

<!-- Top buttons -->
<div class="d-flex justify-content-between mb-3">
    <a href="my_complaints.php" class="btn btn-success">← Back</a>
    <div>
        <a href="report.php" class="btn btn-warning btn-sm">📝 New</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>

<h3 class="text-center text-light">Edit Complaint</h3>

<!-- SUCCESS MESSAGE -->
<?php if($message != ""){ ?>
    <div class="alert alert-success text-center mt-2">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Issue Type</label>
<select name="issue_type" class="form-control">
    <option value="Garbage" <?php if($row['issue_type']=="Garbage") echo "selected"; ?>>Garbage</option>
    <option value="Drainage" <?php if($row['issue_type']=="Drainage") echo "selected"; ?>>Drainage</option>
    <option value="Waterlogging" <?php if($row['issue_type']=="Waterlogging") echo "selected"; ?>>Waterlogging</option>
</select>

<label>Description</label>
<textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>

<label>Location</label>
<input type="text" id="location" name="location" class="form-control"
value="<?php echo $row['location']; ?>" readonly>

<button type="button" onclick="getLocation()" class="btn btn-success w-100 mt-2">
📍 Use Current Location
</button>

<div id="map" class="mt-2"></div>

<label>Update Image</label>
<input type="file" name="image" class="form-control">

<?php if($row['image']){ ?>
<p class="text-light">Current Image:</p>
<img src="uploads/<?php echo $row['image']; ?>" width="120">
<?php } ?>

<button type="submit" name="update" class="btn btn-primary w-100 mt-3">
Update Complaint
</button>

</form>

</div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
var map = L.map('map').setView([11.2588, 75.7804], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    attribution:'© OpenStreetMap'
}).addTo(map);

var marker;

// Show saved location
let savedLocation = "<?php echo $row['location']; ?>";

if(savedLocation){
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${savedLocation}`)
    .then(res => res.json())
    .then(data => {
        if(data.length > 0){
            let lat = data[0].lat;
            let lon = data[0].lon;

            map.setView([lat, lon], 15);
            marker = L.marker([lat, lon]).addTo(map);
        }
    });
}

// Click map
map.on('click', function(e){
    let lat = e.latlng.lat;
    let lng = e.latlng.lng;

    if(marker){
        map.removeLayer(marker);
    }

    marker = L.marker([lat,lng]).addTo(map);

    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
    .then(res => res.json())
    .then(data => {
        document.getElementById("location").value = data.display_name;
    });
});

// Current location
function getLocation(){
    navigator.geolocation.getCurrentPosition(function(pos){
        let lat = pos.coords.latitude;
        let lng = pos.coords.longitude;

        map.setView([lat,lng],15);

        if(marker){
            map.removeLayer(marker);
        }

        marker = L.marker([lat,lng]).addTo(map);

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("location").value = data.display_name;
        });
    });
}

// auto hide message
setTimeout(function(){
    let alertBox = document.querySelector('.alert');
    if(alertBox){
        alertBox.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>