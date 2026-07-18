<?php
session_start();
include "db.php";
include "send_mail.php";

// ✅ DISTRICT ADMIN CHECK (changed)
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'district_admin'){
    header("Location: login.php");
    exit();
}

$district = $_SESSION['district'];

// ================= STATS (ONLY DISTRICT) =================
$total = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE district='$district'")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) AS pending FROM complaints WHERE status='Pending' AND district='$district'")->fetch_assoc()['pending'];
$progress = $conn->query("SELECT COUNT(*) AS progress FROM complaints WHERE status='In Progress' AND district='$district'")->fetch_assoc()['progress'];
$resolved = $conn->query("SELECT COUNT(*) AS resolved FROM complaints WHERE status='Resolved' AND district='$district'")->fetch_assoc()['resolved'];

// ================= UPDATE STATUS =================
if(isset($_POST['update_status'])){

    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE complaints SET status='$status' WHERE id='$complaint_id'");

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

        $subject = "Complaint Status Updated - SWD$complaint_id";

        $message = "
        <html>
        <body style='font-family:Arial;'>

        <h2 style='color:#198754;'>Smart Waste Management Portal</h2>

        <p>Dear <b>$user_name</b>,</p>

        <p>Your complaint has been successfully updated. Below are the details:</p>

        <table border='1' cellpadding='8'>
        <tr><td>ID</td><td>SWD$complaint_id</td></tr>
        <tr><td>Issue</td><td>$issue_type</td></tr>
        <tr><td>District</td><td>$district</td></tr>
        <tr><td>Local Body</td><td>$local_body_name ($local_body_type)</td></tr>
        <tr><td>Status</td><td>$status</td></tr>
        </table>

        <br>

        <p style='color:#198754;font-weight:bold;'>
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


    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// ================= FETCH ONLY DISTRICT =================
$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// TOTAL RECORDS
$total_records = $conn->query("SELECT COUNT(*) AS t FROM complaints WHERE district='$district'")->fetch_assoc()['t'];
$total_pages = ceil($total_records / $limit);

// FETCH DATA
$sql = "SELECT c.*, u.name AS user_name, u.email AS user_email
        FROM complaints c
        JOIN users u ON c.user_id = u.id
        WHERE c.district='$district'
        ORDER BY c.date_reported DESC
        LIMIT $start, $limit";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <style>
body {
    
    background: url('images/admin.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

.table thead{ background:#198754; color:white; }
.card{ border-radius:15px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
.table-container{ max-height:500px; overflow-y:auto; background: rgba(168, 72, 72, 0.9); border-radius:10px; padding:10px; }
h3.text-success{ color:#198754; text-shadow: 1px 1px 2px #000; }
.btn{ font-weight:bold; }
    font-family: 'Segoe UI', sans-serif;
    color: white;
}

/* GLASS MAIN */
.main-container {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.5);
}

/* TABLE */
.table {
    background: rgba(255,255,255,0.05);
    color: white;
}

.table th {
    background: rgba(255,255,255,0.1);
}

/* INPUTS */
.form-select, .form-control {
    background: rgba(255,255,255,0.1);
    color: white;
    border: none;
}

/* CARDS */
.card {
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}
</style>
<title>District Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


    <body class="p-4">

<div class="container">
<div class="main-container">   <!-- ✅ OPEN -->
    <div class="d-flex justify-content-end mb-3">
    <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
</div>

<h3 class="mb-4 text-center fw-bold text-success">
    🌿 District Admin Dashboard - <?php echo $district; ?>
</h3>

<!-- ✅ STATS CARDS -->
<div class="row mb-4">

<div class="col-md-3">
<div class="card text-white bg-primary text-center p-2">
<h6>Total</h6>
<h3><?php echo $total; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-danger text-center p-2">
<h6>Pending</h6>
<h3><?php echo $pending; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark text-center p-2">
<h6>In Progress</h6>
<h3><?php echo $progress; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-success text-center p-2">
<h6>Resolved</h6>
<h3><?php echo $resolved; ?></h3>
</div>
</div>

</div>

</div>
<?php
$total = $conn->query("SELECT COUNT(*) AS t FROM complaints WHERE district='$district'")->fetch_assoc()['t'];
$pending = $conn->query("SELECT COUNT(*) AS t FROM complaints WHERE status='Pending' AND district='$district'")->fetch_assoc()['t'];
$progress = $conn->query("SELECT COUNT(*) AS t FROM complaints WHERE status='In Progress' AND district='$district'")->fetch_assoc()['t'];
$resolved = $conn->query("SELECT COUNT(*) AS t FROM complaints WHERE status='Resolved' AND district='$district'")->fetch_assoc()['t'];
?>


<!-- FILTERS -->
<div class="row mb-3">

<div class="col-md-2">
<select id="statusFilter" class="form-select">
<option value="">All Status</option>
<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>
</select>
</div>

<div class="col-md-2">
<select id="issueFilter" class="form-select">
<option value="">All Issues</option>
<option>Garbage</option>
<option>Drainage</option>
<option>Waterlogging</option>
</select>
</div>

<div class="col-md-2">
<select id="typeFilter" class="form-select">
<option value="">All Types</option>
<option>Municipality</option>
<option>Panchayath</option>
<option>Corporation</option>
</select>
</div>

<div class="col-md-3">
<select id="bodyFilter" class="form-select">
<option value="">All Local Bodies</option>
</select>
</div>

<div class="col-md-2">
<select id="priorityFilter" class="form-select">
<option value="">All Priority</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>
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
WHERE district='$district'
AND status != 'Resolved'
AND deadline_date IS NOT NULL 
AND deadline_date < NOW()
")->fetch_assoc()['total'];

if($overdueCount > 0){
    echo "<div class='alert alert-danger text-center fw-bold'>
    ⚠️ $overdueCount complaints are OVERDUE!
    </div>";
}
?>

<!-- TABLE -->
<table class="table table-bordered" id="complaintsTable">

<thead>
<tr>
<th>ID</th>
<th>Email</th>
<th>Issue</th>
<th>Date & Time</th>
<th>Description</th>  
<th>Type</th>
<th>Local Body</th>
<th>Image</th>
<th>Status</th>
<th>Priority</th>
<th>Deadline</th>
<th>Action</th>

</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td>SWD<?php echo $row['id']; ?></td>
<td><?php echo $row['user_email']; ?></td>
<td><?php echo $row['issue_type']; ?></td>
<td>
<?php 
echo date("d-m-Y h:i A", strtotime($row['date_reported']));
?>
</td>

<td>
<?php 
$desc = $row['description'];
$short = strlen($desc) > 40 ? substr($desc,0,40).'...' : $desc;
?>

<span><?php echo $short; ?></span>


<!-- ✅ VIEW BUTTON -->
<?php if(strlen($desc) > 40){ ?>
<button class="btn btn-sm btn-warning mt-1"
onclick="showDescription('<?php echo htmlspecialchars($desc, ENT_QUOTES); ?>')">
View
</button>
<?php } ?>

</td>



</td>
<td><?php echo $row['local_body_type']; ?></td>
<td><?php echo $row['local_body_name']; ?></td>

<!-- IMAGE -->
<td>
<?php if(!empty($row['image'])){ ?>
<a href="view_image.php?img=<?php echo $row['image']; ?>">
<img src="uploads/<?php echo $row['image']; ?>" width="50" style="border-radius:5px;">
</a>
<?php } else { echo "No Image"; } ?>
</td>

<td><?php echo $row['status']; ?></td>



<td>
<span class="badge bg-<?php 
    echo ($row['priority']=="High") ? "danger" : 
         (($row['priority']=="Medium") ? "warning" : "success"); 
?>">
<?php echo $row['priority']; ?>
</span>
</td>

<td>
<?php 
if(!empty($row['deadline_date'])){

    $deadline = strtotime($row['deadline_date']);

    // 🔴 Check overdue
    if($row['status'] != 'Resolved' && $deadline < time()){
        echo "<span class='text-danger fw-bold'>Overdue ⚠️</span><br>";
    }

    // Show date
    echo date("d-m-Y", $deadline);

} else {
    echo "<span class='text-secondary'>Not set</span>";
}
?>
</td>

<td>
<form method="POST">
<input type="hidden" name="complaint_id" value="<?php echo $row['id']; ?>">

<select name="status" class="form-select mb-1">
<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>
</select>

<button name="update_status" class="btn btn-primary btn-sm mb-1">Update</button>

<a href="view_map.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-success btn-sm w-100">
   View Map
</a>
</form>
</td>

</tr>

<?php } ?>

</tbody>
</table>
<nav>
<ul class="pagination justify-content-center mt-3">

<?php for($i=1; $i <= $total_pages; $i++){ ?>

<li class="page-item <?php if($i == $page) echo 'active'; ?>">
<a class="page-link" href="?page=<?php echo $i; ?>">
<?php echo $i; ?>
</a>
</li>

<?php } ?>

</ul>
</nav>

<!-- ================= JS ================= -->
<script>

const district = "<?php echo $district; ?>";

// 🔥 YOUR LOCAL BODY DATA HERE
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


// Populate local body filter
function loadLocalBodies(){
    let select = document.getElementById("bodyFilter");
    select.innerHTML = '<option value="">All Local Bodies</option>';

    if(localBodies[district]){
        Object.values(localBodies[district]).flat().forEach(name=>{
            let opt = document.createElement("option");
            opt.value = name.toLowerCase();
            opt.textContent = name;
            select.appendChild(opt);
        });
    }
}
loadLocalBodies();

// FILTER
function filterTable(){

let status = document.getElementById("statusFilter").value.toLowerCase();
let issue = document.getElementById("issueFilter").value.toLowerCase();
let type = document.getElementById("typeFilter").value.toLowerCase();
let body = document.getElementById("bodyFilter").value.toLowerCase();
let priority = document.getElementById("priorityFilter").value.toLowerCase();
let search = document.getElementById("searchInput").value.toLowerCase();

let rows = document.querySelectorAll("#complaintsTable tbody tr");

rows.forEach(row=>{

let text = row.innerText.toLowerCase();

row.style.display =
(text.includes(status)) &&
(text.includes(issue)) &&
(text.includes(type)) &&
(text.includes(body)) &&
(text.includes(priority)) &&
(text.includes(search))
? "" : "none";

});
}

// EVENTS
document.querySelectorAll("select,input").forEach(el=>{
el.addEventListener("input", filterTable);
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showDescription(desc){
    document.getElementById("descContent").innerText = desc;
    let modal = new bootstrap.Modal(document.getElementById('descModal'));
    modal.show();
}
</script>
<!-- DESCRIPTION MODAL -->
<div class="modal fade" id="descModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Complaint Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <div class="modal-body" id="descContent"></div>
      
    </div>
  </div>
</div>
</div>
</div>
</body>
</html>