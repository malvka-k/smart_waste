<?php
session_start();
include "db.php";

// Only logged-in users can access
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch complaints submitted by this user
$stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id=? ORDER BY date_reported DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Complaints</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<!-- ✅ ADD THIS BELOW -->
<style>
.table {
    background: white;
}

.table th {
    background: #22c55e !important;
    color: white;
}

.table td {
    color: #000;
}
</style>
</head>
<body>

<div class="container my-4" style="
    background: rgba(255,255,255,0.9);
    padding:20px;
    border-radius:15px;
">

    <!-- Top Navigation: Logout + Submit New Complaint -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-success">My Submitted Complaints</h3>
        <div>
            <a href="profile.php" class="btn btn-info btn-sm">👤 Profile</a>
            <a href="report.php" class="btn btn-primary btn-sm">Submit New Complaint</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <?php if($result->num_rows > 0){ ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-success">
                <tr>
                    <th>Issue Type</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Date Reported</th>
                    <th>Time Left</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()){ ?>
                <tr>
                    <?php
// ✅ TIME LEFT CALCULATION (ADD HERE)
$deadline = strtotime($row['deadline_date']);
$now = time();

if(strtolower($row['status']) == 'resolved'){
    $time_left = "Completed";
    $color = "primary";
}
elseif($deadline > $now){

    $diff = $deadline - $now;

    $days = floor($diff / (60*60*24));
    $hours = floor(($diff % (60*60*24)) / (60*60));
    $minutes = floor(($diff % (60*60)) / 60);

    if($days > 0){
        $time_left = $days . " d " . $hours . " h";
    } else {
        $time_left = $hours . " h " . $minutes . " m";
    }

    // 🔥 warning color if less than 2 hours
    if($diff < 7200){
        $color = "danger";
    } else {
        $color = "success";
    }

}
else{
    $time_left = "Expired";
    $color = "danger";
}
?>

<tr>
                    <td><?php echo $row['issue_type']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td>
                        <?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])){ ?>
                            <img src="uploads/<?php echo $row['image']; ?>" class="img-thumbnail" style="width:80px;">
                        <?php } ?>
                    </td>
                    <td>
                        <?php 
                        // Fix status display with case-insensitive match
                        $status = strtolower(trim($row['status']));
                        if($status == 'pending') echo "<span class='badge bg-warning'>Pending</span>";
                        elseif($status == 'in progress') echo "<span class='badge bg-primary'>In Progress</span>";
                        elseif($status == 'resolved') echo "<span class='badge bg-success'>Resolved</span>";
                        else echo "<span class='badge bg-secondary'>Unknown</span>";
                        ?>
                    </td>
                    <td><?php echo date('d-m-Y H:i', strtotime($row['date_reported'])); ?></td>
                    <td>
    <span class="badge bg-<?php echo $color; ?>">
        <?php echo $time_left; ?>
    </span>
</td>
                    <td>
                  
    <?php if(strtolower(trim($row['status'])) == 'pending'){ ?>
        
        <a href="edit_complaint.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-warning btn-sm">Edit</a>

        <a href="#" 
   class="btn btn-danger btn-sm"
   onclick="showDeleteModal(<?php echo $row['id']; ?>)">
   Delete
</a>

    <?php } else { ?>
        <span class="text-muted">Locked</span>
    <?php } ?>
</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } else { ?>
        <p style="
    text-align:center;
    color:#333;
    font-weight:bold;
    background:#fff;
    padding:10px;
    border-radius:10px;
">
    🚫 You have not submitted any complaints yet.
</p>
    <?php } ?>
</div>
<!-- Delete Confirmation Modal -->
<div id="deleteModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:999;">
    
    <div style="background:white; width:320px; margin:150px auto; padding:20px; border-radius:12px; text-align:center;">
        
        <h5 style="color:red;">Are you sure?</h5>
        <p>This complaint will be deleted permanently.</p>

        <button class="btn btn-danger btn-sm" onclick="confirmDelete()">Yes, Delete</button>
        <button class="btn btn-secondary btn-sm" onclick="closeModal()">Cancel</button>

    </div>

</div>
<script>
let deleteId = 0;

function showDeleteModal(id){
    deleteId = id;
    document.getElementById("deleteModal").style.display = "block";
}

function closeModal(){
    document.getElementById("deleteModal").style.display = "none";
}

function confirmDelete(){
    window.location.href = "delete_complaint.php?id=" + deleteId;
}
</script>

</body>
</html>