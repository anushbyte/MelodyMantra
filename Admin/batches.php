<?php
if(!isset($_SESSION)){ 
  session_start(); 
}

define('PAGE', 'batches');
define('TITLE', 'Batches');

include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(!isset($_SESSION['is_admin_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit;
}
?>

<div class="col-sm-9 mt-5">
  <div class="row align-items-center">
    <div class="col-sm-4">
      <h3 class="text-center">Course Batches</h3>
    </div>
    <div class="col-sm-4">
      <a href="addbatch.php" class="btn btn-primary mr-3 mt-2">Add New Batch</a>
    </div>
  </div>

  <?php
  $sql = "SELECT c.course_id, c.course_name, cb.* 
          FROM course c
          LEFT JOIN course_batches cb ON c.course_id = cb.course_id
          ORDER BY c.course_name, cb.batch_name";
  $result = $conn->query($sql);
  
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
                  <p class="card-text">Timing: '.$row['batch_time'].'</p>
                  <div class="row">
                    
                    <div class="col-6">
                      <a href="viewbatchdetails.php?batch_id='.$row['course_batch_id'].'" class="btn btn-info mr-3">View</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>';
    }
    echo '</div></div>'; // Close last course's batches
  } else {
    echo '<div class="alert alert-info">No batches available at the moment.</div>';
  }
  ?>
</div>

<?php include('./adminInclude/footer.php'); ?> 