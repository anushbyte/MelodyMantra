<?php
if(!isset($_SESSION)){ 
  session_start(); 
}

define('PAGE', 'mybatches');
define('TITLE', 'My Batches');

include('./stuInclude/header.php'); 
include('../dbConnection.php');

if(!isset($_SESSION['is_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

$stuLogEmail = $_SESSION['stuLogEmail'];
// Get student ID from email
$sql_stu = "SELECT stu_id FROM student WHERE stu_email = '$stuLogEmail'";
$result_stu = $conn->query($sql_stu);
$row_stu = $result_stu->fetch_assoc();
$stuId = $row_stu['stu_id'];

// Get batches using student ID
$sql = "SELECT c.course_name, cb.* 
        FROM course_batches cb
        INNER JOIN course_batch_enrollments cbe ON cb.course_batch_id = cbe.course_batch_id
        INNER JOIN course c ON cb.course_id = c.course_id
        WHERE cbe.stu_id = ?
        ORDER BY c.course_name, cb.batch_name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $stuId);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12">
      <h4 class="mb-4">My Course Batches</h4>
      <?php
      if($result->num_rows > 0) {
        $current_course = '';
        while($row = $result->fetch_assoc()) {
          if($current_course != $row['course_name']) {
            if($current_course != '') {
              echo '</div></div>'; // Close previous course's batches
            }
            $current_course = $row['course_name'];
            echo '<div class="col-12 mb-4">
                    <h3 class="mb-3">'.$current_course.'</h3>
                    <div class="row">';
          }
          
          echo '<div class="col-sm-4 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">'.$row['batch_name'].'</h5>
                      <p class="card-text">'.$row['batch_desc'].'</p>
                      <p class="card-text">Duration: '.$row['batch_time'].'</p>
                      <a href="watchcourse.php?course_id= '.$row['course_id'].'" class="btn btn-primary">View Content</a>
                    </div>
                  </div>
                </div>';
        }
        echo '</div></div>'; // Close last course's batches
      } else {
        echo '<div class="alert alert-info">You have not enrolled in any batches yet.</div>
              <a href="../batches.php" class="btn btn-primary">Explore Batches</a>';
      }
      ?>
    </div>
  </div>
</div>

</div> <!-- div Row close from header -->
</div> <!-- div Container-fluid close from header -->

<?php
include('./stuInclude/footer.php'); 
?> 