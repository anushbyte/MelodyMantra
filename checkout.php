<?php 
include('./dbConnection.php');
session_start();
 if(!isset($_SESSION['stuLogEmail'])) {
  echo "<script> location.href='loginorsignup.php'; </script>";
 } else {
  header("Pragma: no-cache");
  header("Cache-Control: no-cache");
  header("Expires: 0"); 
  $stuEmail = $_SESSION['stuLogEmail'];
  
  // Get course price and details if course ID is provided
  $coursePrice = 0;
  $courseName = '';
  if(isset($_POST['id'])) {
    $course_id = $_POST['id'];
    $sql = "SELECT course_price, course_name FROM course WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $coursePrice = $row['course_price'];
      $courseName = $row['course_name'];
    }
  }
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" type="text/css" href="css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">
    <!-- Custom Style CSS -->
    <link rel="stylesheet" type="text/css" href="./css/style.css" />
    <title>MelodyMantra - Payment</title>
  </head>
  <body>
  <div class="container mt-5">
    <div class="row">
      <div class="col-sm-6 offset-sm-3 jumbotron">
        <h3 class="mb-5 text-center">Course Payment</h3>
        
        <!-- Course Details -->
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Course Details</h5>
            <p class="card-text"><strong>Course Name:</strong> <?php echo $courseName; ?></p>
            <p class="card-text"><strong>Amount:</strong> ₹<?php echo $coursePrice; ?></p>
          </div>
        </div>

        <!-- QR Code Section -->
        <div class="text-center mb-4">
          <h5>Scan QR Code to Pay</h5>
          <img src="image/payment.jpg" alt="Payment QR Code" class="img-fluid mb-3" style="max-width: 200px;">
          <p class="text-muted">Scan this QR code using any UPI payment app</p>
        </div>

        <!-- UTR Form -->
        <form method="post" action="verifyPayment.php">
          <input type="hidden" name="course_id" value="<?php echo $_POST['id']; ?>">
          <div class="form-group">
            <label for="utr_number">Enter UTR Number</label>
            <input type="text" class="form-control" id="utr_number" name="utr_number" 
                   placeholder="Enter 12-digit UTR number" required>
            <small class="form-text text-muted">Please enter the UTR number from your payment receipt</small>
          </div>
          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Submit Payment Details</button>
            <a href="./courses.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>

    <!-- Jquery and Boostrap JavaScript -->
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/popper.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <!-- Font Awesome JS -->
    <script type="text/javascript" src="js/all.min.js"></script>
    <!-- Custom JavaScript -->
    <script type="text/javascript" src="js/custom.js"></script>
  </body>
  </html>
 <?php } ?>

