<?php
  include('./dbConnection.php');
  // Header Include from mainInclude 
  include('./mainInclude/header.php'); 
?>  
    <div class="container-fluid bg-dark"> <!-- Start Course Page Banner -->
      <div class="row">
        <img src="./image/Cban.jpg" alt="courses" style="height:200px; width:100%; object-fit:cover; box-shadow:10px;"/>
      </div> 
    </div> <!-- End Course Page Banner -->

    <div class="container mt-5"> <!-- Start Course Details -->
      <?php
      if(isset($_GET['course_id'])){
        $course_id = $_GET['course_id'];
        $_SESSION['course_id'] = $course_id;
        
        // Get course details
        $sql = "SELECT * FROM course WHERE course_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){ 
          $course = $result->fetch_assoc();
          echo '<div class="row">
                  <div class="col-md-4">
                    <img src="'.str_replace('..', '.', $course['course_img']).'" class="card-img-top" alt="'.$course['course_name'].'" />
                  </div>
                  <div class="col-md-8">
                    <div class="card-body">
                      <h5 class="card-title">'.$course['course_name'].'</h5>
                      <p class="card-text">'.$course['course_desc'].'</p>
                      <p class="card-text">Duration: '.$course['course_duration'].'</p>
                      <p class="card-text">Author: '.$course['course_author'].'</p>
                    </div>
                  </div>
                </div>';

          // Get available batches for this course
          echo '<div class="row mt-5">
                  <div class="col-12">
                    <h3>Available Batches</h3>
                    <div class="row">';
          
          $sql = "SELECT * FROM course_batches WHERE course_id = ?";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("i", $course_id);
          $stmt->execute();
          $result = $stmt->get_result();
          
          if($result->num_rows > 0) {
            while($batch = $result->fetch_assoc()) {
              echo '<div class="col-sm-4 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <h5 class="card-title">'.$batch['batch_name'].'</h5>
                          <p class="card-text">'.$batch['batch_desc'].'</p>
                          <p class="card-text">Timing: '.$batch['batch_time'].'</p>
                          <a href="batchdetails.php?batch_id='.$batch['course_batch_id'].'" class="btn btn-primary">View Details</a>
                        </div>
                      </div>
                    </div>';
            }
          } else {
            echo '<div class="col-12">
                    <div class="alert alert-info">No batches available for this course at the moment.</div>
                  </div>';
          }
          
          echo '</div>
                </div>';
        } else {
          echo '<div class="alert alert-danger">Invalid course ID.</div>';
        }
      } else {
        echo '<div class="alert alert-warning">No course selected.</div>';
      }
      ?>
    </div><!-- End Course Details -->   

<?php 
  // Footer Include from mainInclude 
  include('./mainInclude/footer.php'); 
?>  
