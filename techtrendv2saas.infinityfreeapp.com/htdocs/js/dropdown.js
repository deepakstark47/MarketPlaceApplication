/**
 * User dropdown menu functionality
 */
document.addEventListener('DOMContentLoaded', function() {
    // Get all dropdown toggles
    const dropdownToggles = document.querySelectorAll('.user-menu-toggle');
    
    dropdownToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Find the closest parent with user-dropdown class
            const dropdown = this.closest('.user-dropdown');
            
            // Toggle the class for showing the dropdown
            dropdown.classList.toggle('active');
            
            // Find the dropdown menu
            const menu = dropdown.querySelector('.user-dropdown-menu');
            
            // Toggle display property
            if (menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }
        });
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-dropdown')) {
            document.querySelectorAll('.user-dropdown-menu').forEach(function(menu) {
                menu.style.display = 'none';
            });
            
            document.querySelectorAll('.user-dropdown').forEach(function(dropdown) {
                dropdown.classList.remove('active');
            });
        }
    });
}); 