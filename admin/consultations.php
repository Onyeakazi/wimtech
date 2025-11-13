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
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                            <th style="font-weight: bold;">Submit data & time</th>
                            <th style="font-weight: bold;">Appt date & time</th>
                            <th style="font-weight: bold;">Client name</th>
                            <th style="font-weight: bold;">Contact</th>
                            </tr>
                        </thead> 
                        <tbody>

                            <!-- Displaying the Consultation Content Dynamically -->
                            <?php 

                                // Pagination configuration
                                $limit = 10; // Number of items per page
                                $page = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number
                                $start = ($page - 1) * $limit; // Starting index for the results

                                $query = "SELECT * FROM bookings ORDER BY id DESC LIMIT $start, $limit ";
                                $query = mysqli_query($con, $query);

                                while ($row = mysqli_fetch_assoc($query)) { 
                                    $clientid = $row['id'];
                                    $submit_date = $row['submit_date'];
                                    $date = $row['date'];
                                    $name = $row['name'];
                                    $email = $row['email'];
                                    $message = $row['message'];
                                    $phone = $row['phone'];
                                    $status = $row['status'];

                                    echo "<tr>";
                                    echo "<td>{$submit_date}</td>";
                                    echo "<td>{$date}</td>";
                                    echo "<td>{$name}</td>";
                                    echo "<td>{$phone}</td>";
                                    echo "<td><button type='button' class='btn btn-gradient-success btn-rounded btn-fw schedule-btn' data-bs-toggle='modal' data-bs-target='#exampleModal{$clientid}' data-email='{$email}' data-message='{$message}' data-status='{$status}'>Schedule</button></td>";
                                    echo "</tr>";

                                    // Modal for each client
                                    echo "<div class='modal fade' id='exampleModal{$clientid}' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>";
                                        echo "<div class='modal-dialog'>";
                                            echo "<div class='modal-content'>";
                                                echo "<div class='modal-header'>";
                                                    echo "<h1 class='modal-title fs-5' id='exampleModalLabel'>CONSULTATION DETAILS</h1>";
                                                    echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                                                echo "</div>";
                                                echo "<form method='POST' action='consultations.php'>";
                                                    echo "<div class='modal-body'>";
                                                        echo "<p style='font-weight: bold;'>EMAIL: <span style='font-weight: lighter;' id='clientEmail{$clientid}'>{$email}</span></p>";
                                                        echo "<p style='font-weight: bold;'>CONSULTATION STATUS: <span style='font-weight: lighter;' id='clientStatus{$clientid}'>";
                                                        echo "<select name='status' class='form-control'> ";
                                                            echo "<option value='unapproved' " . ($status === 'unapproved' ? 'selected' : '') . ">Unapproved</option>";
                                                            echo "<option value='booked' " . ($status === 'booked' ? 'selected' : '') . ">Booked</option>";
                                                        echo "</select>";
                                                        echo "</span></p>";
                                                        echo "<p style='font-weight: bold;'>MESSAGE: <span style='font-weight: lighter;' id='clientMessage{$clientid}'>{$message}</span></p>";
                                                    echo "</div>";
                                                    echo "<div class='modal-footer'>";
                                                        echo "<input type='hidden' name='clientid' value='{$clientid}'>";
                                                        echo "<button type='button' class='btn btn-info' data-bs-dismiss='modal'>Close</button>";
                                                        echo "<a class='btn btn-gradient-danger' href='javascript:void(0);' onclick='confirmConDelete({$clientid})'>Delete</a>";
                                                        echo "<a class='btn btn-gradient-success' href='javascript:void(0);' onclick='confirmUpdate({$clientid})'>Save changes</a>";
                                                    echo "</div>";
                                                echo "</form>";
                                            echo "</div>";
                                        echo "</div>";
                                    echo "</div>";
                                }
                            ?>
                        </tbody>
                    </table>

                    <!-- Pagination start -->
                    <?php
                        // Pagination links
                        $query = "SELECT COUNT(*) AS count FROM bookings";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $total_pages = ceil($row['count'] / $limit);

                        echo "<nav aria-label='Page navigation example' class='mt-4'>";
                        echo "<ul class='pagination justify-content-center'>";
                        if ($page > 1) {
                            echo "<li class='page-item'><a class='page-link' style='color:#0809fa;' href='?page=" . ($page - 1) . "' aria-label='Previous'><span aria-hidden='true'>«</span></a></li>";
                        }
                        for ($i = 1; $i <= $total_pages; $i++) {
                            echo "<li class='page-item mx-3'><a class='page-link' style='color:#0809fa;' href='?page=$i'>$i</a></li>";
                        }
                        if ($page < $total_pages) {
                            echo "<li class='page-item'><a class='page-link' style='color:#0809fa;' href='?page=" . ($page + 1) . "' aria-label='Next'><span aria-hidden='true'>»</span></a></li>";
                        }
                        echo "</ul>";
                        echo "</nav>";
                      ?>
                    <!-- pagination end -->

                    <!-- DELETING THE CONSULTATION -->
                    <?php 
                      if(isset($_GET['delete'])){
                        $id = $_GET['delete'];
                        $query = "DELETE FROM bookings WHERE id = {$id} ";
                        $delete_query = mysqli_query($con, $query);
                        header("Location: consultations.php");
                      }
                    ?>

                    <!--  UPDATING THE CONSULTATION STATUS  -->
                    <?php 
                        if (isset($_GET['update'])) {
                            $client_id = $_GET['update'];

                            // Query to select the booking
                            $query = "SELECT * FROM bookings WHERE id = '$client_id'";
                            // Execute the query
                            $result = mysqli_query($con, $query);
                            // Check if the query returned any rows
                            if (mysqli_num_rows($result) > 0) {
                                // Fetch the row
                                $row = mysqli_fetch_assoc($result);
                                // Check if the status is booked or unapproved
                                if ($row['status'] != 'booked') {
                                    // Update the status to booked
                                    $new_status = 'booked';
                                } elseif ($row['status'] != 'unapproved') {
                                    // Update the status to unapproved
                                    $new_status = 'unapproved';
                                }
                                // Update query
                                $update_query = "UPDATE bookings SET status = '$new_status' WHERE id = '$client_id'";
                                // Execute the update query
                                $update_result = mysqli_query($con, $update_query);
                                // Check if the update was successful
                                if ($update_result) {
                                    echo "<script>
                                        Swal.fire({
                                            title: 'Success!',
                                            text: 'Consultation Updated!',
                                            icon: 'success',
                                            confirmButtonColor: '#07cdae',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            window.location.href = 'consultations.php';
                                        });
                                    </script>";
                                } else {
                                    echo "Error updating status: " . mysqli_error($con);
                                }
                            } else {
                                echo "No booking found for the given client ID.";
                            }
                        }
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
<?php include "includes/ad_footer.php" ?>