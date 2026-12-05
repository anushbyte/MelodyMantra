<?php 
if(!isset($_SESSION)){ 
  session_start(); 
}

define('PAGE', 'batches');
define('TITLE', 'Edit Batch');

include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(!isset($_SESSION['is_admin_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

// Fetch batch details when page loads
if(isset($_REQUEST['batch_id'])) {
    $sql = "SELECT * FROM course_batches WHERE course_batch_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_REQUEST['course_batch_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $batch_name = $row['batch_name'];
        $batch_desc = $row['batch_desc'];
        $batch_time = $row['batch_time'];
        $course_id = $row['course_id'];
    } else {
        echo '<div class="alert alert-danger">Invalid batch ID.</div>';
        exit;
    }
} else {
    echo '<div class="alert alert-warning">No batch selected.</div>';
    exit;
}

if (isset($_REQUEST['updateBtn'])) {
    // Checking for Empty Fields
    if (($_REQUEST['batch_name'] == "") || ($_REQUEST['batch_desc'] == "") || ($_REQUEST['batch_time'] == "") || ($_REQUEST['course_id'] == "")) {
        $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Fill All Required Fields </div>';
    } else {
        // Assigning User Values to Variable
        $batch_id = $_REQUEST['batch_id'];
        $batch_name = $_REQUEST['batch_name'];
        $batch_desc = $_REQUEST['batch_desc'];
        $batch_time = $_REQUEST['batch_time'];
        $course_id = $_REQUEST['course_id'];

        // Update batch in database
        $sql = "UPDATE course_batches SET course_id = ?, batch_name = ?, batch_desc = ?, batch_time = ? WHERE batch_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssi", $course_id, $batch_name, $batch_desc, $batch_time, $batch_id);
        
        if ($stmt->execute() == TRUE) {
            $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert"> Batch Updated Successfully </div>';
        } else {
            $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert"> Unable to Update Batch </div>';
        }
    }
}
?>

<div class="col-sm-6 mt-5 mx-3 jumbotron">
    <h3 class="text-center">Edit Batch</h3>
    <?php if (isset($msg)) {
        echo $msg;
    } ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="batch_id" value="<?php echo $_REQUEST['batch_id']; ?>">
        <div class="form-group">
            <label for="course_id">Course</label>
            <select class="form-control" id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php
                $sql = "SELECT * FROM course ORDER BY course_name";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['course_id'] . '"' . ($row['course_id'] == $course_id ? ' selected' : '') . '>' . $row['course_name'] . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="batch_name">Batch Name</label>
            <input type="text" class="form-control" id="batch_name" name="batch_name" value="<?php echo $batch_name; ?>" required>
        </div>
        <div class="form-group">
            <label for="batch_desc">Batch Description</label>
            <textarea class="form-control" id="batch_desc" name="batch_desc" row=2 required><?php echo $batch_desc; ?></textarea>
        </div>
        <div class="form-group">
            <label for="batch_time">Duration</label>
            <input type="text" class="form-control" id="batch_time" name="batch_time" value="<?php echo $batch_time; ?>" required>
        </div>
        <!-- <div class="form-group">
            <label for="batch_img">Batch Image</label>
            <input type="file" class="form-control-file" id="batch_img" name="batch_img" required>
        </div> -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary" id="updateBtn" name="updateBtn">Update</button>
            <a href="batches.php" class="btn btn-secondary">Close</a>
        </div>
    </form>
</div>

<?php include('./adminInclude/footer.php'); ?> 