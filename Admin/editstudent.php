<?php 
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Edit Student');
define('PAGE', 'students');
include('./adminInclude/header.php'); 
include('../dbConnection.php');

 if(isset($_SESSION['is_admin_login'])){
  $adminEmail = $_SESSION['adminLogEmail'];
 } else {
  echo "<script> location.href='../index.php'; </script>";
 }
 // Update
 if(isset($_REQUEST['requpdate'])){
  // Checking for Empty Fields
  if(($_REQUEST['stu_id'] == "") || ($_REQUEST['stu_name'] == "") || ($_REQUEST['stu_email'] == "") || ($_REQUEST['stu_pass'] == "")){
   // msg displayed if required field missing
   $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Fill All Required Fields </div>';
  } else {
    // Assigning User Values to Variable
    $sid = $conn->real_escape_string($_REQUEST['stu_id']);
    $sname = $conn->real_escape_string($_REQUEST['stu_name']);
    $semail = $conn->real_escape_string($_REQUEST['stu_email']);
    $spass = $conn->real_escape_string($_REQUEST['stu_pass']);
    
    
   $sql = "UPDATE student SET stu_name = ?, stu_email = ?, stu_pass = ? WHERE stu_id = ?";
   $stmt = $conn->prepare($sql);
   $stmt->bind_param("ssssi", $sname, $semail, $spass, $sid);
   if($stmt->execute()){
     // below msg display on form submit success
     $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert"> Updated Successfully </div>';
    } else {
     // below msg display on form submit failed
     $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert"> Unable to Update </div>';
    }
    $stmt->close();
  }
  }
?>
<div class="col-sm-9 mt-5">
  <div class="mx-5">
    <h3 class="text-center">Update Student Details</h3>
    <?php
    if(isset($_REQUEST['view'])){
      $sql = "SELECT * FROM student WHERE stu_id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $_REQUEST['id']);
      $stmt->execute();
      $result = $stmt->get_result();
      $row = $result->fetch_assoc();
      $stmt->close();
    }
    ?>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="stu_id">ID</label>
        <input type="text" class="form-control" id="stu_id" name="stu_id" value="<?php if(isset($row['stu_id'])) {echo $row['stu_id']; }?>" readonly>
      </div>
      <div class="form-group">
        <label for="stu_name">Name</label>
        <input type="text" class="form-control" id="stu_name" name="stu_name" value="<?php if(isset($row['stu_name'])) {echo $row['stu_name']; }?>">
      </div>
      <div class="form-group">
        <label for="stu_email">Email</label>
        <input type="text" class="form-control" id="stu_email" name="stu_email" value="<?php if(isset($row['stu_email'])) {echo $row['stu_email']; }?>">
      </div>
      <div class="form-group">
        <label for="stu_pass">Password</label>
        <input type="text" class="form-control" id="stu_pass" name="stu_pass" value="<?php if(isset($row['stu_pass'])) {echo $row['stu_pass']; }?>">
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-danger" id="requpdate" name="requpdate">Update</button>
        <a href="students.php" class="btn btn-secondary">Close</a>
      </div>
      <?php if(isset($msg)) {echo $msg; } ?>
    </form>
  </div>
</div>
</div>  <!-- div Row close from header -->
</div>  <!-- div Conatiner-fluid close from header -->

<?php
include('./adminInclude/footer.php'); 
?>