<?php 
session_start();
include "includes/ad_header.php";

// Login Error variables
$emailError = $passwordError = "";

// Handle login
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email)) {
        $emailError = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Email is not valid!";
    }

    if (empty($password)) {
        $passwordError = "Password is required!";
    }

    if (empty($emailError) && empty($passwordError)) {
        // Use prepared statement to prevent SQL injection
        $query = "SELECT * FROM user WHERE email = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify Password
            if (password_verify($password, $row['password'])) {
                echo "Password matches!<br>";
                // Set session and redirect
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                header("Location: home");
                exit();
            } else {
                $passwordError = "Incorrect Password";
            }
        } else {
            $emailError = "No account found with this email!";
        }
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
                                <a class="navbar-brand d-flex align-items-center px-4 px-lg-5" style="margin-left: 10rem;">
                                   <img src="../img/wimtech logo.png" alt="">
                                </a>
                            </div>
                            <h4>Sign in to continue.</h4>
                            <form class="pt-3" method="post">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg <?php echo ($emailError) ? 'is-invalid' : ''; ?>" id="exampleInputEmail1" placeholder="Email" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>">
                                    <div class="invalid-feedback"><?php echo $emailError; ?></div>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg <?php echo ($passwordError) ? 'is-invalid' : ''; ?>" id="exampleInputPassword1" placeholder="Password">
                                    <div class="invalid-feedback"><?php echo $passwordError; ?></div>
                                </div>
                                <div class="mt-3">
                                    <button class="btn-block btn-gradient-success btn-lg font-weight-medium auth-form-btn" type="submit" name="submit">SIGN IN</button>
                                </div>
                                <div class="my-2 d-flex justify-content-between align-items-center">
                                    <a href="forgot-password" class="auth-link text-black">Forgot password?</a>
                                </div>
                                <!-- <div class="text-center mt-4 font-weight-light"> Don't have an account? <a href="create_account" class="text-primary">Create New Account</a></div> -->
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
      </div>
