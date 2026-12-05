<?php
include('./dbConnection.php');
session_start();

if(!isset($_SESSION['stuLogEmail'])) {
  echo "<script> location.href='loginorsignup.php'; </script>";
  exit;
}

if(isset($_POST['utr_number']) && isset($_POST['course_id'])) {
  $utr_number = $_POST['utr_number'];
  $course_id = $_POST['course_id'];
  $stuEmail = $_SESSION['stuLogEmail'];
  
  // Get student ID
  $sql = "SELECT stu_id FROM student WHERE stu_email = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $stuEmail);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stuId = $row['stu_id'];
  
  // Insert payment details
  $sql = "INSERT INTO payment_details (stu_id, course_id, utr_number, payment_date, status) 
          VALUES (?, ?, ?, NOW(), 'pending')";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("iis", $stuId, $course_id, $utr_number);
  
  if($stmt->execute()) {
    $_SESSION['status'] = "Payment details submitted successfully. Please wait for admin verification.";
    $_SESSION['status_code'] = "success";
  } else {
    $_SESSION['status'] = "Failed to submit payment details.";
    $_SESSION['status_code'] = "error";
  }
  
  // Redirect back to batch details page if batch_id is in session
  if(isset($_SESSION['batch_id'])) {
    header("Location: batchdetails.php?batch_id=".$_SESSION['batch_id']);
  } else {
    header("Location: courses.php");
  }
  exit();
} else {
  $_SESSION['status'] = "Invalid request.";
  $_SESSION['status_code'] = "error";
  header("Location: courses.php");
  exit();
}
?>