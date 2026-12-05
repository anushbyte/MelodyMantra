<?php
  include('./dbConnection.php');
  // Header Include from mainInclude 
  include('./mainInclude/header.php'); 
?>  
     <div class="container-fluid bg-dark"> <!-- Start Batch Page Banner -->
      <div class="row">
        <img src="./image/Cban.jpg" alt="batches" style="height:500px; width:100%; object-fit:cover; box-shadow:10px;"/>
      </div> 
    </div> <!-- End Batch Page Banner -->

    <div class="container mt-5"> <!-- Start All Batches -->
      <h1 class="text-center">Explore Course Batches</h1>
      <div class="row mt-4"> <!-- Start All Batches Row -->
        <?php
        $sql = "SELECT c.course_id, c.course_name, cb.* 
                FROM course c
                LEFT JOIN course_batches cb ON c.course_id = cb.course_id
                WHERE cb.batch_status = 1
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
            
            $batch_id = $row['course_batch_id'];
            echo '<div class="col-sm-4 mb-4">
                    <div class="card">
                      <a href="batchdetails.php?batch_id='.$batch_id.'" class="btn" style="text-align: left; padding:0px;">
                        <img src="'.str_replace('..', '.', $row['batch_img']).'" class="card-img-top" alt="Batch Image" />
                        <div class="card-body">
                          <h5 class="card-title">'.$row['batch_name'].'</h5>
                          <p class="card-text">'.$row['batch_desc'].'</p>
                          <p class="card-text">Duration: '.$row['batch_duration'].'</p>
                          <p class="card-text d-inline">Price: <small><del>&#8377 '.$row['batch_original_price'].'</del></small> <span class="font-weight-bolder">&#8377 '.$row['batch_price'].'<span></p>
                          <a class="btn btn-primary text-white font-weight-bolder float-right" href="batchdetails.php?batch_id='.$batch_id.'">View Details</a>
                        </div>
                      </a>
                    </div>
                  </div>';
          }
          echo '</div></div>'; // Close last course's batches
        } else {
          echo '<div class="col-12 text-center"><h3>No batches available at the moment.</h3></div>';
        }
        ?>
      </div><!-- End All Batches Row -->
    </div><!-- End All Batches -->   
     
<?php 
  // Contact Us
  include('./contact.php'); 
?> 

<?php 
  // Footer Include from mainInclude 
  include('./mainInclude/footer.php'); 
?>  
