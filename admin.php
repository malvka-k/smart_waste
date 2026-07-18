<?php
session_start();
include "db.php";
include "send_mail.php";
$district = $_SESSION['district'];

// Only admin access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Stats
$total = $conn->query("SELECT COUNT(*) AS total FROM complaints")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) AS pending FROM complaints WHERE status='Pending'")->fetch_assoc()['pending'];
$progress = $conn->query("SELECT COUNT(*) AS progress FROM complaints WHERE status='In Progress'")->fetch_assoc()['progress'];
$resolved = $conn->query("SELECT COUNT(*) AS resolved FROM complaints WHERE status='Resolved'")->fetch_assoc()['resolved'];

// Update status
/*
if(isset($_POST['update_status'])){
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE complaints SET status='$status' WHERE id='$complaint_id'");

    // Fetch email data
    $resultMail = $conn->query("
        SELECT users.name, users.email,
               complaints.issue_type,
               complaints.district,
               complaints.local_body_type,
               complaints.local_body_name
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        WHERE complaints.id='$complaint_id'
    ");

    if($rowMail = $resultMail->fetch_assoc()){
        $user_name = $rowMail['name'];
        $user_email = $rowMail['email'];
        $issue_type = $rowMail['issue_type'];
        $district = $rowMail['district'];
        $local_body_type = $rowMail['local_body_type'];
        $local_body_name = $rowMail['local_body_name'];

        $subject = "Complaint Status Updated-SWD$id |  Smart Waste Portal";

        $message = "
        <html>
        <body style='font-family:Arial; background:#f4f6f8; padding:15px;'>

        <h2 style='color:#198754;'>Smart Waste Management Portal</h2>

        <p>Dear <b>$user_name</b>,</p>

        <p>Your complaint has been successfully updated. Please find the details below:</p>

<br>



        <table border='1' cellpadding='8' style='border-collapse:collapse; background:white; width:100%;'>
        <tr><td><b>ID</b></td><td>SWD$complaint_id</td></tr>
        <tr><td><b>Issue</b></td><td>$issue_type</td></tr>
        <tr><td><b>District</b></td><td>$district</td></tr>
        <tr><td><b>Local Body</b></td><td>$local_body_name ($local_body_type)</td></tr>
        <tr><td><b>Status</b></td><td><b>$status</b></td></tr>
        <tr><td><b>Date</b></td><td>".date('d M Y, h:i A')."</td></tr>
        </table>

        <br>

        <hr>

        
        <p style='color:#198754; font-weight:bold;'>
🌱 Thank you for supporting a cleaner and smarter city!
       </p>
       <p>
        <b>Smart Waste Management System</b><br>
        $local_body_name<br>
        $local_body_type Office<br>
        $district District
        </p>

        </body>
        </html>
        ";

        sendMail($user_email,$subject,$message);
    }

    header("Location: admin.php");
    exit();
 }
    */ 

