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
                <div class="page-header">
                    <h2 class="page-title">
                        <span class="page-title bg-gradient-primary text-white me-2">
                        </span> Edit Team Member
                    </h2>
                </div>
                <?php 
                    if($_SESSION['id']) {
                        $id = $_SESSION['id'];
                        $query = $con->prepare("SELECT * FROM user WHERE id = ?");
                        $query->execute([$id]);
                        $result = $query->get_result();
                        if($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $username = $row['username'];
                            $email = $row['email'];
                        }
                    }
                
                    if(isset($_POST['update'])) {
                        $username = $_POST['username'];
                        $email = $_POST['email'];

                        $query = $con->prepare("UPDATE user SET username = '{$username}', email = '{$email}' WHERE id = '{$id}'");
                        $update = $query->execute();

                        if($update) {
                            echo '<script>
                                    Swal.fire({
                                        title: "Success!",
                                        text: "Account Updated successfully.",
                                        icon: "success",
                                        confirmButtonText: "OK"
                                    }).then(() => {
                                        window.location.href = "edit_account";
                                    });
                                </script>';
                        } else {
                            // Error handling for SQL query failure
                            echo '<script>
                                    Swal.fire({
                                        title: "Error!",
                                        text: "Failed to Update Account. Please try again. Error: ' . mysqli_error($con) . '",
                                        icon: "error",
                                        confirmButtonText: "OK"
                                    }).then(() => {
                                        window.location.href = "edit_account"; 
                                    });
                                </script>';
                        }
                    }
                
                ?>
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <form class="forms-sample" method="post" enctype="multipart/form-data" class="row g-3">
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="full name">Username</label>
                                                <input type="text" class="form-control" id="full name" placeholder="Username" name="username" value="<?php echo $username ?>">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="email">Email Address</label>
                                                <input type="email" class="form-control" id="email" placeholder="Email" name="email" value="<?php echo $email ?>">
                                            </div>
                                        </div>
                                        <div class="text-start mt-3">
                                            <button type="submit" name="update" class="btn btn-gradient-primary me-2">Update Account</button> 
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    <!-- content-wrapper ends -->
    <!-- partial:partials/_footer.html -->
<?php include "includes/ad_footer.php" ?>