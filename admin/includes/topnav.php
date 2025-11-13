<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="home"><h1 style="margin-left: 16px;font-size: 29px; font-style: oblique; color: #fff; font-weight: 700;  background: linear-gradient(to right, #f0eb8b, #0809fa); width: 151px; font-family: fantasy; letter-spacing:2px;">WIMTECH</h1></a>
        <a class="navbar-brand brand-logo-mini" href="home"><h1 style="color: #ffff; margin-left: 11px; margin-top: 15px; font-style: oblique; font-family: fantasy; font-weight: 100;">W.M</h1></a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
        <span class="mdi mdi-menu"></span>
        </button>
        <div class="search-field d-none d-md-block">
        <form class="d-flex align-items-center h-100" action="#">
            <div class="input-group">
            <div class="input-group-prepend bg-transparent">
                <i class="input-group-text border-0 mdi mdi-magnify"></i>
            </div>
            <input type="text" class="form-control bg-transparent border-0" placeholder="Search projects">
            </div>
        </form>
        </div>
        
        <ul class="navbar-nav navbar-nav-right">
            <?php 
                $message = [];
                $sql = "SELECT id, name, course, created_at FROM messages WHERE is_read = 0 ORDER BY id DESC LIMIT 4";
                $result = mysqli_query($con, $sql);
                while($row = mysqli_fetch_assoc($result)) {
                    $message[] = $row;
                }
                $total = count($message);
            ?>
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-email-outline"></i>
                <?php 
                    if($message) {
                        echo '<span class="count-symbol bg-warning"></span>';
                    } else {
                        echo '';
                    }
                ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"  style="margin-left: -130px;" aria-labelledby="messageDropdown">
                    <h6 class="p-3 mb-0">Messages</h6>
                    <?php if(!empty($message)): ?>
                        <?php foreach ($message as $msg): ?>
                            <div class="dropdown-divider"></div>
                            <a href="mark_as_read?id=<?= $msg['id'] ?>" target="_blank" class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-warning">
                                       <i class="mdi mdi-email-outline"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                                <h6 class="preview-subject ellipsis mb-1 font-weight-normal"><?= htmlspecialchars($msg['name']) ?> sent an application</h6>
                                <p class="text-gray mb-0"> <?= time_elapsed_string($msg['created_at']) ?> ago </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                        <div class="dropdown-divider"></div>
                        <h6 class="p-3 mb-0 text-center"><?= $total ?> new messages</h6>
                    <?php else: ?>
                    <h6 class="p-3 mb-0 text-center">No new messages</h6>
                    <?php endif; ?>
                </div>
            </li>

            <?php
                $id = $_SESSION['id'];

                $stmt = mysqli_prepare($con, "SELECT * FROM user WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "s", $id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result)
            ?>
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="nav-profile-img">
                    <img src="./assets/images/default.png" alt="image">
                    <span class="availability-status online"></span>
                </div>
                <div class="nav-profile-text">
                    <p class="mb-1 text-black"><?php echo htmlentities($row['username']); ?></p>
                </div>
                </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="edit_account"><i class="mdi mdi-settings me-2 text-primary"></i> Edit Account </a>
                    <a class="dropdown-item" href="create_account"><i class="mdi mdi-account-plus me-2 text-primary"></i>Add New Account </a>
                    <a class="dropdown-item" href="logout"><i class="mdi mdi-logout me-2 text-primary"></i> Signout </a>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas"><span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>
<?php
function time_elapsed_string($datetime, $full = false) {
    // Set default timezone to match your server or DB timezone
    date_default_timezone_set('Africa/Lagos'); // or your correct timezone

    $now = new DateTime();
    $ago = new DateTime($datetime);

    $diff = $now->diff($ago);

    // Calculate weeks manually
    $weeks = floor($diff->d / 7);
    $diff->d -= $weeks * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];
    $result = [];
    foreach ($string as $k => $v) {
        if ($k === 'w' && $weeks) {
            $result[] = $weeks . ' ' . $v . ($weeks > 1 ? 's' : '');
        } elseif ($k !== 'w' && $diff->$k) {
            $result[] = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        }
    }

    if (!$full) $result = array_slice($result, 0, 1);
    return $result ? implode(', ', $result) : 'just now';
}

?>