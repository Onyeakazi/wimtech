<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th> S/N <i class="mdi mdi-chevron-down"></i></th>
                <th> Title <i class="mdi mdi-chevron-down"></i></th>
                <th> Blog Image <i class="mdi mdi-chevron-down"></i></th>
                <th> Category <i class="mdi mdi-chevron-down"></i></th>
                <th> Date <i class="mdi mdi-chevron-down"></i></th>
                <th> Action <i class="mdi mdi-chevron-down"></i></th>
            </tr>
            </thead>
            <tbody>
            <?php 
                // Pagination configuration
                $limit = 10; // Number of items per page
                $page = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number
                $start = ($page - 1) * $limit; // Starting index for the results

                $query = "SELECT * FROM blog ORDER BY id DESC LIMIT $start, $limit";
                $result = mysqli_query($con, $query);
                $serial_number = $start + 1;

                while ($row = mysqli_fetch_assoc($result)) {
                $id = $row["id"];
                $title = $row['title'];
                $image = $row['image'];
                $date = $row['date'];
                $category = $row['category'];

                echo "<tr>";
                echo "<td scope='row'>$serial_number</td>";
                echo "<td>$title</td>";
                echo "<td> <img style='border-radius:0px; width:150px; height:90px' src='assets/images/$image' alt='image'/> </td>";
                echo "<td> $category </td>";
                echo "<td> $date </td>";
                echo "<td><a type='button' class='btn btn-outline-secondary btn-rounded btn-icon' href='blog?source=edit_blog&id={$id}'><i class='fa fa-pen-to-square mt-2'></i></a>";
                echo "<td><button type='button' class='btn btn-outline-secondary btn-rounded btn-icon' href='javascript:void(0);' onclick='confirmDelete({$id})'><i class='fa fa-trash'></i>";
                echo "</tr>";
                
                $serial_number++;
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
            $query = "DELETE FROM blog WHERE id = {$id} ";
            $delete_query = mysqli_query($con, $query);
            header("Location: blog");
            }
        ?>
        </div>
    </div>
    </div>
</div>