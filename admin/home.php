<?php include "includes/ad_header.php" ?>
<?php require "script.php" ?>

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
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-primary card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/plane.png" width="250" class="card-img-absolute" alt="plane-image" />
                    <h4 class="font-weight-normal mb-3">Courses <i class="mdi mdi-library-books mdi-24px float-right"></i>
                    </h4>
                    <!-- Querying the datebase to fetch number of booked consultations -->
                    <?php 
                      $query = "SELECT * FROM courses ";
                      $result = mysqli_query($con, $query);
                      $course_count = mysqli_num_rows($result);

                      echo "<h2 class='mb-5'>Our Courses <br> {$course_count}</h2>";
                    ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-secondary card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/plane.png" width="250" class="card-img-absolute" alt="plane-image" />
                    <h4 class="font-weight-normal mb-3">Team <i class="mdi mdi-star mdi-24px float-right"></i>
                    </h4>
                    <!-- Querying the datebase to fetch number of reviews -->
                    <?php 
                      $query = "SELECT * FROM team";
                      $result = mysqli_query($con, $query);
                      $team_count = mysqli_num_rows($result);

                      echo "<h2 class='mb-5'>Team <br> {$team_count}</h2>";
                    ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/plane.png" width="250" class="card-img-absolute" alt="plane-image" />
                    <h4 class="font-weight-normal mb-3">Consultations <i class="mdi mdi-bookmark-outline mdi-24px float-right"></i>
                    </h4>
                    <!-- Querying the datebase to fetch number of booked consultations -->
                    <?php 
                      $query = "SELECT * FROM bookings WHERE status = 'booked' ";
                      $result = mysqli_query($con, $query);
                      $consultation_count = mysqli_num_rows($result);

                      echo "<h2 class='mb-5'>Booked <br> {$consultation_count}</h2>";
                    ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/plane.png" width="250" class="card-img-absolute" alt="plane-image" />
                    <h4 class="font-weight-normal mb-3">Visitors Online <i class="mdi mdi-diamond mdi-24px float-right"></i>
                    </h4>
                    <!-- Querying the datebase to fetch number of booked consultations -->
                    <?php 
                      $query = "SELECT * FROM bookings ";
                      $result = mysqli_query($con, $query);
                      $consultation_count = mysqli_num_rows($result);

                      echo "<h2 class='mb-5'>Total <br>/ Consultations <br> {$consultation_count}</h2>";
                    ?>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <div class="card-body">
                    <img src="assets/images/plane.png" width="250" class="card-img-absolute" alt="plane-image" />
                    <h4 class="font-weight-normal mb-3">Reviews <i class="mdi mdi-star mdi-24px float-right"></i>
                    </h4>
                    <!-- Querying the datebase to fetch number of reviews -->
                    <?php 
                      $query = "SELECT * FROM reviews";
                      $result = mysqli_query($con, $query);
                      $review_count = mysqli_num_rows($result);

                      echo "<h2 class='mb-5'>Active Reviews <br> {$review_count}</h2>";
                    ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- DISPLAYING BOOKED CONSULTATION -->
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Recent Booked Consultations</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th> Name </th>
                            <th> Appt date & time </th>
                            <th> Status </th>
                            <th> Send Mail </th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Querying the datebase to pull consultations that booked -->
                          <?php
                            $query = "SELECT * FROM bookings WHERE status = 'booked' ";
                            $result = mysqli_query($con, $query);

                            while ($row = mysqli_fetch_assoc($result)) {
                              $id = $row['id'];
                              $name = $row['name'];
                              $status = $row['status'];
                              $email = $row['email'];
                              $date = $row['date'];

                              echo "<tr>";
                              echo "<td><img src='assets/images/default.png' class='me-2' alt='image'> {$name}</td>";
                              echo "<td> {$date} </td>";
                              echo "<td><label class='badge badge-gradient-success'>Booked</label></td>";
                              echo "<td><button type='button' class='btn btn-gradient-danger btn-rounded btn-icon' data-bs-toggle='modal' data-email='{$email}' data-name='{$name}' data-bs-target='#exampleModal{$id}'><i class='mdi mdi-email-open'></i></button><td>";
                              echo "</tr>";

                              // Modal for each client
                              echo "<div class='modal fade' id='exampleModal{$id}' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>";
                                echo "<div class='modal-dialog'>";
                                  echo "<div class='modal-content'>";
                                    echo "<div class='modal-header'>";
                                      echo "<h1 class='modal-title fs-5' id='exampleModalLabel' style='color: white; text-align: center; font-size: 100px; font-weight: 700; background: #ff000096 ;padding: 11px; border-radius: 29px;'>SENDING CLIENT OFFICIAL MAIL FOR CONSULTATION</h1>";
                                    echo "</div>";
                                    echo "<form method='POST' action='script.php'>"; // Assuming send_message.php handles the message sending logic
                                      echo "<div class='modal-body'>";
                                        echo "<input type='hidden' name='name' value='{$name}'>";
                                        echo "<input type='hidden' name='date' value='{$date}'>";
                                        echo "<p style='font-weight: bold;'>CLIENT EMAIL TO SEND TO: <span style='font-weight: lighter; margin-left: 10px;' id='clientEmail{$id}'><input class='form-control' name='email' type='text' value='{$email}'/></span></p>";
                                        echo "<p style='font-weight: bold; margin-bottom: 1px;'>DATE: </p>";
                                        echo "<input class='form-control mb-3'  name='date' type='text' value='{$date}'/>";
                                        echo "<p style='font-weight: bold; margin-bottom: 1px;'>DURATION: </p>";
                                        echo "<input class='form-control mb-3'  name='duration' type='text' required/>";
                                        echo "<p style='font-weight: bold; margin-bottom: 1px;'>PLATFORM OR VENUE: </p>";
                                        echo "<input class='form-control mb-3'  name='platform' type='text' required/>";
                                      echo "</div>";
                                      echo "<div class='modal-footer'>";
                                        echo "<input type='hidden' name='clientid' value='{$id}'>";
                                        echo "<button type='button' class='btn btn-info' data-bs-dismiss='modal'>Close</button>";
                                        echo "<input class='btn btn-gradient-success' type='submit' name='submit' value='Send Email'>";
                                         // Submit button to send the message
                                      echo "</div>";
                                    echo "</form>";
                                  echo "</div>";
                                echo "</div>";
                              echo "</div>";
                            }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->

<?php include "includes/ad_footer.php" ?>