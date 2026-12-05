<?php
include('../dbConnection.php');

// Define constants before including the header
define('TITLE', 'Payment Verification');
define('PAGE', 'paymentstatus'); // Ensure this matches the header check

include('adminInclude/header.php');

if(!isset($_SESSION['is_admin_login'])){
    echo "<script> location.href='../index.php'; </script>";
}

?>

<div class="col-sm-9 mt-5">
  <!--Table-->
  <p class="bg-dark text-white p-2">Payment Verification</p>
  <?php
    $sql = "SELECT pd.*, s.stu_name, s.stu_email, c.course_name, c.course_price 
            FROM payment_details pd
            INNER JOIN student s ON pd.stu_id = s.stu_id
            INNER JOIN course c ON pd.course_id = c.course_id
            WHERE pd.status = 'pending'
            ORDER BY pd.payment_date DESC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
  ?>
  <div class="table-responsive">
    <table class="table table-hover">
      <thead class="thead-dark">
        <tr>
          <th scope="col">Student Name</th>
          <th scope="col">Email</th>
          <th scope="col">Course</th>
          <th scope="col">Amount</th>
          <th scope="col">UTR Number</th>
          <th scope="col">Payment Date</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()){ 
        ?>
        <tr>
          <td><?php echo $row['stu_name']; ?></td>
          <td><?php echo $row['stu_email']; ?></td>
          <td><?php echo $row['course_name']; ?></td>
          <td>₹<?php echo $row['course_price']; ?></td>
          <td><?php echo $row['utr_number']; ?></td>
          <td><?php echo date('d M Y, h:i A', strtotime($row['payment_date'])); ?></td>
          <td>
            <form action="" method="POST" class="d-inline">
              <input type="hidden" name="payment_id" value="<?php echo $row['payment_id']; ?>">
              <input type="hidden" name="stu_id" value="<?php echo $row['stu_id']; ?>">
              <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
              <button type="submit" class="btn btn-success mr-3" name="verify" value="Verify">
                <i class="fas fa-check"></i> Verify
              </button>
              <button type="submit" class="btn btn-danger" name="reject" value="Reject">
                <i class="fas fa-times"></i> Reject
              </button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } else {
    echo '<div class="alert alert-info">No pending payments to verify.</div>';
  }
  
  if(isset($_REQUEST['verify'])){
    $payment_id = $_REQUEST['payment_id'];
    $stu_id = $_REQUEST['stu_id'];
    $course_id = $_REQUEST['course_id'];
    
    // Update payment status
    $sql = "UPDATE payment_details SET status = 'verified' WHERE payment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    
    // Add course access to student
    $sql = "INSERT INTO student_course_access (stu_id, course_id, access_date) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $stu_id, $course_id);
    
    if($stmt->execute()){
      echo '<div class="alert alert-success">Payment verified and course access granted successfully!</div>';
    } else {
      echo '<div class="alert alert-danger">Unable to verify payment!</div>';
    }
  }
  
  if(isset($_REQUEST['reject'])){
    $payment_id = $_REQUEST['payment_id'];
    
    // Update payment status
    $sql = "UPDATE payment_details SET status = 'rejected' WHERE payment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $payment_id);
    
    if($stmt->execute()){
      echo '<div class="alert alert-success">Payment rejected successfully!</div>';
    } else {
      echo '<div class="alert alert-danger">Unable to reject payment!</div>';
    }
  }
  ?>
</div>
</div>  <!-- div Row close from header -->
</div>  <!-- div Container-fluid close from header -->

<?php
include('./adminInclude/footer.php'); 
?> 