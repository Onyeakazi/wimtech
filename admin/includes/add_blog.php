<?php 
    if(isset($_POST['submit'])) {
        $title = trim($_POST['title']);
        $date = trim($_POST['date']);
        $category = trim($_POST['category']);
        $body = trim($_POST['body']);
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        if(move_uploaded_file($image_tmp, "assets/images/$image")) {
            $sql = $con->prepare("INSERT INTO blog (title, date, category, body, image) VALUES (?, ?, ?, ?, ?)");
            $sql->bind_param('sssss', $title, $date, $category, $body, $image);
            $result = $sql->execute();

            if ($result) {
                echo '<script>
                        Swal.fire({
                            title: "Success!",
                            text: "Blog uploaded successfully.",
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
                            text: "Failed to upload Blog. Please try again. Error: ' . mysqli_error($con) . '",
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
    }
        
?>



<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
        <form class="forms-sample" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="exampleInputName1">Ttile</label>
                <input type="text" class="form-control" id="exampleInputName1" placeholder="Title" name="title">
            </div>
            <div class="form-group">
                <label for="Date">Date</label>
                <input type="date" class="form-control" id="exampleInputEmail3" placeholder="Date" name="date">
            </div>
            <div class="form-group">
                <label for="exampleSelectGender">Category</label>
                <select name="category" class="form-control" id="exampleSelectGender">
                    <option>Select Category</option>
                    <option value="Tech Skills">Tech Skills</option>
                    <option value="Study & Work Abroad">Study & Work Abroad</option>
                    <option value="Career & Opportunities">Career & Opportunities</option>
                    <option value="Success Stories">Success Stories</option>
                    <option value="Wimtech Updates">Wimtech Updates</option>
                    <option value="Tech News & Trends">Tech News & Trends</option>
                    <option value="Guides & How-To">Guides & How-To</option>

                </select>
            </div>            
            <div class="form-group">
                <label for="exampleTextarea1">Textarea</label>
                <textarea class="form-control" id="exampleTextarea1" rows="20" name="body"></textarea>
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
                <button type="submit" name="submit" class="btn btn-gradient-primary me-2">Submit</button>
                <button class="btn btn-light">Cancel</button>
            </form>
        </div>
    </div>
</div>