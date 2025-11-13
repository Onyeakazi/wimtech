<?php 
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
    }
    $query = "SELECT * FROM team WHERE id = '$id' ";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    $id = $row['id'];
    $full_name = $row['full_name'];
    $role = $row['role'];
    $facebook = $row['facebook'];
    $gmail = $row['gmail'];
    $linkedin = $row['linkedin'];
    $image = $row['image'];

  if(isset($_POST['submit'])) {  // Changed from 'submit' to 'update'
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    $facebook = $_POST['facebook'];
    $gmail = $_POST['gmail'];
    $linkedin = $_POST['linkedin'];

    // Check if a new image file was uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        // Move the uploaded file
        if (move_uploaded_file($image_tmp, "assets/images/$image")) {
            // Prepare update query including new image
            $query = "UPDATE team SET full_name = '{$full_name}', image = '{$image}', role = '{$role}', facebook = '{$facebook}', gmail = '{$gmail}', linkedin = '{$linkedin}' WHERE id = {$id}";
        } else {
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to move uploaded file. Please try again.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                  </script>';
            return;
        }
    } else {
        // No new media uploaded, keep the old media
        $query = "UPDATE team SET full_name = '{$full_name}', role = '{$role}', facebook = '{$facebook}', gmail = '{$gmail}', linkedin = '{$linkedin}'  WHERE id = {$id}";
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
                    window.location.href = "team";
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
                    window.location.href = "team";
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
                </span> Edit Team Member
            </h2>
        </div>

        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <form class="forms-sample" method="post" enctype="multipart/form-data" class="row g-3">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="full name">Full Name</label>
                                        <input type="text" class="form-control" id="full name" placeholder="Full Name" name="full_name" value="<?php echo $full_name ?>">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="email">Gmail Address</label>
                                        <input type="email" class="form-control" id="email" placeholder="Gmail Address" name="gmail" value="<?php echo $gmail ?>">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="facebook">Facebook Url</label>
                                        <input type="facebook" class="form-control" id="facebook" placeholder="Facebook Url" name="facebook" value="<?php echo $facebook ?>">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="linkedin">Linkedin Url</label>
                                        <input type="linkedin" class="form-control" id="linkedin" placeholder="Linkedin Url" name="linkedin" value="<?php echo $linkedin ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- Preview for image -->
                                        <img src="assets/images/<?php echo $image ?>" alt="Profile" id="image-preview" width="170">
                                        <!-- Actual file input -->
                                        <input type="file" name="image" id="file-input" class="file-upload-default" accept="image/*,video/*" onchange="previewMedia(event)">
                                        
                                        <div class="input-group col-xs-12">
                                            <input type="text" class="form-control file-upload-info" id="file-name-display" disabled placeholder="Upload Image" hidden>
                                            <span class="input-group-append">
                                                <!-- Trigger button for file input -->
                                                <button class="file-upload-browse btn btn-gradient-primary" type="button" onclick="document.getElementById('file-input').click()"><i class="mdi mdi-upload btn-icon-prepend"></i> Upload</button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="role">Role / Skill</label>
                                        <input type="role" class="form-control" id="role" placeholder="Role" name="role" value="<?php echo $role ?>">
                                    </div>
                                </div>
                                <div class="text-start mt-3">
                                    <button type="submit" name="submit" class="btn btn-gradient-primary me-2">Update Member</button> 
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
