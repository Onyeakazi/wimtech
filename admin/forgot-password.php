<?php 
session_start();
include "includes/ad_header.php";
include "send-forgot-password-mail.php";
require_once 'helpers.php';

// Login Error variables
$emailError = $passwordError = "";

// Handle login
if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $emailError = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Email is not valid!";
    } else {
        // Use mysqli prepared statement
        $stmt = $con->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $id = $user['id'];

            $token = bin2hex(random_bytes(16));
            $token_expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

            $update = $con->prepare("UPDATE user SET reset_token = ?, token_expiry = ? WHERE id = ?");
            $update->bind_param("ssi", $token, $token_expiry, $id);
            $update->execute();

            $reset_link = generateResetLink($token);

            if (sendResetEmail($email, $reset_link)) {
                echo '<script>
                        Swal.fire({
                            title: "Success!",
                            text: "Check your email for a password reset link.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            window.location.href = "forgot-password";
                        });
                    </script>';
            } else {
                echo '<script>
                        Swal.fire({
                            title: "Error!",
                            text: "Something went wrong!",
                            icon: "error",
                            confirmButtonText: "OK"
                        }).then(() => {
                            window.location.href = "forgot-password";
                        });
                    </script>';
            }
        } else {
            // Email not found
            echo '<script>
                    Swal.fire({
                        title: "Error!",
                        text: "If this email exists, a password reset link has been sent.",
                        icon: "error",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.location.href = "forgot-password";
                    });
                </script>';
        }

        $stmt->close();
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
                            <h4>Enter your email address reset password!</h4>
                            <form class="pt-3" method="post">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg <?php echo ($emailError) ? 'is-invalid' : ''; ?>" id="exampleInputEmail1" placeholder="Email" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>">
                                    <div class="invalid-feedback"><?php echo $emailError; ?></div>
                                </div>
                                <div class="mt-3">
                                    <button class="btn-block btn-gradient-success btn-lg font-weight-medium auth-form-btn" type="submit" name="submit">RESET</button>
                                </div>
                                <div class="my-2 d-flex justify-content-between align-items-center">
                                    <a href="login" class="auth-link text-black">Login</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
      </div>
