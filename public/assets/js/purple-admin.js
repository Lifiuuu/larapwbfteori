/**
 * Purple Admin - Minimal JavaScript for Blank Page
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // Sidebar Toggle for Desktop
  const sidebarToggle = document.querySelector('.navbar-toggler');
  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function() {
      document.body.classList.toggle('sidebar-icon-only');
    });
  }
  
  // Sidebar Toggle for Mobile
  const mobileToggle = document.querySelector('.navbar-toggler-right');
  if (mobileToggle) {
    mobileToggle.addEventListener('click', function() {
      const sidebar = document.getElementById('sidebar');
      if (sidebar) {
        sidebar.classList.toggle('active');
      }
    });
  }
  
  // Close sidebar when clicking outside on mobile
  document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const mobileToggle = document.querySelector('.navbar-toggler-right');
    
    if (window.innerWidth <= 991 && sidebar && sidebar.classList.contains('active')) {
      if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
        sidebar.classList.remove('active');
      }
    }
  });
  
});
