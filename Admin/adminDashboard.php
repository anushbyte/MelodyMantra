<?php
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Dashboard');
define('PAGE', 'dashboard');
include('./adminInclude/header.php'); 
include('../dbConnection.php');

 if(isset($_SESSION['is_admin_login'])){
  $adminEmail = $_SESSION['adminLogEmail'];
 } else {
  echo "<script> location.href='../index.php'; </script>";
 }

// Count total courses
$sql = "SELECT COUNT(*) AS total_courses FROM course";
$result = $conn->query($sql);
$totalcourse = $result->fetch_assoc()['total_courses'];

// Count total students
$sql = "SELECT COUNT(*) AS total_students FROM student";
$result = $conn->query($sql);
$totalstu = $result->fetch_assoc()['total_students'];

// Count total sold courses
$sql = "SELECT COUNT(*) AS total_sold_courses FROM student_course_access";
$result = $conn->query($sql);
$total_sold_courses = $result->fetch_assoc()['total_sold_courses'];

?>
  <div class="col-sm-9 mt-5">
    <div class="row mx-5 text-center">
      <div class="col-sm-4 mt-5">
        <div class="card text-white bg-danger mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Courses</div>
          <div class="card-body">
            <h4 class="card-title">
              <?php echo $totalcourse; ?>
            </h4>
            <a class="btn text-white" href="courses.php">View</a>
          </div>
        </div>
      </div>
      <div class="col-sm-4 mt-5">
        <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Students</div>
          <div class="card-body">
            <h4 class="card-title">
              <?php echo $totalstu; ?>
            </h4>
            <a class="btn text-white" href="students.php">View</a>
          </div>
        </div>
      </div>
      <div class="col-sm-4 mt-5">
        <div class="card text-white bg-info mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Sold Courses</div>
          <div class="card-body">
            <h4 class="card-title">
              <?php echo $total_sold_courses; ?>
            </h4>
            <a class="btn text-white" href="generateReport.php">View Report</a>
          </div>
        </div>
      </div>
    </div>
    <div class="mx-5 mt-5 text-center">
      <!--Table-->
      <p class=" bg-dark text-white p-2">Course Orders</p>
      <?php
      $sql = "SELECT sca.*, s.stu_email, c.course_name 
              FROM student_course_access sca
              INNER JOIN student s ON sca.stu_id = s.stu_id
              INNER JOIN course c ON sca.course_id = c.course_id";
      $result = $conn->query($sql);
      if($result->num_rows > 0){
  echo '<table class="table">
    <thead>
    <tr>
      <th scope="col">Student Email</th>
      <th scope="col">Course Name</th>
      <th scope="col">Access Date</th>
      <th scope="col">Action</th>
    </tr>
    </thead>
    <tbody>';
    while($row = $result->fetch_assoc()){
    echo '<tr>';
      echo '<td>'.$row["stu_email"].'</td>';
      echo '<td>'.$row["course_name"].'</td>';
      echo '<td>'.$row["access_date"].'</td>';
      echo '<td><form action="" method="POST" class="d-inline"><input type="hidden" name="id" value='. $row["access_id"] .'><button type="submit" class="btn btn-secondary" name="delete" value="Delete"><i class="far fa-trash-alt"></i></button></form></td>';
      echo '</tr>';
    }
  echo '</tbody>
  </table>';
  } else {
    echo "0 Result";
  }
  if(isset($_REQUEST['delete'])){
    $sql = "DELETE FROM student_course_access WHERE access_id = {$_REQUEST['id']}";
    if($conn->query($sql) === TRUE){
      // echo "Record Deleted Successfully";
      // below code will refresh the page after deleting the record
      echo '<meta http-equiv="refresh" content= "0;URL=?deleted" />';
      } else {
        echo "Unable to Delete Data";
      }
   }
  ?>
    </div>
  </div>
  </div>
  </div>
  
  </div>  <!-- div Row close from header -->
 </div>  <!-- div Conatiner-fluid close from header -->
<?php
include('./adminInclude/footer.php'); 
?>