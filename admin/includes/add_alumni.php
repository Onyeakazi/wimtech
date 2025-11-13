<?php 
  if(isset($_POST['submit'])) { 
    $full_name = $_POST['full_name'];
    $skill = $_POST['skill'];
    $review = $_POST['review'];

    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    if (move_uploaded_file($image_tmp, "assets/images/$image")) {
        $query = "INSERT INTO alumni(full_name, image, skill, review) ";
        $query .= "VALUES('{$full_name}', '{$image}', '{$skill}', '{$review}')";

        $result = mysqli_query($con, $query);

        if ($result) {
            echo '<script>
                    Swal.fire({
                        title: "Success!",
                        text: "Review uploaded successfully.",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "alumni";
                    });
                </script>';
        } else {
            // Error handling for SQL query failure
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to upload Review. Please try again. Error: ' . mysqli_error($con) . '",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "alumni"; 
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
                    window.location.href = "alumni";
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
                </span> Alumni Review
            </h2>
        </div>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                    <p class="card-description">Enter Details</p>
                    <form class="forms-sample" method="post" enctype="multipart/form-data" class="row g-3">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="full name">Student Name</label>
                                    <input type="text" class="form-control" id="student name" placeholder="student Name" name="full_name">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="skill">Skill Learnt</label>
                                    <input type="text" class="form-control" id="skill" placeholder="Student Skill" name="skill">
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="review">Student's Review</label>
                                    <textarea name="review" id="" class="form-control" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <!-- Preview for image -->
                                    <img src="assets/images/default.png" alt="Profile" id="image-preview" width="170">
                                    <!-- Actual file input -->
                                    <input type="file" name="image" id="file-input" class="file-upload-default" accept="image/*,video/*" onchange="previewMedia(event)" >
                                    
                                    <div class="input-group col-xs-12">
                                        <input type="text" class="form-control file-upload-info" id="file-name-display" disabled placeholder="Upload Image" hidden>
                                        <span class="input-group-append">
                                            <!-- Trigger button for file input -->
                                            <button class="file-upload-browse btn btn-gradient-primary" type="button" onclick="document.getElementById('file-input').click()"><i class="mdi mdi-upload btn-icon-prepend"></i> Upload</button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-start mt-3">
                                <button type="submit" name="submit" class="btn btn-gradient-primary me-2">Add Review</button> 
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