// Fetch complaints
$sql = "SELECT c.*, 
               u.name AS user_name, 
               u.email AS user_email,
               u.dob AS user_dob,
               c.local_body_name,
               c.local_body_type,
               c.district
        FROM complaints c
        JOIN users u ON c.user_id = u.id
        ORDER BY c.date_reported DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url('images/admin.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

.table thead{ background:#198754; color:white; }
.card{ border-radius:15px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
.table-container{ max-height:500px; overflow-y:auto; background: rgba(255,255,255,0.9); border-radius:10px; padding:10px; }
h3.text-success{ color:#198754; text-shadow: 1px 1px 2px #000; }
.btn{ font-weight:bold; }
.card{ border-radius:15px; }
.table thead{ background:#198754; color:white; }
.table-container{ max-height:500px; overflow-y:auto; }
</style>
</head>

<body>

<div class="container my-5">

<!-- Stats -->
<div class="row mb-4 text-center">
<div class="col-md-3"><div class="card bg-dark text-white p-3"><h5>Total</h5><h3><?php echo $total; ?></h3></div></div>
<div class="col-md-3"><div class="card bg-warning text-white p-3"><h5>Pending</h5><h3><?php echo $pending; ?></h3></div></div>
<div class="col-md-3"><div class="card bg-primary text-white p-3"><h5>Progress</h5><h3><?php echo $progress; ?></h3></div></div>
<div class="col-md-3"><div class="card bg-success text-white p-3"><h5>Resolved</h5><h3><?php echo $resolved; ?></h3></div></div>
</div>

<h3 class="text-success">All Complaints</h3>
<a href="logout.php" class="btn btn-danger mb-3">Logout</a>

<!-- Filters -->
<div class="row mb-3">
<div class="col-md-3">
<select id="statusFilter" class="form-select">
<option value="">All Status</option>
<option value="Pending">Pending</option>
<option value="In Progress">In Progress</option>
<option value="Resolved">Resolved</option>
</select>
</div>

<div class="col-md-3">
<select id="issueFilter" class="form-select">
<option value="">All Issues</option>
<option value="Garbage">Garbage</option>
<option value="Drainage">Drainage</option>
<option value="waterlogging">Waterlogging</option>
</select>
</div>
<div class="col-md-3">
  <select id="districtFilter" class="form-select">
    <option value="">All Districts</option>
    <option value="Kasaragod">Kasaragod</option>
    <option value="Kannur">Kannur</option>
    <option value="Wayanad">Wayanad</option>
    <option value="Kozhikode">Kozhikode</option>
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
</div>

<div class="col-md-3">

<input type="text" id="searchInput" class="form-control" placeholder="Search...">
</div>
</div>

<?php
$overdueCount = $conn->query("
SELECT COUNT(*) AS total 
FROM complaints 
WHERE status != 'Resolved' 
AND deadline_date IS NOT NULL 
AND deadline_date < NOW()
")->fetch_assoc()['total'];

if($overdueCount > 0){
    echo "<div class='alert alert-danger text-center fw-bold'>
    ⚠️ $overdueCount complaints are OVERDUE!
    </div>";
}
?>

<?php if($result->num_rows > 0){ ?>

<div class="table-container">
<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>ID</th><th>User</th><th>Email</th><th>DOB</th>
<th>Issue</th><th>District</th><th>Local Body Type</th><th>Local Body Name</th><th>Location</th><th>Description</th>
<th>Image</th>
<th>Priority</th>
<th>Status</th><th>Date</th>
<th>Deadline</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td>SWD<?php echo $row['id']; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['user_email']; ?></td>

<td><?php echo !empty($row['user_dob']) ? date("d M Y",strtotime($row['user_dob'])):"N/A"; ?></td>

<td><?php echo $row['issue_type']; ?></td>
<td><?php echo $row['district']; ?></td>
<td><?php echo $row['local_body_type']; ?></td>
<td><?php echo $row['local_body_name']; ?></td>
<td><?php echo $row['location']; ?></td>
<td>
<button class="btn btn-info btn-sm" onclick="toggleDesc(<?php echo $row['id']; ?>)">View</button>
<div id="desc<?php echo $row['id']; ?>" style="display:none;"><?php echo $row['description']; ?></div>
</td>

<td>
<?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])){ ?>

    <button class="btn btn-info btn-sm"
        onclick="openImage('uploads/<?php echo $row['image']; ?>')">
        View
    </button>

<?php } else { ?>
    <span class="text-muted">No Image</span>
<?php } ?>
</td>

<td>
<span class="badge bg-<?php 
echo ($row['priority']=="High") ? "danger" : 
     (($row['priority']=="Medium") ? "warning text-dark" : "success"); 
?>">
<?php echo $row['priority']; ?>
</span>
</td>

<td>
<?php
if($row['status']=="Pending") echo "<span class='badge bg-warning'>Pending</span>";
elseif($row['status']=="In Progress") echo "<span class='badge bg-primary'>In Progress</span>";
else echo "<span class='badge bg-success'>Resolved</span>";
?>
</td>

<!-- DATE -->
<td><?php echo date('d M Y, h:i A',strtotime($row['date_reported'])); ?></td>

<!-- DEADLINE -->
<td>
<?php 
if(!empty($row['deadline_date'])){
    $deadline = strtotime($row['deadline_date']);

    if($row['status'] != 'Resolved' && $deadline < time()){
        echo "<span class='text-danger fw-bold'>Overdue ⚠️</span><br>";
    }

    echo date("d M Y", $deadline);
}else{
    echo "<span class='text-secondary'>Not Set</span>";
}
?>
</td>

<!-- ACTION -->
<td>
<a href="view_map.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm w-100">View Map</a>
</td>

</tr>

<?php } ?>

</tbody>
</table>
</div>

<?php } ?>

</div>

<script>
document.getElementById("statusFilter").addEventListener("change", filterTable);
document.getElementById("issueFilter").addEventListener("change", filterTable);
document.getElementById("districtFilter").addEventListener("change", filterTable);
document.getElementById("searchInput").addEventListener("keyup", filterTable);

function filterTable(){
    let status = document.getElementById("statusFilter").value.toLowerCase();
    let issue = document.getElementById("issueFilter").value.toLowerCase();
    let district = document.getElementById("districtFilter").value.toLowerCase();
    let search = document.getElementById("searchInput").value.toLowerCase();

    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row=>{
        let tds = row.querySelectorAll("td");

        let rowStatus = tds[12].textContent.trim().toLowerCase();  // Status column
        let rowIssue = tds[4].innerText.toLowerCase();    // Issue column
        let rowDistrict = tds[5].innerText.toLowerCase(); // District column
        let rowText = row.innerText.toLowerCase();        // For search input

        let show = true;

        if(status && rowStatus != status) show = false;
        if(issue && rowIssue != issue) show = false;
        if(district && rowDistrict != district) show = false;
        if(search && !rowText.includes(search)) show = false;

        row.style.display = show ? "" : "none";
    });
}

function toggleDesc(id){
let el = document.getElementById("desc"+id);
el.style.display = (el.style.display==="none")?"block":"none";
}
</script>
<script>
// Refresh the page every 30 seconds to see latest updates
setInterval(() => {
    location.reload();
}, 30000); // 30 seconds
</script>
<!-- ✅ ADD HERE (STEP 2) -->
<div id="imageModal" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.8);
    z-index:9999;
    justify-content:center;
    align-items:center;
">

    <span onclick="closeImage()" style="
        position:absolute;
        top:20px;
        right:30px;
        font-size:30px;
        color:white;
        cursor:pointer;
    ">✖</span>

    <img id="modalImg" style="
        max-width:90%;
        max-height:90%;
        border-radius:10px;
        box-shadow:0 0 20px black;
    ">
</div>

<!-- STEP 3 SCRIPT -->
<script>
function openImage(src){
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeImage(){
    document.getElementById("imageModal").style.display = "none";
}
</script>


</body>
</html>