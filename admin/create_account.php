<?php
    session_start();
    include "includes/ad_header.php";

    $emailError = $passwordError = $usernameError = "";
    $username = $email = "";

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Validate username
        if (empty($username)) {
            $usernameError = "Username is required!";
        }

        // Validate email
        if (empty($email)) {
            $emailError = "Email is required!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Email is not valid!";
        } else {
            // Check if email already exists
            $check_email = "SELECT ID FROM user WHERE email = ?";
            $stmt = mysqli_prepare($con, $check_email);
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $emailError = "Email already exists!";
            }
            mysqli_stmt_close($stmt);
        }

        // Only proceed if there are no errors
        if (empty($usernameError) && empty($emailError)) {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO user(username, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password_hashed);

            if (mysqli_stmt_execute($stmt)) {
                echo '<script>
                    Swal.fire({
                        title: "Success!",
                        text: "Account Created, Proceed to Login.",
                        icon: "success",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "login";
                    });
                    </script>';
            } else {
                echo '<script>
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to Create User. Please try again.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    </script>';
            }
            mysqli_stmt_close($stmt);
        }
    }
?>

    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth">
                <div class="row flex-grow">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left p-5">
                            <div class="brand-logo">
                               <div class="brand-logo">
                                <a class="navbar-brand d-flex align-items-center px-4 px-lg-5" style="margin-left: 10rem;">
                                   <img src="../img/wimtech logo.png" alt="">
                                </a>
                            </div>
                            </div>
                            <h4>Create A New Account.</h4>
                            <form class="pt-3" method="post">
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control form-control-lg <?php echo ($usernameError) ? 'is-invalid' : ''; ?>" id="exampleInputEmail1" placeholder="Username" value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES); ?>" required>
                                    <div class="invalid-feedback"><?php echo $usernameError; ?></div>
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg <?php echo ($emailError) ? 'is-invalid' : ''; ?>" id="exampleInputEmail1" placeholder="Email" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>" required>
                                    <div class="invalid-feedback"><?php echo $emailError; ?></div>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg <?php echo ($passwordError) ? 'is-invalid' : ''; ?>" id="exampleInputPassword1" placeholder="Password" required>
                                    <div class="invalid-feedback"><?php echo $passwordError; ?></div>
                                </div>
                                <div class="mt-3">
                                    <button class="btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn" type="submit" name="submit">SIGN IN</button>
                                </div>
                                <div class="text-center mt-4 font-weight-light"> Already have an account? <a href="login" class="text-primary">Login</a></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
