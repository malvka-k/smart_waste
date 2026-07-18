<?php
include "db.php";
date_default_timezone_set('Asia/Kolkata');

// Check token
if(!isset($_GET['token'])){
    die("<h2 style='text-align:center;color:red;margin-top:50px;'>No token provided.</h2>");
}

$token = $_GET['token'];

// Validate token and expiry
$sql = "SELECT * FROM users WHERE reset_token='$token' AND token_expiry > NOW()";
$result = $conn->query($sql);

if($result->num_rows == 0){
    die("<h2 style='text-align:center;color:red;margin-top:50px;'>Invalid or expired token.</h2>");
}

// Handle password update
$success = false;
if(isset($_POST['submit'])){
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        if($conn->query("UPDATE users SET password='$hashed_password', reset_token=NULL, token_expiry=NULL WHERE reset_token='$token'")){
            $success = true; // password updated
        } else {
            echo "<script>alert('Error updating password. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body{margin:0;padding:0;font-family:'Segoe UI',sans-serif;background: linear-gradient(rgba(200,255,220,0.7),rgba(220,255,240,0.8)),url("https://images.unsplash.com/photo-1441974231531-c6227db76b6e");background-size:cover;background-position:center;height:100vh;display:flex;justify-content:center;align-items:center;}
.form-box, .success-box{background: rgba(255,255,255,0.6);backdrop-filter: blur(15px);padding:40px;border-radius:20px;text-align:center;width:320px;color:#2e4d3f;box-shadow:0 10px 30px rgba(0,0,0,0.15);border:1px solid rgba(255,255,255,0.5);}
.form-box input{width:100%;padding:12px;margin:10px 0;border:none;border-radius:25px;outline:none;background:rgba(255,255,255,0.9);}
.form-box button{width:100%;padding:12px;border:none;border-radius:25px;background:linear-gradient(45deg,#56ab2f,#a8e063);color:white;font-weight:bold;cursor:pointer;margin-top:10px;}
.form-box button:hover{transform:scale(1.05);}
.success-box h2{font-size:28px;margin-bottom:20px;}
.success-box p{font-size:16px;margin-bottom:20px;}
.show-pass-container{display:flex;align-items:center;justify-content:flex-start;margin:10px 0;}
.show-pass-container input[type="checkbox"]{margin-right:10px;cursor:pointer;}
</style>
</head>
<body>

<?php if(!$success){ ?>
<div class="form-box">
<h2>🌿 Reset Password</h2>
<p>Enter your new password</p>
<form method="POST">
<input type="password" name="password" id="password" placeholder="New Password" required>
<input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

<div class="show-pass-container">
<input type="checkbox" id="showPass">
<label for="showPass">Show Password</label>
</div>

<button type="submit" name="submit">Reset Password</button>
</form>
</div>

<script>
// Toggle password visibility
document.getElementById('showPass').addEventListener('change', function(){
    let type = this.checked ? 'text' : 'password';
    document.getElementById('password').type = type;
    document.getElementById('confirm_password').type = type;
});
</script>

<?php } else { ?>
<div class="success-box">
<h2>✅ Password Reset Successful!</h2>
<p>Your password has been updated successfully.</p>
<p>You can now log in using your new password on your system.</p>
</div>
<?php } ?>

</body>
</html>