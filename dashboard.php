<?php
session_start();
include "db.php";

$total = $conn->query("SELECT * FROM complaints")->num_rows;
$pending = $conn->query("SELECT * FROM complaints WHERE status='pending'")->num_rows;
$resolved = $conn->query("SELECT * FROM complaints WHERE status='resolved'")->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<button onclick="history.back()" class="back-btn">⬅ Back</button>

<div class="container">

<h2 style="text-align:center;margin-top:20px;">📊 Smart Dashboard</h2>

<div class="dashboard">

<!-- TOTAL -->
<div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="60">
    <h3>Total Complaints</h3>
    <p><?php echo $total; ?></p>
</div>

<!-- PENDING -->
<div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828843.png" width="60">
    <h3>Pending</h3>
    <p style="color:red;"><?php echo $pending; ?></p>
</div>

<!-- RESOLVED -->
<div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/190/190411.png" width="60">
    <h3>Resolved</h3>
    <p style="color:green;"><?php echo $resolved; ?></p>
</div>

</div>

</div>

</body>
</html>