<?php 
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Edit Course');
define('PAGE', 'courses');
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
  if(($_REQUEST['course_id'] == "") || ($_REQUEST['course_name'] == "") || ($_REQUEST['course_desc'] == "") || ($_REQUEST['course_author'] == "") || ($_REQUEST['course_duration'] == "") || ($_REQUEST['course_price'] == "") || ($_REQUEST['course_original_price'] == "")){
   // msg displayed if required field missing
   $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Fill All Required Fields </div>';
  } else {
    // Assigning User Values to Variable
    $cid = $conn->real_escape_string($_REQUEST['course_id']);
    $cname = $conn->real_escape_string($_REQUEST['course_name']);
    $cdesc = $conn->real_escape_string($_REQUEST['course_desc']);
    $cauthor = $conn->real_escape_string($_REQUEST['course_author']);
    $cduration = $conn->real_escape_string($_REQUEST['course_duration']);
    $cprice = $conn->real_escape_string($_REQUEST['course_price']);
    $coriginalprice = $conn->real_escape_string($_REQUEST['course_original_price']);
    
    // Handle file upload
    $cimg = $row['course_img']; // Keep existing image by default
    if(isset($_FILES['course_img']) && $_FILES['course_img']['error'] == 0) {
      $cimg = '../image/courseimg/'. $_FILES['course_img']['name'];
      move_uploaded_file($_FILES['course_img']['tmp_name'], $cimg);
    }
    
    $sql = "UPDATE course SET course_name = ?, course_desc = ?, course_author = ?, course_duration = ?, course_price = ?, course_original_price = ?, course_img = ? WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $cname, $cdesc, $cauthor, $cduration, $cprice, $coriginalprice, $cimg, $cid);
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
    <h3 class="text-center">Update Course Details</h3>
    <?php
    if(isset($_REQUEST['view'])){
      $sql = "SELECT * FROM course WHERE course_id = ?";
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
        <label for="course_id">Course ID</label>
        <input type="text" class="form-control" id="course_id" name="course_id" value="<?php if(isset($row['course_id'])) {echo $row['course_id']; }?>" readonly>
      </div>
      <div class="form-group">
        <label for="course_name">Course Name</label>
        <input type="text" class="form-control" id="course_name" name="course_name" value="<?php if(isset($row['course_name'])) {echo $row['course_name']; }?>">
      </div>
      <div class="form-group">
        <label for="course_desc">Course Description</label>
        <textarea class="form-control" id="course_desc" name="course_desc" row=2><?php if(isset($row['course_desc'])) {echo $row['course_desc']; }?></textarea>
      </div>
      <div class="form-group">
        <label for="course_author">Author</label>
        <input type="text" class="form-control" id="course_author" name="course_author" value="<?php if(isset($row['course_author'])) {echo $row['course_author']; }?>">
      </div>
      <div class="form-group">
        <label for="course_duration">Course Duration</label>
        <input type="text" class="form-control" id="course_duration" name="course_duration" value="<?php if(isset($row['course_duration'])) {echo $row['course_duration']; }?>">
      </div>
      <div class="form-group">
        <label for="course_original_price">Course Original Price</label>
        <input type="text" class="form-control" id="course_original_price" name="course_original_price" onkeypress="isInputNumber(event)" value="<?php if(isset($row['course_original_price'])) {echo $row['course_original_price']; }?>">
      </div>
      <div class="form-group">
        <label for="course_price">Course Selling Price</label>
        <input type="text" class="form-control" id="course_price" name="course_price" onkeypress="isInputNumber(event)" value="<?php if(isset($row['course_price'])) {echo $row['course_price']; }?>">
      </div>
      <div class="form-group">
        <label for="course_img">Course Image</label>
        <img src="<?php if(isset($row['course_img'])) {echo $row['course_img']; }?>" alt="courseimage" class="img-thumbnail">     
        <input type="file" class="form-control-file" id="course_img" name="course_img">
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-danger" id="requpdate" name="requpdate">Update</button>
        <a href="courses.php" class="btn btn-secondary">Close</a>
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