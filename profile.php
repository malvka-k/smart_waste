<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    padding:0;
    font-family:'Segoe UI', sans-serif;
    color:white;

    background: url('images/bgg.jpg') no-repeat center center fixed;
    background-size: cover;
}

/* Dark overlay for readability */
body::before{
    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(26, 9, 16, 0.6);
    z-index:-1;
}

/* Card */
.card{
    border-radius:20px;
    background: rgba(209, 213, 194, 0.44);
    backdrop-filter: blur(10px);
    padding:20px;
}

/* Text */
p{
    margin-bottom:8px;
}

/* Buttons */
.btn{
    border-radius:25px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="card p-4">

<h3 class="text-center mb-4">👤 My Profile</h3>

<div class="row">

<div class="col-md-6">
<p><b>Name:</b> <?php echo $user['name']; ?></p>
<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>Phone:</b> <?php echo $user['phone']; ?></p>
<p><b>Gender:</b> <?php echo $user['gender']; ?></p>
<p><b>Date of Birth:</b> <?php echo $user['dob']; ?></p>
</div>

<div class="col-md-6">
<p><b>Address:</b> <?php echo $user['address']; ?></p>
<p><b>City:</b> <?php echo $user['city']; ?></p>
<p><b>District:</b> <?php echo $user['district']; ?></p>
<p><b>Pincode:</b> <?php echo $user['pincode']; ?></p>
</div>

</div>

<div class="text-center mt-4">
    <a href="edit_profile.php" class="btn btn-warning me-2">Edit Profile</a>
    <a href="change_password.php" class="btn btn-danger me-2">Change Password</a>
    <a href="my_complaints.php" class="btn btn-secondary">Back</a>
</div>

</div>
</div>

</body>
</html>