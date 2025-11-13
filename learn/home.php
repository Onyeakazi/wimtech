<?php include 'includes/header.php' ?>
  <!-- Sidebar -->
  <?php include 'includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="main-content container-fluid p-3">

    <!-- Topbar -->
    <header class="topbar d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div class="d-flex align-items-center">
        <button id="mobile-menu" class="btn btn-outline-light d-md-none me-2">
          <i class='bx bx-menu'></i>
        </button>
        <h2 class="mb-0">Dashboard</h2>
      </div>
      <div class="user-actions d-flex align-items-center gap-3 mt-2 mt-md-0">
        <i class='bx bx-bell fs-4'></i>
        <i class='bx bx-user-circle fs-4'></i>
      </div>
    </header>

    <!-- Stats Section -->
    <section class="stats row g-3 mb-4">
      <div class="col-lg-4 col-md-6 col-12">
        <div class="stat-card d-flex align-items-center gap-3 p-3">
          <i class='bx bxs-book fs-2'></i>
          <div>
            <h3 class="mb-0">1</h3>
            <p class="mb-0">Enrolled Courses</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-12">
        <div class="stat-card d-flex align-items-center gap-3 p-3">
          <i class='bx bx-loader-circle fs-2'></i>
          <div>
            <h3 class="mb-0">1</h3>
            <p class="mb-0">In Progress</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-12">
        <div class="stat-card d-flex align-items-center gap-3 p-3">
          <i class='bx bxs-graduation fs-2'></i>
          <div>
            <h3 class="mb-0">0</h3>
            <p class="mb-0">Completed</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Continue Studying Section -->
    <section class="continue">
      <h3 class="mb-3">Continue Studying</h3>
      <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-8 col-md-10 col-12">
          <div class="course-card d-flex align-items-center flex-wrap flex-md-nowrap p-3">
            <img src="https://i.imgur.com/q6R9mJc.png" alt="course" class="img-fluid rounded me-md-3 mb-3 mb-md-0" style="max-width: 120px;">
            <div class="details flex-grow-1">
              <span class="tag">Digital Skills</span>
              <h4>Cyber Security for Beginners</h4>
              <div class="progress-bar mt-2">
                <div class="progress" style="width: 6%;"></div>
              </div>
              <small>Started on 31/10/2025</small>
            </div>
            <a href="learning_room" class="continue-btn ms-md-3 mt-3 mt-md-0">Continue</a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include "includes/footer.php" ?>