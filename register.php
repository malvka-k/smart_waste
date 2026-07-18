<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

// 🔥 Clear session if coming back
if(isset($_GET['back'])){
    unset($_SESSION['reg_otp']);
    unset($_SESSION['otp_time']);
    unset($_SESSION['otp_email']);
    unset($_SESSION['reg_data']);
}

$message = "";
$message_type = "";

if(isset($_POST['submit']))
{
    // ✅ Sanitize inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password_raw = $_POST['password'];
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));
    $district = htmlspecialchars(trim($_POST['district']));
    $city = htmlspecialchars(trim($_POST['city']));
    $pincode = htmlspecialchars(trim($_POST['pincode']));
    $gender = htmlspecialchars($_POST['gender']);
    $dob = $_POST['dob'];
    $role = "user";
    if(!$email){
    $message = "Invalid email format!";
    $message_type = "error";
}
elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password_raw)){
    $message = "Password must contain uppercase, lowercase, number and special character!";
    $message_type = "error";

}
elseif(!preg_match('/^[0-9]{10}$/', $phone)){
    $message = "Enter valid 10-digit phone number!";
    $message_type = "error";
}
elseif(!preg_match('/^[0-9]{6}$/', $pincode)){
    $message = "Enter valid 6-digit pincode!";
    $message_type = "error";
}
elseif(substr($pincode, 0, 2) != "67"){
    $message = "Only Kerala pincodes are allowed!";
    $message_type = "error";
}
elseif($pincode < 670000 || $pincode > 699999){
    $message = "Only Kerala pincodes are allowed!";
    $message_type = "error";
}
    else{

        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        // ✅ Check email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $message = "Email already registered!";
            $message_type = "error";
        }
        else{

            // ✅ Email-based OTP timer FIX
            if(
                isset($_SESSION['otp_time']) &&
                isset($_SESSION['otp_email']) &&
                $_SESSION['otp_email'] == $email &&
                (time() - $_SESSION['otp_time']) < 60
            ){
                $remaining = 60 - (time() - $_SESSION['otp_time']);
                $message = "OTP already sent. Please wait $remaining seconds.";
                $message_type = "error";
            }
            else{

                // ✅ Secure OTP
                $otp = random_int(100000,999999);

                // ✅ Store session data
                $_SESSION['reg_data'] = [
                    "name"=>$name,
                    "email"=>$email,
                    "password"=>$password,
                    "phone"=>$phone,
                    "address"=>$address,
                    "district"=>$district,
                    "city"=>$city,
                    "pincode"=>$pincode,
                    "gender"=>$gender,
                    "dob"=>$dob,
                    "role"=>$role
                ];

                $_SESSION['reg_otp'] = $otp;
                $_SESSION['otp_time'] = time();
                $_SESSION['otp_email'] = $email;
                $_SESSION['resend_count'] = 0;

                include "send_mail.php";

                $message_email = "
                <h2>Email Verification</h2>
                <p>Hello <b>$name</b>,</p>
                <p>Your OTP for registration is:</p>
                <h1 style='color:green;'>$otp</h1>
                <p>This OTP is valid for 5 minutes.</p>
                ";

                sendMail($email,"Email Verification OTP",$message_email);

                $_SESSION['otp_success'] = "OTP sent successfully!";
                header("Location: verify_register_otp.php");
                exit();
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    padding:0;
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: url('images/bgg.jpg') no-repeat center center;
    background-size: cover;
}

body::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background: rgba(3, 7, 3, 0.55);
    backdrop-filter: blur(6px);
    z-index:0;
}

.card-custom{
    position:relative;
    z-index:1;
    max-width:750px;
    width:100%;
    border-radius:25px;
    padding:35px;
    background: rgba(242, 227, 242, 0.11);
    backdrop-filter: blur(20px);
    box-shadow: 0 20px 60px rgba(195, 47, 178, 0.92);
    color:white;
}

.card-custom h3{
    font-weight:700;
    margin-bottom:20px;
    text-align:center;
}

/* ✅ Back button */
.btn-back{
    background: transparent;
    border: 2px solid #22c55e;
    color: #22c55e;
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 14px;
    transition: 0.3s;
    display:inline-block;
    margin-bottom:10px;
}

.btn-back:hover{
    background:#22c55e;
    color:white;
}

/* Message */
.custom-msg{
    padding:12px;
    border-radius:12px;
    margin-bottom:15px;
    font-weight:600;
    text-align:center;
}

.custom-msg.error{
    background: rgba(255,0,0,0.2);
    color:#ff4d4d;
}

/* Inputs */
.form-control, textarea{
    background: rgba(255,255,255,0.2) !important;
    border:none !important;
    color:white !important;
    border-radius:50px !important;
    padding:12px 18px;
    margin-bottom:15px;
}

textarea{
    border-radius:15px !important;
    height:100px;
}

/* Button */
.btn-register{
    background: linear-gradient(135deg,#22c55e,#16a34a);
    border:none;
    padding:12px;
    border-radius:50px;
    font-weight:600;
    color:white;
}
select{
    background: white !important;
    color: black !important;
    border-radius: 50px;
    padding: 12px 18px;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="card-custom">

<!-- ✅ Back button working -->
<a href="index.php" class="btn-back">← Back</a>

<h3>Create Account</h3>

<?php if($message != ""){ ?>
<div class="custom-msg <?php echo $message_type; ?>">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-6">
<input type="text" name="name" placeholder="Full Name" required class="form-control" autofocus>
<input type="email" name="email" placeholder="Email" required class="form-control">
<input type="password" name="password" 
pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{6,}" 
title="Must contain at least one number, uppercase, lowercase, special character and at least 6 characters"
placeholder="Password" required class="form-control">
<input type="text" name="phone" 
pattern="[0-9]{10}" 
title="Enter 10-digit phone number" 
placeholder="Phone Number" required class="form-control">
<select name="district" required class="form-select">
    <option value="">Select District</option>
    <option>Kasaragod</option>
    <option>Kannur</option>
    <option>Wayanad</option>
    <option>Kozhikode</option>
    <option>Malappuram</option>
    <option>Palakkad</option>
    <option>Thrissur</option>
    <option>Ernakulam</option>
    <option>Idukki</option>
    <option>Kottayam</option>
    <option>Alappuzha</option>
    <option>Pathanamthitta</option>
    <option>Kollam</option>
    <option>Thiruvananthapuram</option>
</select>
<input type="text" name="city" placeholder="City" required class="form-control">
</div>

<div class="col-md-6">
<textarea name="address" placeholder="Address" required class="form-control"></textarea>
<input type="text" name="pincode" 
pattern="[0-9]{6}" 
title="Enter 6-digit pincode" 
placeholder="Pincode" required class="form-control">
<select name="gender" required class="form-select">
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<label style="font-size:14px;">Date of Birth</label>
<input type="date" name="dob" required class="form-control">
</div>

</div>

<button type="submit" name="submit" class="btn btn-register w-100 mt-3">
Register
</button>

</form>

<p class="text-center mt-3">
Already have an account?
<a href="login.php">Login Here</a>
</p>

</div>

</body>
</html>