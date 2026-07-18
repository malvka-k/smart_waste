<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password,$row['password'])){
            


    // ✅ Create session
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['user_name'] = $row['name'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['district'] = $row['district'];

    if($row['role'] == 'admin'){
                header("Location: admin.php"); // main admin
                exit();
            } elseif($row['role'] == 'district_admin'){
                header("Location: district_admin.php"); // district admin page
                exit();
            } else {
                header("Location: report.php"); // normal user
                exit();
            }

        } else {
            $error = "Incorrect password";
        }
    } else {
        $error = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url('images/login-bg.jpeg') no-repeat center;
    background-size:cover;
}

/* Blur overlay */
body::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    backdrop-filter: blur(10px);
    background: rgba(0,0,0,0.3);
}

/* Glass Card */
.glass{
    position:relative;
    z-index:1;
    width:100%;
    max-width:350px;
    padding:40px;
    border-radius:20px;

    background: rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.3);

    backdrop-filter: blur(20px);
    box-shadow:0 10px 40px rgba(0,0,0,0.4);

    color:white;
}

/* Title */
.glass h2{
    text-align:center;
    margin-bottom:30px;
}

/* Inputs */
.input-group{
    margin-bottom:25px;
}

.input-group input{
    width:100%;
    padding:10px 5px;
    border:none;
    border-bottom:2px solid rgba(255,255,255,0.5);
    background:transparent;
    color:white;
    outline:none;
    font-size:15px;
}

.input-group input::placeholder{
    color:rgba(255,255,255,0.7);
}

/* Options */
.options{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    margin-bottom:20px;
}

.options a{
    color:#a7f3d0;
    text-decoration:none;
}

/* Button */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.btn:hover{
    transform:scale(1.05);
}

/* Error */
.error{
    background:#ef4444;
    padding:8px;
    border-radius:10px;
    margin-bottom:10px;
    text-align:center;
}

/* Back Button */
.back-btn{
    position:absolute;
    top:20px;
    left:20px;
    padding:8px 16px;
    border-radius:50px;

    background: rgba(255,255,255,0.15);
    border:1px solid rgba(255,255,255,0.3);

    color:white;
    text-decoration:none;
    font-weight:500;

    backdrop-filter: blur(10px);
    box-shadow:0 5px 20px rgba(0,0,0,0.3);

    transition:0.3s;
    z-index:2;
}

.back-btn:hover{
    background:#22c55e;
    border-color:#22c55e;
    transform:translateY(-2px);
}
</style>

</head>

<body>

<!-- BACK BUTTON -->
<a href="register.php" class="back-btn">← Back</a>

<div class="glass">

<h2>Login</h2>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="input-group">
<input type="email" name="email" placeholder="Email" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<div class="options">
<label><input type="checkbox"> Remember me</label>
<a href="forgot_password.php">Forgot Password?</a>
</div>

<button type="submit" name="login" class="btn">Login</button>

</form>

</div>

</body>
</html>