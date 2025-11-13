<?php 

    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }
    $query = "SELECT * FROM courses WHERE id = '$id' ";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    $id = $row['id'];
    $title = $row['title'];
    $about = $row['about'];
    $duration = $row['duration'];
    $price = $row['price'];
    $image = $row['image'];

    if(isset($_POST['submit'])) {  
        $title = $_POST['title'];
        $about = $_POST['about'];
        $duration = $_POST['duration'];
        $price = $_POST['price'];

        if(!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];


            if (move_uploaded_file($image_tmp, "assets/images/$image")) {
                $query = "UPDATE courses SET title = '{$title}', image = '{$image}', price = '{$price}', duration = '{$duration}', about = '{$about}' WHERE id = {$id}";
        
            } else {
                // Error handling for file upload failure
                echo '<script>
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to move uploaded file. Please try again.",
                            icon: "error",
                            confirmButtonText: "OK"
                        })
                    </script>';
                return;
            }
        } else {
            $query = "UPDATE courses SET title = '{$title}', image = '{$image}', price = '{$price}', duration = '{$duration}', about = '{$about}' WHERE id = {$id}";
        }

        // Execute the update query
        $result = mysqli_query($con, $query);
        if ($result) {
            echo '<script>
                    Swal.fire({
                        title: "Success!",
                        text: "Updated successfully.",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "courses";
                    });
                </script>';
        } else {
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to Update. Error: ' . mysqli_error($con) . '",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "courses";
                    });
                </script>';
        }
    }
?>


        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add A New Course</h4>
                    <form class="forms-sample" method="post" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Course Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputUsername2" name="title" value="<?php echo $title ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Course Duration</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputEmail2" name="duration" value="<?php echo $duration ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputMobile" class="col-sm-3 col-form-label">Course Price</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputMobile" name="price" value="<?php echo $price ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputPassword2" class="col-sm-3 col-form-label">About Course</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" rows="7" name="about" id="exampleInputPassword2"><?php echo $about ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                                <!-- Preview for image -->
                                <img src="assets/images/<?php echo $image ?>" class="mb-2" alt="Profile" id="image-preview" width="180">
                                <!-- Actual file input -->
                                <input type="file" name="image" id="file-input" class="file-upload-default" accept="image/*,video/*" onchange="previewMedia(event)">
                                
                                <div class="input-group" style="width: 28rem;">
                                    <!-- <input type="text" class="form-control file-upload-info" id="file-name-display" disabled placeholder="Upload Image"> -->
                                    <span class="input-group-append">
                                        <!-- Trigger button for file input -->
                                        <button id="btn" class="file-upload-browse btn btn-outline-danger" type="button" onclick="document.getElementById('file-input').click()"><i class="mdi mdi-upload btn-icon-prepend"></i> Upload</button>
                                    </span>
                                </div>
                            </div>
                        <button type="submit" class="btn btn-gradient-primary me-2" name="submit">Add</button>
                        <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
            </div>
        </div>
