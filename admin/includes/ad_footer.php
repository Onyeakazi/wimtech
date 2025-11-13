<!-- partial:partials/_footer.html -->
        <footer class="footer">
            <div class="container-fluid d-flex justify-content-between">
              <span class="text-muted d-block text-center text-sm-start d-sm-inline-block">2024 © Wise Migration Travels by <a href="https://bit.ly/Chiemena">Onyitechs Corp</a></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
     <script>
      function previewMedia(event) {
        const file = event.target.files[0];
        const imagePreview = document.getElementById('image-preview');

        // Reset previews
        imagePreview.style.display = 'none';
        imagePreview.src = '';

        // Check if a file is selected
        if (file) {
          const reader = new FileReader();

          // Event listener for when the file is loaded
          reader.onload = function(e) {
            // Check the file type and set the appropriate preview
            if (file.type.startsWith('image/')) {
                imagePreview.src = e.target.result; // Set image source
                imagePreview.style.display = 'block'; // Show image preview
            }
          }

          // Read the file as a data URL
          reader.readAsDataURL(file);
        }
      }
    </script>
    <!-- SWEETALERT CDN -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- main js -->
    <script src="assets/js/main.js"></script>
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="assets/vendors/chart.js/Chart.min.js"></script>
    <script src="assets/js/jquery.cookie.js" type="text/javascript"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/todolist.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>