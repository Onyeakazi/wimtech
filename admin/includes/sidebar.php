<?php
    $id = $_SESSION['id'];

    $stmt = mysqli_prepare($con, "SELECT * FROM user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result)
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
    <li class="nav-item nav-profile">
        <a href="home" class="nav-link">
        <div class="nav-profile-image">
            <img src="./assets/images/default.png" alt="image">
            <span class="login-status online"></span>
            <!--change to offline or busy as needed-->
        </div>
        <div class="nav-profile-text d-flex flex-column">
            <span class="font-weight-bold mb-2"><?php echo htmlentities($row['username']); ?></span>
            <span class="text-secondary text-small">Administration</span>
        </div>
        <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="home">
        <span class="menu-title">Dashboard</span>
        <i class="mdi mdi-home menu-icon"></i>
        </a>
    </li>
     <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#b-basic" aria-expanded="false" aria-controls="ui-basic">
        <span class="menu-title">Team</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-account-multiple menu-icon"></i>
        </a>
        <div class="collapse" id="b-basic">
        <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="team?source=create">Add a Members</a></li>
            <li class="nav-item"> <a class="nav-link" href="team">View Team</a></li>
        </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="courses">
        <span class="menu-title">Courses</span>
        <i class="mdi mdi-contacts menu-icon"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#b-basic3" aria-expanded="false" aria-controls="ui-basic">
            <span class="menu-title">Alumni</span>
            <i class="menu-arrow"></i>
            <i class="mdi mdi-contact menu-icon"></i>
        </a>
        <div class="collapse" id="b-basic3">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="alumni">View Alumni</a></li>
                <li class="nav-item"> <a class="nav-link" href="alumni?source=create">Add Alumni</a></li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#b-basic2" aria-expanded="false" aria-controls="ui-basic">
            <span class="menu-title">Blog</span>
            <i class="menu-arrow"></i>
            <i class="mdi mdi-lead-pencil menu-icon"></i>
        </a>
        <div class="collapse" id="b-basic2">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="blog">View Blogs</a></li>
                <li class="nav-item"> <a class="nav-link" href="blog?source=add_blog">Write Blog</a></li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="consultations">
        <span class="menu-title">Consultation List</span>
        <i class="menu-icon fa fa-comments"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="reviews">
        <span class="menu-title">Reviews</span>
        <i class="mdi mdi-star menu-icon"></i>
        </a>
    </li>
    <!-- <li class="nav-item">
        <a class="nav-link" href="pages/tables/basic-table">
        <span class="menu-title">My Account</span>
        <i class="mdi mdi-table-large menu-icon"></i>
        </a>
    </li> -->
    </ul>
</nav>