<?php 
  if(isset($_POST['submit'])) {  // Changed from 'submit' to 'update'
    $title = $_POST['title'];
    $about = mysqli_real_escape_string($con, $_POST['about']);
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    if (move_uploaded_file($image_tmp, "assets/images/$image")) {
        $query = "INSERT INTO courses(title, image, price, duration, about) ";
        $query .= "VALUES('{$title}', '{$image}', '{$price}', '{$duration}', '{$about}' )";

        $result = mysqli_query($con, $query);

        if ($result) {
            echo '<script>
                    Swal.fire({
                        title: "Success!",
                        text: "Course uploaded successfully.",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "courses.php";
                    });
                </script>';
        } else {
            // Error handling for SQL query failure
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to upload course. Please try again. Error: ' . mysqli_error($con) . '",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "courses.php"; 
                    });
                </script>';
        }
    } else {
        // Error handling for file upload failure
        echo '<script>
                Swal.fire({
                    title: "Error!",
                    text: "Failed to move uploaded file. Please try again.",
                    icon: "error",
                    confirmButtonText: "OK"
                }).then(() => {
                    window.location.href = "courses.php";
                });
            </script>';
    }
  }
?>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h2 class="page-title">
                <span class="page-title bg-gradient-primary text-white me-2">
                </span> Add A New Course
            </h2>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Fill In Course Details</h4>
                    <form class="forms-sample" method="post" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Course Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputUsername2" name="title">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Course Duration</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputEmail2" name="duration">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputMobile" class="col-sm-3 col-form-label">Course Price</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="exampleInputMobile" name="price">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputPassword2" class="col-sm-3 col-form-label">About Course</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" rows="7" name="about" id="exampleInputPassword2"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <!-- Preview for image -->
                            <img src="assets/images/image placeholder.jpeg" class="mb-2" alt="Profile" id="image-preview" width="180">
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
