<?php
include "db.php";
require_once "send_mail.php";
date_default_timezone_set('Asia/Kolkata');

// ===== SET YOUR NGROK OR LIVE URL =====
$ngrok_url = "https://nonidiomatically-manatoid-yong.ngrok-free.dev/waste_project";

if(isset($_POST['submit'])){
    $email = $_POST['email'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $name = $row['name'];

        // Generate secure token and expiry
        $token = bin2hex(random_bytes(16));
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // Update token in DB
        $conn->query("UPDATE users SET reset_token='$token', token_expiry='$expiry' WHERE email='$email'");

        // Use NGROK URL for external access
        $link = "$ngrok_url/reset_password.php?token=$token";

        // Email content
        $message = "
        <h2>Password Reset Request</h2>
        <p>Hello <b>$name</b>,</p>
        <p>Click below to reset your password:</p>
        <a href='$link' style='padding:10px 20px;background:#56ab2f;color:white;text-decoration:none;border-radius:5px;'>Reset Password</a>
        <p>This link expires in 10 minutes.</p>
        ";

        // Send email
        if(sendMail($email,"Password Reset Link",$message)){
            echo "<script>alert('Reset link sent to your email!');</script>";
        } else {
            echo "<script>alert('Failed to send email. Check your SMTP settings.');</script>";
        }
    } else {
        echo "<script>alert('Email not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{margin:0;padding:0;font-family:'Segoe UI',sans-serif;background: linear-gradient(rgba(200,255,220,0.7),rgba(220,255,240,0.8)),url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e');background-size:cover;background-position:center;height:100vh;display:flex;justify-content:center;align-items:center;}
.back-btn{position:absolute;top:20px;left:20px;padding:10px 20px;border:none;border-radius:25px;background:rgba(255,255,255,0.8);color:#2e4d3f;font-weight:600;cursor:pointer;}
.form-box{background: rgba(255,255,255,0.6);backdrop-filter: blur(15px);padding:40px;border-radius:20px;text-align:center;width:320px;color:#2e4d3f;box-shadow:0 10px 30px rgba(0,0,0,0.15);border:1px solid rgba(255,255,255,0.5);}
.form-box input{width:100%;padding:12px;margin:15px 0;border:none;border-radius:25px;outline:none;background:rgba(255,255,255,0.9);}
.form-box button{width:100%;padding:12px;border:none;border-radius:25px;background:linear-gradient(45deg,#56ab2f,#a8e063);color:white;font-weight:bold;cursor:pointer;}
.form-box button:hover{transform:scale(1.05);}
.form-box p{font-size:14px;}
</style>
</head>
<body>

<button onclick="history.back()" class="back-btn">⬅ Back</button>

<div class="form-box">
<h2>🌿 Forgot Password</h2>
<p>Enter your email to reset password</p>
<form method="POST">
<input type="email" name="email" placeholder="Enter Email" required>
<button type="submit" name="submit">Send Reset Link</button>
</form>
</div>

</body>
</html>