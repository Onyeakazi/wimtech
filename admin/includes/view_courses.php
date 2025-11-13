            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <a href="courses?source=add_course"><button type="button" class="btn btn-gradient-info btn-fw mb-3">Add Course</button></a>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                    <th>S/N</th>
                                    <th> Course Name </th>
                                    <th> Price </th>
                                    <th> Duration </th>
                                    <th> About Course </th>
                                    <th> Actions </th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php 
                                   //Pagination configuration
                                   $limit = 10;
                                   $page = isset($_GET['page']) ? $_GET['page'] : 1;
                                   $start = ($page - 1) * $limit;

                                    $query = "SELECT * FROM courses ORDER BY id DESC LIMIT $start, $limit";
                                    $results = mysqli_query($con, $query);
                                    
                                    // Counter for serial numbers
                                    $serial_number = $start + 1;
                                    while($row = mysqli_fetch_assoc($results)) {
                                        $id = $row['id'];
                                        $title = $row['title'];
                                        $about = $row['about'];
                                        $price = $row['price'];
                                        $duration = $row['duration'];
                                        
                                        echo "<tr>";
                                        echo "<th scope='row'>$serial_number</th>";
                                        echo "<td>$title</td>";
                                        echo "<td>$price</td>";
                                        echo "<td>$duration</td>";

                                            $max_length = 50; // Maximum length of displayed text
                                            $truncated_about = strlen($about) > $max_length ? substr($about, 0, $max_length) . '...' : $about;
                                        echo "<td title='$about'>$truncated_about</td>";

                                        echo "<td><div class='btn-group' role='group' aria-label='Basic example'>
                                                    <a href='courses?source=edit_course&id={$id}'><button type='button' class='btn btn-info'><i class='mdi mdi-grease-pencil'></i></button></a>
                                                    <a href='courses?delete={$id}'><button type='button' class='btn btn-info'><i class='mdi mdi-delete'></i></button></a>
                                                  </div>
                                                </td>";
                                        echo "</tr>";

                                        // Increment the serial number
                                        $serial_number++;
                                    }
                                ?>
                                </tbody>
                            </table>

                            <!-- Pagination start -->
                            <?php
                                // Pagination links
                                $query = "SELECT COUNT(*) AS count FROM courses";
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
                                // Check if the 'delete' parameter exists in the URL
                                if (isset($_GET['delete'])) {
                                    $id = $_GET['delete'];

                                    echo '<script>
                                        Swal.fire({
                                            title: "Are you sure?",
                                            text: "You won\'t be able to revert this!",
                                            icon: "warning",
                                            showCancelButton: true,
                                            confirmButtonColor: "#3085d6",
                                            cancelButtonColor: "#d33",
                                            confirmButtonText: "Yes, delete it!",
                                            cancelButtonText: "Cancel"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                // If the user confirms, redirect to delete the courses member
                                                window.location.href = "courses?delete_confirmed=' . $id . '";
                                            } else {
                                                // If canceled, redirect back to the courses view page
                                                window.location.href = "courses?source=view";
                                            }
                                        });
                                    </script>';
                                }

                                // Handle the confirmed deletion
                                if (isset($_GET['delete_confirmed'])) {
                                    $id = $_GET['delete_confirmed'];

                                    // Fetch the media (image) associated with the courses member
                                    $query = "SELECT image FROM courses WHERE id = $id";
                                    $result = mysqli_query($con, $query);

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        // Get the media file name
                                        $row = mysqli_fetch_assoc($result);
                                        $image = $row['image'];

                                        // Define the path to the image file
                                        $image_path = "assets/images/" . $image;

                                        // Check if the image file exists and delete it
                                        if (file_exists($image_path)) {
                                            unlink($image_path); // Delete the image file from the server
                                        }

                                        // Now delete the record from the database
                                        $query_delete = "DELETE FROM courses WHERE id = $id";
                                        $result_delete = mysqli_query($con, $query_delete);

                                        // Check if deletion was successful
                                        if ($result_delete) {
                                            echo '<script>
                                                Swal.fire({
                                                    title: "Success",
                                                    text: "Courses and associated image deleted successfully.",
                                                    icon: "success",
                                                    position: "top-end",
                                                    showConfirmButton: false,
                                                    timer: 3000
                                                });
                                            </script>';
                                        } else {
                                            echo '<script>
                                                Swal.fire({
                                                    title: "Error",
                                                    text: "Failed to delete courses from the database. Please try again. Error: ' . mysqli_error($con) . '",
                                                    icon: "error",
                                                    position: "top-end",
                                                    showConfirmButton: false,
                                                    timer: 3000
                                                });
                                            </script>';
                                        }
                                    } else {
                                        echo '<script>
                                            Swal.fire({
                                                title: "Error",
                                                text: "Image file not found. Unable to delete.",
                                                icon: "error",
                                                position: "top-end",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>';
                                    }

                                    // Redirect back to the courses view page after deletion
                                    header("Location: courses?source=view");
                                    exit(); // Make sure no further script execution occurs after redirection
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
          <!-- content-wrapper ends -->