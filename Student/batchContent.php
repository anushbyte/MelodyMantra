<?php

define('PAGE', 'mybatches');
define('TITLE', 'Batch Content');

include('../mainInclude/header.php');
include('../dbConnection.php');

if(!isset($_SESSION['is_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

$stuEmail = $_SESSION['stuLogEmail'];
$sql = "SELECT * FROM student WHERE stu_email = '$stuEmail'";
$result = $conn->query($sql);
$row_stu = $result->fetch_assoc();
$stuId = $row_stu['stu_id'];
?>

<div class="container mt-5">
  <div class="row">
    <div class="col-12">
      <?php
      if(isset($_GET['batch_id'])){
        $batch_id = $_GET['batch_id'];
        
        // Check if student is enrolled in this batch
        $sql = "SELECT cb.*, c.course_name, c.course_desc 
                FROM course_batches cb
                INNER JOIN course_batch_enrollments cbe ON cb.course_batch_id = cbe.course_batch_id
                INNER JOIN course c ON cb.course_id = c.course_id
                WHERE cb.course_batch_id = ? AND cbe.stu_id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $batch_id, $stuId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
          $batch = $result->fetch_assoc();
          echo '<div class="jumbotron">
                  <h1 class="display-4">'.$batch['course_name'].' - '.$batch['batch_name'].'</h1>
                  <p class="lead">'.$batch['batch_desc'].'</p>
                  <hr class="my-4">
                  <p>'.$batch['course_desc'].'</p>
                </div>';
          
          // Get course lessons
          $sql = "SELECT * FROM lesson WHERE course_id = ? ORDER BY lesson_id";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("i", $batch['course_id']);
          $stmt->execute();
          $result = $stmt->get_result();
          
          if($result->num_rows > 0) {
            echo '<div class="row">';
            while($lesson = $result->fetch_assoc()) {
              echo '<div class="col-md-4 mb-4">
                      <div class="card h-100">
                        <img src="'.(isset($lesson['lesson_img']) ? str_replace('..', '..', $lesson['lesson_img']) : 'default-image.jpg').'" class="card-img-top" alt="'.(isset($lesson['lesson_name']) ? $lesson['lesson_name'] : 'Lesson Image').'" />
                        <div class="card-body">
                          <h5 class="card-title">'.(isset($lesson['lesson_name']) ? $lesson['lesson_name'] : 'Lesson Name').'</h5>
                          <p class="card-text">'.(isset($lesson['lesson_desc']) ? $lesson['lesson_desc'] : 'No description available.').'</p>
                          <a href="lessonContent.php?lesson_id='.$lesson['lesson_id'].'" class="btn btn-primary">View Lesson</a>
                        </div>
                      </div>
                    </div>';
            }
            echo '</div>';
          } else {
            echo '<div class="alert alert-info">No lessons available for this course yet.</div>';
          }
        } else {
          echo '<div class="alert alert-danger">You are not enrolled in this batch.</div>
                <a href="../batches.php" class="btn btn-primary">Explore Batches</a>';
        }
      } else {
        echo '<div class="alert alert-danger">Invalid batch ID.</div>
              <a href="myBatches.php" class="btn btn-primary">Go Back</a>';
      }
      ?>
    </div>
  </div>
</div>

<?php include('../mainInclude/footer.php'); ?> 