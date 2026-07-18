<?php
session_start();
include "db.php";

if(!isset($_SESSION['reg_data'])){
    header("Location: register.php");
    exit();
}

// Handle messages
$message = "";
$message_type = "";

// Show OTP sent success from registration
if(isset($_SESSION['otp_success'])){
    $message = $_SESSION['otp_success'];
    $message_type = "success"; // green
    unset($_SESSION['otp_success']); // show once
}

// Calculate remaining OTP time
$timeLeft = 300;
if(isset($_SESSION['otp_time'])){
    $elapsed = time() - $_SESSION['otp_time'];
    $timeLeft = 300 - $elapsed;
    if($timeLeft <= 0){
        unset($_SESSION['reg_otp']);
        $message = "OTP expired. Please resend OTP.";
        $message_type = "error";
        $timeLeft = 0;
    }
}

// Resend OTP
if(isset($_POST['resend_otp'])){
    if(!isset($_SESSION['resend_count'])) $_SESSION['resend_count'] = 0;
    if($_SESSION['resend_count'] < 3){
        $new_otp = rand(100000,999999);
        $_SESSION['reg_otp'] = $new_otp;
        $_SESSION['otp_time'] = time();
        $_SESSION['resend_count']++;

        $email = $_SESSION['reg_data']['email'];
        $name = $_SESSION['reg_data']['name'];

        include "send_mail.php";
        $message_email = "<h2>Email Verification</h2>
            <p>Hello <b>$name</b>,</p>
            <p>Your new OTP is:</p>
            <h1 style='color:blue;'>$new_otp</h1>
            <p>This OTP is valid for 5 minutes.</p>";
        sendMail($email,"Resend OTP Verification",$message_email);

        $message = "OTP sent successfully to your email!";
        $message_type = "success";

    } else {
        $message = "Maximum resend limit reached!";
        $message_type = "error";
    }
}

// Verify OTP
if(isset($_POST['verify_otp'])){
    $entered_otp = $_POST['otp'];
    if(isset($_SESSION['reg_otp']) && $entered_otp == $_SESSION['reg_otp']){
        $data = $_SESSION['reg_data'];
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,phone,address,district,city,pincode,gender,dob,role) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssssss",$data['name'],$data['email'],$data['password'],$data['phone'],$data['address'],$data['district'],$data['city'],$data['pincode'],$data['gender'],$data['dob'],$data['role']);
        if($stmt->execute()){
            session_unset(); // clear session
            $message = "Registration completed successfully! Redirecting to login...";
            $message_type = "success";

            // Redirect after 3 seconds
            echo "<script>
                    setTimeout(function(){
                        window.location.href='login.php';
                    }, 3000);
                  </script>";
        } else {
            $message = "Database Error!";
            $message_type = "error";
        }
    } else {
        $message = "Invalid OTP!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OTP Verification</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {margin:0; padding:0; font-family:'Poppins',sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#fff;}
.phone {width:300px; height:600px; border-radius:40px; border:6px solid #4e0731; background:#fff; box-shadow:0 15px 40px rgba(0,0,0,0.15); display:flex; justify-content:center; align-items:center; overflow:hidden;}
.screen {width:100%; height:100%; border-radius:30px; background:#f9f9f9; padding:30px 20px; text-align:center; color:#111; display:flex; flex-direction:column; justify-content:flex-start; align-items:center; box-shadow: inset 0 0 10px rgba(0,0,0,0.05);}
.screen h2 { font-size:24px; font-weight:700; margin-bottom:15px; }
.otp-inputs { display:flex; justify-content:space-between; margin-bottom:20px; width:100%; }
.otp-inputs input { width:45px; height:45px; font-size:20px; font-weight:bold; border-radius:12px; border:1px solid #3b82f6; background:#fff; color:#111; text-align:center; transition:0.3s; box-shadow:0 3px 6px rgba(0,0,0,0.1);}
.otp-inputs input:focus { outline:none; border-color:#2563eb; transform:scale(1.1); box-shadow:0 4px 12px rgba(0,0,0,0.2);}
.btn-verify, .btn-resend, .btn-back { width:100%; padding:12px; border:none; border-radius:50px; font-weight:600; margin-bottom:12px; cursor:pointer; transition:0.3s;}
.btn-verify { background:#3b82f6; color:white; }
.btn-verify:hover { transform:scale(1.05); }
.btn-resend { background:#93c5fd; color:white; }
.btn-resend:hover { transform:scale(1.05); }
.btn-back { background:#fff; color:#3b82f6; border:2px solid #de3ec1; }
.btn-back:hover { background:#3b82f6; color:#fff; transform:scale(1.05); }
.timer { margin-bottom:15px; font-size:14px; color:#111; }
.toast-msg {
    position: absolute;
    top:10px;
    left:50%;
    transform: translateX(-50%);
    padding: 10px 20px;
    border-radius: 10px;
    font-weight:600;
    color:white;
    opacity:0;
    animation: fadeInOut 3s forwards;
    z-index:100;
}
.toast-success { background:#22c55e; } /* green */
.toast-error { background:#ef4444; }   /* red */
@keyframes fadeInOut {
    0% {opacity:0; transform:translateX(-50%) translateY(-20px);}
    10% {opacity:1; transform:translateX(-50%) translateY(0);}
    90% {opacity:1; transform:translateX(-50%) translateY(0);}
    100% {opacity:0; transform:translateX(-50%) translateY(-20px);}
}
</style>
</head>
<body>

<div class="phone">
    <div class="screen">
        <!-- Toast message inside phone -->
        <?php if($message!=""){ ?>
        <div class="toast-msg <?php echo $message_type=='success'?'toast-success':'toast-error'; ?>">
            <?php echo $message; ?>
        </div>
        <?php } ?>

        <h2>OTP Verification</h2>

        <!-- Back button -->
        <a href="register.php" class="btn-back mb-3">&larr; Back</a>

        <div class="timer" id="timer"></div>

        <form method="POST">
            <div class="otp-inputs">
                <input type="text" maxlength="1" required>
                <input type="text" maxlength="1" required>
                <input type="text" maxlength="1" required>
                <input type="text" maxlength="1" required>
                <input type="text" maxlength="1" required>
                <input type="text" maxlength="1" required>
            </div>
            <input type="hidden" name="otp" id="otpHidden">
            <button type="submit" name="verify_otp" class="btn-verify">Verify OTP</button>
            <button type="submit" name="resend_otp" class="btn-resend">Resend OTP</button>
        </form>
    </div>
</div>

<script>
const inputs=document.querySelectorAll('.otp-inputs input');
const otpHidden=document.getElementById('otpHidden');
inputs.forEach((input,index)=>{
    input.addEventListener('input',()=>{
        if(input.value.length===1 && index<inputs.length-1) inputs[index+1].focus();
        otpHidden.value=Array.from(inputs).map(i=>i.value).join('');
    });
    input.addEventListener('keydown',(e)=>{
        if(e.key==='Backspace' && input.value==='' && index>0) inputs[index-1].focus();
        otpHidden.value=Array.from(inputs).map(i=>i.value).join('');
    });
});

// Timer
let timeLeft=<?php echo max($timeLeft,0); ?>;
const timerEl=document.getElementById('timer');
const timerInterval=setInterval(()=>{
    let m=Math.floor(timeLeft/60), s=timeLeft%60;
    timerEl.textContent=`OTP valid for ${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    timeLeft--;
    if(timeLeft<0){ clearInterval(timerInterval); timerEl.textContent="OTP expired"; }
},1000);
</script>

</body>
</html>