<?php
include "db.php";
include "send_mail.php"; // added for email

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE complaints SET status='$status' WHERE id='$id'";
    $conn->query($sql);

    // get complaint and user email
    $result = $conn->query("
        SELECT users.email, complaints.issue_type, complaints.location
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        WHERE complaints.id='$id'
    ");

    if($row = $result->fetch_assoc()){
        $user_email = $row['email'];
        $issue_type = $row['issue_type'];
        $location = $row['location'];

        // subject
        $subject = "Complaint Status Updated - Smart Waste Portal";

        // message
        $message = "
        Dear Citizen,<br><br>

        Your complaint status has been updated in the 
        <b>Smart Waste & Drainage Reporting System</b>.<br><br>


        <b>Complaint ID:</b> SWD$id <br>
        <b>Issue Type:</b> $issue_type <br>
        <b>Location:</b> $location <br>
        <b>Status:</b> $status <br><br>

        If the issue is resolved, thank you for helping keep our city clean.<br><br>

        Regards,<br>
        Municipal Waste Management Department<br>
        Smart Waste Portal
        ";

        // send email
        sendMail($user_email,$subject,$message);
    }
}

header("Location: admin.php");
exit();
?>