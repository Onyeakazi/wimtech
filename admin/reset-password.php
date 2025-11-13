<?php 
    session_start();
    include "includes/ad_header.php";
    require_once 'helpers.php';
    
    $token = $_GET['token'] ?? '';

    $query = $con->prepare("SELECT * FROM user WHERE reset_token = ? AND token_expiry > NOW()");
    $query->execute([$token]);
    $result = $query->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        die("Invalid or expired token.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newPassword = $_POST['password'];
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $id = $user['id'];
        // Update password and clear reset token/expiry
        $update = $con->prepare("UPDATE user SET password = ?, reset_token = NULL, token_expiry = NULL WHERE id = ?");
        $update->execute([$hashedPassword, $id]);

        if($update) {
            echo '<script>
                        Swal.fire({
                            title: "Success!",
                            text: "Your password has been successfully reset. You can now log in with your new password.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            window.location.href = "login";
                        });
                    </script>';
        }
        exit();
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
                            <h4>Recover Password!</h4>
                            <form class="pt-3" method="post">
                                <div class="form-group">
                                    <input type="text" name="password" class="form-control form-control-lg" placeholder="Password">
                                </div>
                                <div class="mt-3">
                                    <button class="btn-block btn-gradient-success btn-lg font-weight-medium auth-form-btn" type="submit" name="submit">RESET</button>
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