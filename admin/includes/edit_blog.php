<?php 

    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM blog WHERE id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $title = $row['title'];
            $date = $row['date'];
            $category = trim($row['category']);
            $body = $row['body'];
            $image = $row['image'];

        }else {
            // Redirect or show an error if no blog found
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "No blog found with the provided ID.",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "blog";
                    });
                </script>';
            exit;
        }
    }

    if(isset($_POST['update'])) {
        $title = trim($_POST['title']);
        $date = trim($_POST['date']);
        $category = trim($_POST['category']);
        $body = trim($_POST['body']);

        if(!empty( $_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];

            if(move_uploaded_file($image_tmp, "assets/images/$image")) {
                $sql = "UPDATE blog SET title=?, date=?, category=?, body=?, image=? WHERE id = ?";
                $stmt = $con->prepare($sql);
                $stmt->bind_param('sssssi', $title, $date, $category, $body, $image, $id);
    
                if ($stmt->execute()) {
                    echo '<script>
                            Swal.fire({
                                title: "Success!",
                                text: "Blog Updated successfully.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = "blog";
                            });
                        </script>';
                } else {
                    // Error handling for SQL query failure
                    echo '<script>
                            Swal.fire({
                                title: "Error!",
                                text: "Failed to Update Blog. Please try again. Error: ' . mysqli_error($con) . '",
                                icon: "error",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = "blog"; 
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
                            window.location.href = "blog";
                        });
                    </script>';
            }
        }else {
            $sql = "UPDATE blog SET title=?, date=?, category=?, body=? WHERE id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param('ssssi', $title, $date, $category, $body, $id);

            if ($stmt->execute()) {
                    echo '<script>
                            Swal.fire({
                                title: "Success!",
                                text: "Blog Updated successfully.",
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = "blog";
                            });
                        </script>';
                } else {
                    // Error handling for SQL query failure
                    echo '<script>
                            Swal.fire({
                                title: "Error!",
                                text: "Failed to Update Blog. Please try again. Error: ' . mysqli_error($con) . '",
                                icon: "error",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = "blog"; 
                            });
                        </script>';
                }
        }

    }
        
?>



<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <form class="forms-sample" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="exampleInputName1">Ttile</label>
                    <input type="text" class="form-control" id="exampleInputName1" placeholder="Title" name="title" value="<?php echo htmlentities($title); ?>">
                </div>
                <div class="form-group">
                    <label for="Date">Date</label>
                    <input type="date" class="form-control" id="exampleInputEmail3" placeholder="Date" name="date" value="<?php echo htmlentities($date); ?>">
                </div>
                <div class="form-group">
                    <label for="exampleSelectGender">Category</label>
                    <select name="category" class="form-control" id="exampleSelectGender">
                        <option>Select Category</option>
                        <option value="Tech Skills" <?php if ($category == "Tech Skills") echo "selected"; ?>>Tech Skills</option>
                        <option value="Study & Work Abroad" <?php if ($category == "Study & Work Abroad") echo "selected"; ?>>Study & Work Abroad</option>
                        <option value="Career & Opportunities" <?php if ($category == "Career & Opportunities") echo "selected"; ?>>Career & Opportunities</option>
                        <option value="Success Stories" <?php if ($category == "Success Stories") echo "selected"; ?>>Success Stories</option>
                        <option value="Wimtech Updates" <?php if ($category == "Wimtech Updates") echo "selected"; ?>>Wimtech Updates</option>
                        <option value="Tech News & Trends" <?php if ($category == "Tech News & Trends") echo "selected"; ?>>Tech News & Trends</option>
                        <option value="Guides & How-To" <?php if ($category == "Guides & How-To") echo "selected"; ?>>Guides & How-To</option>

                    </select>
                </div>            
                <div class="form-group">
                    <label for="exampleTextarea1">Textarea</label>
                    <textarea class="form-control" id="exampleTextarea1" rows="4" name="body"> <?php echo htmlentities($body); ?></textarea>
                </div>
                <div class="form-group">
                    <!-- Preview for image -->
                    <img src="assets/images/<?php echo htmlentities($image); ?>" class="mb-2" alt="Profile" id="image-preview" width="180">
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
                <button type="submit" name="update" class="btn btn-gradient-primary me-2">Submit</button>
                <button class="btn btn-light">Cancel</button>
            </form>
        </div>
    </div>
</div>