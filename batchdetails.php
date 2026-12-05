<?php
  include('./dbConnection.php');
  // session_start();
  // Header Include from mainInclude 
  include('./mainInclude/header.php'); 
  
  // Check if student is logged in
  if(!isset($_SESSION['is_login'])) {
    echo "<script> location.href='loginorsignup.php'; </script>";
    exit;
  }
  
  $stuEmail = $_SESSION['stuLogEmail'];
  // Get student ID
  $sql = "SELECT stu_id FROM student WHERE stu_email = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $stuEmail);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stuId = $row['stu_id'];
?>  
    <div class="container-fluid bg-dark"> <!-- Start Batch Page Banner -->
      <div class="row">
        <img src="./image/Cban.jpg" alt="batches" style="height:200px; width:100%; object-fit:cover; box-shadow:10px;"/>
      </div> 
    </div> <!-- End Batch Page Banner -->

    <div class="container mt-5"> <!-- Start Batch Details -->
      <?php
      if(isset($_GET['batch_id'])){
        $batch_id = $_GET['batch_id'];
        $_SESSION['batch_id'] = $batch_id;
        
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
          
          // Check if student has access to this course
          $sql = "SELECT * FROM student_course_access WHERE stu_id = ? AND course_id = ?";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("ii", $stuId, $row['course_id']);
          $stmt->execute();
          $hasAccess = $stmt->get_result()->num_rows > 0;
          
          // Check if student is already enrolled in this batch
          $sql = "SELECT * FROM course_batch_enrollments WHERE stu_id = ? AND course_batch_id = ?";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("ii", $stuId, $batch_id);
          $stmt->execute();
          $isEnrolled = $stmt->get_result()->num_rows > 0;
          
          echo '<div class="row">
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-body">
                        <h5 class="card-title">Course: '.$row['course_name'].'</h5>
                        <h5 class="card-title">Batch: '.$row['batch_name'].'</h5>
                        <p class="card-text">Description: '.$row['batch_desc'].'</p>
                        <p class="card-text">Duration: '.$row['batch_time'].'</p>';
                        
          if($isEnrolled) {
            echo '<div class="alert alert-success">You are already enrolled in this batch.</div>
                  <a href="Student/watchcourse.php?course_id= '.$row['course_id'].'" class="btn btn-primary">View Content</a>';
          } else if($hasAccess) {
            echo '<form action="enrollBatch.php" method="POST" class="d-inline">
                    <input type="hidden" name="batch_id" value="'.$batch_id.'">
                    <button type="submit" class="btn btn-success text-white font-weight-bolder float-right">Enroll Now</button>
                  </form>';
          } else {
            echo '<form action="checkout.php" method="POST" class="d-inline">
                    <input type="hidden" name="id" value="'.$row['course_id'].'">
                    <button type="submit" class="btn btn-primary text-white font-weight-bolder float-right">Buy Course</button>
                  </form>';
          }
          
          echo '</div>
                    </div>
                  </div>
                  <div class="col-md-8">
                    <h3>Course Description</h3>
                    <p>'.$row['course_desc'].'</p>
                    
                    <h3>Batch Schedule</h3>
                    <p>This batch will cover the entire course curriculum with a structured learning path.</p>
                    
                    <h3>What You\'ll Learn</h3>
                    <ul>
                      <li>Complete course curriculum</li>
                      <li>Regular practice sessions</li>
                      <li>Personalized feedback</li>
                      <li>Progress tracking</li>
                    </ul>
                  </div>
                </div>';
        } else {
          echo '<div class="alert alert-danger">Invalid batch ID.</div>
                <a href="batches.php" class="btn btn-primary">Go Back</a>';
        }
      } else {
        echo '<div class="alert alert-danger">No batch selected.</div>
              <a href="batches.php" class="btn btn-primary">Go Back</a>';
      }
      ?>
    </div><!-- End Batch Details -->   

<?php 
  // Footer Include from mainInclude 
  include('./mainInclude/footer.php');
?>