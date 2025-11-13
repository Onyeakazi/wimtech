// const sidebar = document.getElementById('sidebar');
// const mobileMenu = document.getElementById('mobile-menu');
// const closeSidebar = document.getElementById('close-sidebar');


// mobileMenu.addEventListener('click', () => {
//     sidebar.classList.toggle('active');
// });

// closeSidebar.addEventListener('click', () => {
//     sidebar.classList.remove('active');
// });

// // Optional: Close sidebar when clicking outside (mobile)
// document.addEventListener('click', (e) => {
//     if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !mobileMenu.contains(e.target)) {
//     sidebar.classList.remove('active');
//     }
// });

// const sidebar = document.getElementById('sidebar');
// const mobileMenu = document.getElementById('mobile-menu');
// const closeSidebar = document.getElementById('close-sidebar');
// const closeSidebar2 = document.querySelector('.close-sidebar');

// closeSidebar2.addEventListener('click', () => {
//   sidebar.classList.toggle('active1');
// });

// // Toggle open/close
// mobileMenu.addEventListener('click', () => {
//   sidebar.classList.toggle('active');
// });

// closeSidebar.addEventListener('click', () => {
//   sidebar.classList.remove('active');
// });

// // Optional: Close sidebar when clicking outside (for mobile)
// document.addEventListener('click', (e) => {
//   if (window.innerWidth <= 991 && !sidebar.contains(e.target) && !mobileMenu.contains(e.target)) {
//     sidebar.classList.remove('active');
//   }
// });


const sidebar = document.getElementById('sidebar');
const mobileMenu = document.getElementById('mobile-menu');
const closeSidebar = document.getElementById('close-sidebar');
const toggleSidebar = document.getElementById('toggle-sidebar');

// Mobile toggle (your existing)
mobileMenu.addEventListener('click', () => {
  sidebar.classList.toggle('active');
});
if (mobileMenu && closeSidebar) {

  closeSidebar.addEventListener('click', () => {
    sidebar.classList.remove('active');
  });

  document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !mobileMenu.contains(e.target)) {
      sidebar.classList.remove('active');
    }
  });
}

// Full-screen toggle (compact mode)
toggleSidebar.addEventListener('click', () => {
  sidebar.classList.toggle('compact');
  const icon = toggleSidebar.querySelector('i');
  icon.classList.toggle('bx-chevron-right');
  icon.classList.toggle('bx-chevron-left');
});
