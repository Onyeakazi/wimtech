<?php include 'includes/header.php' ?>

  <!-- Sidebar -->
  <?php include 'includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="main-content container-fluid p-3">
    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div class="d-flex align-items-center">
        <button id="mobile-menu" class="btn btn-outline-light d-md-none me-2">
          <i class="bx bx-menu"></i>
        </button>
        <h2 class="mb-0">Learning Room</h2>
      </div>
      <div class="user-actions d-flex align-items-center gap-3 mt-2 mt-md-0">
        <i class="bx bx-bell fs-4"></i>
        <i class="bx bx-cog fs-4"></i>
      </div>
    </div>

    <!-- Learning Room Section -->
    <section class="learning-room">
      <div class="learning-header d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2>JavaScript for Beginners</h2>
        <div class="progress-wrapper">
          <div class="progress-fill" style="width: 50%;"></div>
          <span class="progress-text">50%</span>
        </div>
      </div>

      <div class="learning-content row g-4">
        <!-- Video and Text Section -->
        <div class="col-lg-8">
          <div class="video-frame mb-3">
            <iframe src="https://www.youtube.com/embed/hdI2bqOjy3c" allowfullscreen></iframe>
          </div>
          <div class="text-section">
            <h3>Lesson 2: Core Concepts</h3>
            <p>
              In this lesson, you'll explore variables, operators, and basic data types in JavaScript. 
              Understanding these core concepts is key to mastering logic and functionality in your web applications.
            </p>
          </div>
        </div>

        <!-- Lesson Sidebar -->
        <aside class="col-lg-4">
          <div class="lesson-sidebar">
            <h4>Lesson List</h4>
            <ul class="list-unstyled">
              <li class="lesson-item">1. Introduction</li>
              <li class="lesson-item active">2. Core Concepts</li>
              <li class="lesson-item">3. Control Structures</li>
              <li class="lesson-item">4. Functions</li>
              <li class="lesson-item">5. DOM Manipulation</li>
            </ul>
          </div>
        </aside>
      </div>

      <!-- Navigation Buttons -->
      <div class="nav-controls">
        <button class="prev"><i class="bx bx-left-arrow-alt"></i> Previous</button>
        <button class="next">Next <i class="bx bx-right-arrow-alt"></i></button>
      </div>
    </section>
  </main>

<?php include "includes/footer.php" ?>
