<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_class = "alert-info";

if(isset($_POST['change'])){

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    if(empty($old) || empty($new)){
        $message = "Please fill both fields";
        $message_class = "alert-warning";
    } elseif(strlen($new) < 6){
        $message = "New password must be at least 6 characters";
        $message_class = "alert-warning";
    } else {
        $result = $conn->query("SELECT password FROM users WHERE id='$user_id'");
        $user = $result->fetch_assoc();

        if(password_verify($old, $user['password'])){
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$newHash' WHERE id='$user_id'");
            $message = "Password changed successfully";
            $message_class = "alert-success";
        } else {
            $message = "Old password incorrect";
            $message_class = "alert-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        margin:0;
        font-family: 'Roboto', sans-serif;
        background: url('images/blue.jpg') no-repeat center center fixed;
        background-size: cover;
        height: 100vh;
    }
    .container{
        background: rgba(255,255,255,0.9);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        margin-top: 80px;
    }
    .back-btn{
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        color: #fff;
        background-color: #6c757d;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: bold;
    }
    .back-btn:hover{
        background-color: #495057;
        color: #fff;
    }
    .back-btn::before{
        content: "← ";
        font-weight: bold;
    }
</style>
</head>

<body>

<div class="container col-md-4">

<!-- Back button -->
<a href="profile.php" class="back-btn">Back</a>

<h3 class="mb-3 text-center">Change Password</h3>

<?php if($message){ ?>
<div class="alert <?php echo $message_class; ?> alert-dismissible fade show" role="alert">
  <?php echo $message; ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php } ?>

<form method="POST">
    <label>Old Password</label>
    <input type="password" name="old_password" class="form-control" required>

    <label class="mt-2">New Password</label>
    <input type="password" name="new_password" class="form-control" required>

    <button name="change" class="btn btn-danger mt-3 w-100">Change Password</button>
</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>