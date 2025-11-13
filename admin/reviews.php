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
          <h2 class="card-title">Reviews</h2>

            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th> Reviewer <i class="mdi mdi-chevron-down"></i></th>
                          <th> Client review <i class="mdi mdi-chevron-down"></i></th>
                          <th> Rated <i class="mdi mdi-chevron-down"></i></th>
                          <th> Date <i class="mdi mdi-chevron-down"></i></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                          // Pagination configuration
                          $limit = 10; // Number of items per page
                          $page = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number
                          $start = ($page - 1) * $limit; // Starting index for the results

                          $query = "SELECT * FROM reviews ORDER BY id DESC LIMIT $start, $limit";
                          $result = mysqli_query($con, $query);

                          while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row["id"];
                            $name = $row['name'];
                            $image = $row['image'];
                            $rating = $row['rating'];
                            $message = $row['message'];
                            $review_date = $row['review_date'];

                            echo "<tr>";
                            echo "<td><img src='assets/images/$image' alt='image'/> $name</td>";
                            echo "<td style='width: 200px; white-space: normal;'> $message </td>";
                            echo "<td>";
                              // Generate star icons based on the rating value
                                for ($i = 1; $i <= 5; $i++) {
                                  if ($i <= $rating) {
                                      // If $i is less than or equal to the rating, display a yellow star
                                      echo "<i class='fa fa-star fa-2x' style='color: yellow'></i>";
                                  } else {
                                      // Otherwise, display a gray star
                                      echo "<i class='fa fa-star fa-2x' style='color:rgb(214, 211, 211)'></i>";
                                  }
                                }
                            echo "</td>";
                            echo "<td> $review_date </td>";
                            echo "<td><button type='button' class='btn btn-outline-secondary btn-rounded btn-icon' href='javascript:void(0);' onclick='confirmDelete({$id})'><i class='fa fa-trash'></i>";
                            echo "</tr>";
                          }
                        ?>
                      </tbody>
                    </table>

                    <!-- Pagination start -->
                      <?php
                        // Pagination links
                        $query = "SELECT COUNT(*) AS count FROM reviews";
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

                    <?php 
                       //DELETING THE REVIEW
                      if(isset($_GET['delete'])){
                        $id = $_GET['delete'];
                        $query = "DELETE FROM reviews WHERE id = {$id} ";
                        $delete_query = mysqli_query($con, $query);
                        header("Location: reviews.php");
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