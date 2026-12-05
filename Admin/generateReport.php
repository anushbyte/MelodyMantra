<?php
include('../dbConnection.php');

// Define constants before including the header
define('TITLE', 'Generate Report');
define('PAGE', 'report');

include('adminInclude/header.php');

if(!isset($_SESSION['is_admin_login'])){
    echo "<script> location.href='../index.php'; </script>";
}

?>

<div class="container mt-5">
    <h2>Generate Course Sales Report</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="start_date">Start Date:</label>
            <input type="date" class="form-control" id="start_date" name="start_date" required>
        </div>
        <div class="form-group">
            <label for="end_date">End Date:</label>
            <input type="date" class="form-control" id="end_date" name="end_date" required>
        </div>
        <button type="submit" class="btn btn-primary">Generate Report</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $startDate = $_POST['start_date'];
        $endDate = $_POST['end_date'];

        // Fetch sold courses within the date range
        $sql = "SELECT c.course_name, COUNT(co.course_id) AS total_sales, SUM(c.course_price) AS total_revenue
                FROM course c
                INNER JOIN student_course_access co ON c.course_id = co.course_id
                WHERE co.access_date BETWEEN ? AND ?
                GROUP BY c.course_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<h3 class="mt-4">Sales Report from '.$startDate.' to '.$endDate.'</h3>';
            echo '<table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Total Sales</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>';
            while ($row = $result->fetch_assoc()) {
                echo '<tr>
                        <td>'.$row['course_name'].'</td>
                        <td>'.$row['total_sales'].'</td>
                        <td>₹'.$row['total_revenue'].'</td>
                      </tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<div class="alert alert-info">No sales found for the selected date range.</div>';
        }
    }
    ?>
</div>

<?php include('adminInclude/footer.php'); ?> 