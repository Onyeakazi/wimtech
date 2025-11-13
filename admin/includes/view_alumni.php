<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                        <th>Student Name </th>
                        <th> SKill Learnt </th>
                        <th> Review </th>
                        <th> Action </th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        // Pagination setup
                        $results_per_page = 10;
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;  // Default to the first page
                        }

                        // Calculate the starting row for the query
                        $start_from = ($page - 1) * $results_per_page;

                        // Fetch total number of records
                        $query_total = "SELECT COUNT(*) FROM alumni";
                        $result_total = mysqli_query($con, $query_total);
                        $total_rows = mysqli_fetch_array($result_total)[0];
                        $total_pages = ceil($total_rows / $results_per_page);

                        // Query to fetch only the records for the current page
                        $query = "SELECT * FROM alumni LIMIT $start_from, $results_per_page";
                        $results = mysqli_query($con, $query);

                        // Counter for serial numbers
                        $serial_number = $start_from + 1;
                        
                        while($row = mysqli_fetch_assoc($results)) {
                            $id = $row['id'];
                            $full_name = $row['full_name'];
                            $image = $row['image'];
                            $skill = $row['skill'];
                            $review = $row['review'];

                            // Determine the image path
                            $image_path = 'assets/images/' . $image;
                            $image_to_show = (file_exists($image_path) && !empty($image)) ? $image_path : 'assets/images/default.png';
                            
                            echo "<tr>";
                            echo "<td><img style='width: 80px; height: 80px;' src='$image_to_show' class='me-2' alt='image'> $full_name</td>";
                            echo "<td>$skill</td>";
                            echo "<td>$review</td>";
                            echo "<td><a class='btn btn-gradient-secondary btn-rounded btn-fw' href='alumni?source=edit&id={$id}'>Edit</a></td>";
                            echo "<td><a class='btn btn-gradient-danger btn-rounded btn-fw' href='alumni?delete={$id}'>Remove</a></td>";
                            echo "</tr>";

                            // Increment the serial number
                            $serial_number++;
                        }
                    ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <nav class="mt-2">
                    <ul class="pagination">
                        <?php if($page > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a></li>
                        <?php endif; ?>

                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>

                        <?php if($page < $total_pages): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <!-- End Pagination -->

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
                                    // If the user confirms, redirect to delete the alumni member
                                    window.location.href = "alumni.php?delete_confirmed=' . $id . '";
                                } else {
                                    // If canceled, redirect back to the alumni view page
                                    window.location.href = "alumni.php?source=view";
                                }
                            });
                        </script>';
                    }

                    // Handle the confirmed deletion
                    if (isset($_GET['delete_confirmed'])) {
                        $id = $_GET['delete_confirmed'];

                        // Fetch the media (image) associated with the alumni member
                        $query = "SELECT image FROM alumni WHERE id = $id";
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
                            $query_delete = "DELETE FROM alumni WHERE id = $id";
                            $result_delete = mysqli_query($con, $query_delete);

                            // Check if deletion was successful
                            if ($result_delete) {
                                echo '<script>
                                    Swal.fire({
                                        title: "Success",
                                        text: "alumni and associated image deleted successfully.",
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
                                        text: "Failed to delete alumni from the database. Please try again. Error: ' . mysqli_error($con) . '",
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

                        // Redirect back to the alumni view page after deletion
                        header("Location: alumni.php?source=view");
                        exit(); // Make sure no further script execution occurs after redirection
                    }
                ?>
            </div>
        </div>
    </div>
</div>