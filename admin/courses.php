<?php include "includes/ad_header.php" ?>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.php -->
    <?php include "includes/topnav.php" ?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.php -->
      <?php include "includes/sidebar.php" ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <h1>Courses</h1>
          <!-- <a href="add_blog"><button type="button" class="btn btn-gradient-primary btn-rounded btn-fw my-2">Add Post </button></a> -->
          <?php 
            if(isset($_GET['source'])) {
              $source = $_GET['source'];
            }else {
              $source = '';
            }

            switch($source){
              case 'add_course':
              include "includes/add_course.php";
              break;

              case 'edit_course':
              include "includes/edit_course.php";
              break;

              default:
              include "includes/view_courses.php";
              break;
            }
          ?>
    <!-- content-wrapper ends -->
    <!-- partial:partials/_footer.html -->
<?php include "includes/ad_footer.php" ?>