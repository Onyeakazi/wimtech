<?php include "includes/ad_header.php" ?>
<?php require "script.php" ?>

<div class="container-scroller">
    <!-- partial:partials/_navbar.php -->
    <?php include "includes/topnav.php"; ?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">

        <!-- 404 Start -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-6" style="margin-top: 100px;">
                        <img width="100" src="assets/images/sent.png" alt="email-sent">
                        <h1 class="mb-4 mt-3">Email Sent Successfully!</h1>
                        <!-- <p class="mb-4">We’re sorry, the page you have looked for does not exist in our website! Maybe go to our home page or try to use a search?</p> -->
                        <a class="btn btn-danger rounded-pill py-3 px-5" style="background-color: red;" href="home">Go Back To Home</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- 404 End -->
    </div>
</div>

<?php include "includes/ad_footer.php" ?>
