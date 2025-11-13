<?php include("../includes/db.php"); ?>
<?php 
ob_start();

// Start session only if it's not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allow access to certain pages without session validation
$allowed_pages = ['login.php', 'register.php', 'forgot-password.php', 'reset-password.php']; // List of pages where session check is skipped
$current_page = basename($_SERVER['PHP_SELF']); // Get current page file name

if (!in_array($current_page, $allowed_pages)) {
    // Check if the user is logged in
    if (!isset($_SESSION['username'])) {
        header("Location: ./login");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php 
      $pageTitle = ucfirst(basename($_SERVER['PHP_SELF'], '.php')); // Capitalizes the first letter
    ?>
    <title><?php echo $pageTitle . ' - Admin Dashboard'; ?></title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../img/wimtech logo.png" />
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.2/dist/sweetalert2.min.css">
    <!-- SweetAlert JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.2/dist/sweetalert2.min.js"></script>

  </head>
  <body> <h1></h1>