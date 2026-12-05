<?php
  include('./dbConnection.php');
  session_start();
  
  // Check if student is logged in
  if(!isset($_SESSION['is_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
  }
  
  if(isset($_POST['batch_id'])) {
    $batch_id = $_POST['batch_id'];
    $stuEmail = $_SESSION['stuLogEmail'];
    
    // Get student ID
    $sql = "SELECT stu_id FROM student WHERE stu_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $stuEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stuId = $row['stu_id'];
    
    // Get course ID for this batch
    $sql = "SELECT course_id FROM course_batches WHERE course_batch_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $course_id = $row['course_id'];
    
    // Check if student has access to this course
    $sql = "SELECT * FROM student_course_access WHERE stu_id = ? AND course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $stuId, $course_id);
    $stmt->execute();
    $hasAccess = $stmt->get_result()->num_rows > 0;
    
    if($hasAccess) {
      // Check if already enrolled
      $sql = "SELECT * FROM course_batch_enrollments WHERE stu_id = ? AND course_batch_id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ii", $stuId, $batch_id);
      $stmt->execute();
      $isEnrolled = $stmt->get_result()->num_rows > 0;
      
      if(!$isEnrolled) {
        // Enroll student in the batch
        $sql = "INSERT INTO course_batch_enrollments (stu_id, course_batch_id, enrolled_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $stuId, $batch_id);
        
        if($stmt->execute()) {
          $_SESSION['status'] = "Successfully enrolled in the batch!";
          $_SESSION['status_code'] = "success";
        } else {
          $_SESSION['status'] = "Failed to enroll in the batch.";
          $_SESSION['status_code'] = "error";
        }
      } else {
        $_SESSION['status'] = "You are already enrolled in this batch.";
        $_SESSION['status_code'] = "info";
      }
    } else {
      $_SESSION['status'] = "You need to purchase the course first.";
      $_SESSION['status_code'] = "error";
    }
  } else {
    $_SESSION['status'] = "Invalid request.";
    $_SESSION['status_code'] = "error";
  }
  
  // Redirect back to batch details page
  header("Location: batchdetails.php?batch_id=".$batch_id);
  exit();
?>