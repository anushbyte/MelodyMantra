<?php

include('./dbConnection.php');
// Header Include from mainInclude 
include('./mainInclude/header.php');
?>
<!-- Start Video Background-->
<div class="container-fluid remove-vid-marg">
  <div class="vid-parent">
    <video playsinline autoplay muted loop>
      <source src="video/ban.mp4" />
    </video>
    <div class="vid-overlay"></div>
  </div>
  <div class="vid-content">
    <h1 class="my-content">Welcome to MelodyMantra</h1>
    <small class="my-content">Where Melodies meet devotion and discipline like a Mantra</small><br />
    <?php
    if (!isset($_SESSION['is_login'])) {
      echo '<a class="btn btn-danger mt-3" href="#login" data-toggle="modal" data-target="#stuRegModalCenter">Get Started</a>';
    } else {
      echo '<a class="btn btn-primary mt-3" href="student/studentProfile.php">My Profile</a>';
    }
    ?>

  </div>
</div> <!-- End Video Background -->



<div class="container mt-5"> <!-- Start Most Popular Course -->
  <h1 class="text-center">Popular Course</h1>
  <div class="card-deck mt-4"> <!-- Start Most Popular Course 1st Card Deck -->
    <?php
    $sql = "SELECT * FROM course LIMIT 3";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $course_id = $row['course_id'];
        echo '
            <a href="coursedetails.php?course_id=' . $course_id . '" class="btn" style="text-align: left; padding:0px; margin:0px;">
              <div class="card">
                <img src="' . str_replace('..', '.', $row['course_img']) . '" class="card-img-top" alt="Guitar" />
                <div class="card-body">
                  <h5 class="card-title">' . $row['course_name'] . '</h5>
                 
                </div>
                <div class="card-footer">
                  <p class="card-text d-inline">Price: <small><del>&#8377 ' . $row['course_original_price'] . '</del></small> <span class="font-weight-bolder">&#8377 ' . $row['course_price'] . '<span></p> <a class="btn btn-primary text-white font-weight-bolder float-right" href="coursedetails.php?course_id=' . $course_id . '">Enroll</a>
                </div>
              </div>
            </a>  ';
      }
    }
    ?>
  </div> <!-- End Most Popular Course 1st Card Deck -->
  <div class="card-deck mt-4"> <!-- Start Most Popular Course 2nd Card Deck -->
    <?php
    $sql = "SELECT * FROM course LIMIT 3,3";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $course_id = $row['course_id'];
        echo '
                <a href="coursedetails.php?course_id=' . $course_id . '"  class="btn" style="text-align: left; padding:0px;">
                  <div class="card">
                    <img src="' . str_replace('..', '.', $row['course_img']) . '" class="card-img-top" alt="Guitar" />
                    <div class="card-body">
                      <h5 class="card-title">' . $row['course_name'] . '</h5>
                     
                    </div>
                    <div class="card-footer">
                      <p class="card-text d-inline">Price: <small><del>&#8377 ' . $row['course_original_price'] . '</del></small> <span class="font-weight-bolder">&#8377 ' . $row['course_price'] . '<span></p> <a class="btn btn-primary text-white font-weight-bolder float-right" href="#">Enroll</a>
                    </div>
                  </div>
                </a>  ';
      }
    }
    ?>
  </div> <!-- End Most Popular Course 2nd Card Deck -->
  <div class="text-center m-2">
    <a class="btn btn-danger btn-sm" href="courses.php">View All Course</a>
  </div>
</div> <!-- End Most Popular Course -->

<?php
// Contact Us
include('./contact.php');
?>



<div class="container-fluid bg-danger"> <!-- Start Social Follow -->
  <div class="row text-white text-center p-1">
    <div class="col-sm">
      <a class="text-white social-hover" href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
    </div>
    <div class="col-sm">
      <a class="text-white social-hover" href="#"><i class="fab fa-twitter"></i> Twitter</a>
    </div>
    <div class="col-sm">
      <a class="text-white social-hover" href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
    </div>
    <div class="col-sm">
      <a class="text-white social-hover" href="#"><i class="fab fa-instagram"></i> Instagram</a>
    </div>
  </div>
</div> <!-- End Social Follow -->

<!-- Start About Section -->
<div class="container-fluid p-4" style="background-color:#E9ECEF">
  <div class="container" style="background-color:#E9ECEF">
    <div class="row text-center">
      <div class="col-sm">
        <h5>About Us</h5>
        <p> At MelodyMantra , we are passionate about bringing the joy of music to learners of all levels.
          Whether you are a beginner taking your first step or an experienced musician looking to refine your skills,
          our platform offers structured, engaging, and high-quality music courses tailored to your needs.</p>
      </div>
      <div class="col-sm">
        <h5>Why Choose Us?</h5>
        <p>Comprehensive Courses</p>
        <p>Expert Guidance</p>
        <p>Flexible Learning</p>
        <p>Practical & Engaging</p>
      </div>
      <div class="col-sm">
        <h5>Contact Us</h5>
        <p>MelodyMantra Pvt Ltd.<br> Inside Lord Indra's Court, <br> IndraLok, SwargLok  <br> Ph. 000000000  <br> Mail : apsara@indra.com </p>
      </div>
    </div>
  </div>
</div> <!-- End About Section -->

<?php
// Footer Include from mainInclude 
include('./mainInclude/footer.php');
?>