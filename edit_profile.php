<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();

$success_msg = ""; // variable to store success message

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $district = $_POST['district'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    // Update database (no profile image)
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, address=?, district=?,dob=?, gender=? WHERE id=?");
    $stmt->bind_param("sssssssi",$name,$email,$phone,$address,$district,$dob,$gender,$user_id);
    if($stmt->execute()){
        $success_msg = "Profile updated successfully!";
        // refresh user info to show updated data
        $result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
        $user = $result->fetch_assoc();
    } else {
        $success_msg = "Error updating profile!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body{
            margin:0;
            font-family:'Roboto',sans-serif;
            background: url('images/white.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .profile-container{
            width: 700px;
            max-width: 95%;
            background: rgba(255,255,255,0.95);
            margin: 50px auto;
            padding: 30px;
            border-radius: 20px;
            box-shadow:0 8px 20px rgba(0,0,0,0.3);
        }
        h2{
            text-align:center;
            margin-bottom: 15px;
            color:#333;
        }
        .success-msg{
    background: #22c55e;
    color: white;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    margin-bottom: 15px;
}

.error-msg{
    background: #ef4444;
    color: white;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    margin-bottom: 15px;
}
        .profile-pic{
            display:block;
            width:130px;
            height:130px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #007BFF;
            margin: 0 auto 20px auto;
        }
        form{
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .form-group{
            flex: 1 1 45%;
            display: flex;
            flex-direction: column;
        }
        label{
            margin-bottom: 5px;
            font-weight:bold;
            color:#333;
        }
        input[type=text], input[type=email], input[type=tel], select, textarea{
            padding: 10px;
            border-radius: 8px;
            border:1px solid #ccc;
            font-size: 14px;
        }
        textarea{
            resize: vertical;
        }
        .full-width{
            flex: 1 1 100%;
        }
        input[type=submit], .back-btn{
            padding:12px;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
            margin-top:10px;
        }
        input[type=submit]{
            background-color:#007BFF;
            color:#fff;
            width:100%;
        }
        input[type=submit]:hover{
            background-color:#0056b3;
        }
        .back-btn{
            display:inline-block;
            text-align:center;
            text-decoration:none;
            background-color:#6c757d;
            color:#fff;
            width:100%;
        }
        .back-btn:hover{
            background-color:#495057;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Edit Profile</h2>

        <!-- Display success message -->
        <?php if($success_msg != ""): ?>
    <div class="<?php echo (strpos($success_msg,'Error') !== false) ? 'error-msg' : 'success-msg'; ?>">
        <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

        <img src="<?php echo isset($user['profile_image']) && $user['profile_image'] != '' ? $user['profile_image'] : 'images/profile.png'; ?>" class="profile-pic" alt="Profile Picture">

        <form method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone" value="<?php echo $user['phone']; ?>" required>
            </div>

            <div class="form-group">
                <label>District</label>
                <input type="text" name="district" value="<?php echo $user['district']; ?>" required>
            </div>

            <div class="form-group">
    <label>Date of Birth</label>
    <input type="date" name="dob" 
        value="<?php echo $user['dob']; ?>" 
        required>
</div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php if($user['gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($user['gender']=='Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($user['gender']=='Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label>Address</label>
                <textarea name="address" required><?php echo $user['address']; ?></textarea>
            </div>

            <div class="form-group full-width">
                <input type="submit" name="update" value="Update Profile">
            </div>

            <div class="form-group full-width">
                <a href="profile.php" class="back-btn">Back</a>
            </div>
        </form>
    </div>
</body>
</html>