<?php
if (!isset($_SESSION)) {
    session_start();
}
define('TITLE', 'Add Batch');
define('PAGE', 'batches');
include('./adminInclude/header.php');
include('../dbConnection.php');

if (isset($_SESSION['is_admin_login'])) {
    $adminEmail = $_SESSION['adminLogEmail'];
} else {
    echo "<script> location.href='../index.php'; </script>";
}
if (isset($_REQUEST['batchSubmitBtn'])) {
    // Checking for Empty Fields
    if (($_REQUEST['batch_name'] == "") || ($_REQUEST['batch_desc'] == "") || ($_REQUEST['batch_time'] == "") || ($_REQUEST['course_id'] == "")) {
        $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Fill All Required Fields </div>';
    } else {
        // Assigning User Values to Variable
        $batch_name = $_REQUEST['batch_name'];
        $batch_desc = $_REQUEST['batch_desc'];
        $batch_time = $_REQUEST['batch_time'];
        $course_id = $_REQUEST['course_id'];

        // Insert batch into database
        $sql = "INSERT INTO course_batches (course_id, batch_name, batch_desc, batch_time) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $course_id, $batch_name, $batch_desc, $batch_time);
        
        if ($stmt->execute() == TRUE) {
            $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert"> Batch Added Successfully </div>';
        } else {
            $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert"> Unable to Add Batch </div>';
        }
    }
}
?>
<div class="col-sm-6 mt-5 mx-3 jumbotron">
    <h3 class="text-center">Add New Batch</h3>
    <?php if (isset($msg)) {
        echo $msg;
    } ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="course_id">Course</label>
            <select class="form-control" id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php
                $sql = "SELECT * FROM course ORDER BY course_name";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['course_id'] . '">' . $row['course_name'] . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="batch_name">Batch Name</label>
            <input type="text" class="form-control" id="batch_name" name="batch_name" required>
        </div>
        <div class="form-group">
            <label for="batch_desc">Batch Description</label>
            <textarea class="form-control" id="batch_desc" name="batch_desc" row=2 required></textarea>
        </div>
        <div class="form-group">
            <label for="batch_time">Timings</label>
            <input type="text" class="form-control" id="batch_time" name="batch_time" required>
        </div>
        <!-- <div class="form-group">
            <label for="batch_img">Batch Image</label>
            <input type="file" class="form-control-file" id="batch_img" name="batch_img" required>
        </div> -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary" id="batchSubmitBtn" name="batchSubmitBtn">Submit</button>
            <a href="batches.php" class="btn btn-secondary">Close</a>
        </div>
    </form>
</div>
</div> <!-- div Row close from header -->
</div> <!-- div Conatiner-fluid close from header -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.course-checkbox');
    const totalPriceSpan = document.getElementById('totalPrice');

    function updateTotalPrice() {
        let total = 0;
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                total += parseFloat(checkbox.dataset.price);
            }
        });
        totalPriceSpan.textContent = total.toFixed(2);
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateTotalPrice);
    });
});
</script>

<?php
include('./adminInclude/footer.php');
?>