<?php
if(!isset($_SESSION)){ 
  session_start(); 
}

define('PAGE', 'batches');
define('TITLE', 'View Batch Details');

include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(!isset($_SESSION['is_admin_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

if(isset($_REQUEST['batch_id'])){
  $batch_id = $_REQUEST['batch_id'];
  
  $sql = "SELECT cb.*, c.course_name, c.course_desc 
          FROM course_batches cb
          INNER JOIN course c ON cb.course_id = c.course_id
          WHERE cb.course_batch_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $batch_id);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo '<div class="col-sm-9 mt-5">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-sm-4">
                        <img src="../image/batch/'.$row['batch_img'].'" class="img-fluid" alt="Batch Image">
                      </div>
                      <div class="col-sm-8">
                        <h4 class="card-title">'.$row['course_name'].'</h4>
                        <h5 class="card-subtitle mb-2 text-muted">'.$row['batch_name'].'</h5>
                        <p class="card-text">'.$row['batch_desc'].'</p>
                        <p class="card-text"><small class="text-muted">Timings: '.$row['batch_time'].'</small></p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card mt-4">
                  <div class="card-header">
                    <h5 class="mb-0">Enrolled Students</h5>
                  </div>
                  <div class="card-body">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Enrollment Date</th>
                        </tr>
                      </thead>
                      <tbody>';
    
    // Get enrolled students
    $sql = "SELECT s.*, cbe.enrolled_at 
            FROM student s
            INNER JOIN course_batch_enrollments cbe ON s.stu_id = cbe.stu_id
            WHERE cbe.course_batch_id = ?
            ORDER BY cbe.enrolled_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
      while($student = $result->fetch_assoc()) {
        echo '<tr>
                <td>'.$student['stu_id'].'</td>
                <td>'.$student['stu_name'].'</td>
                <td>'.$student['stu_email'].'</td>
                <td>'.$student['enrolled_at'].'</td>
              </tr>';
      }
    } else {
      echo '<tr><td colspan="4" class="text-center">No students enrolled in this batch.</td></tr>';
    }
    
    echo '</tbody>
          </table>
        </div>
      </div>
    </div>
  </div>';
  } else {
    echo '<div class="alert alert-danger">Invalid batch ID.</div>
          <a href="batches.php" class="btn btn-primary">Back to Batches</a>';
  }
} else {
  echo '<div class="alert alert-warning">Please select a batch to view details.</div>';
}
?>

<?php include('./adminInclude/footer.php'); ?> 