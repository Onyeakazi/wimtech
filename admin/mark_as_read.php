<?php
include ("../includes/db.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $update = "UPDATE messages SET is_read = 1 WHERE id = $id";
    mysqli_query($con, $update);

    // Redirect to Gmail
    header("Location: https://mail.google.com/mail/u/0/#inbox");
    exit();
}
?>
