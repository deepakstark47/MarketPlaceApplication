/**
 * Premium Admin Panel JavaScript
 * Handles sidebar toggling and other interactive features
 */

document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const toggleButton = document.getElementById('sidebar-toggle');
    const body = document.body;
    const dropdownMenus = document.querySelectorAll('.premium-dropdown-menu');
    
    // Check for saved sidebar state
    const savedSidebarState = localStorage.getItem('premium-sidebar-collapsed');
    if (savedSidebarState === 'true') {
        body.classList.add('sidebar-collapsed');
    }
    
    // Toggle sidebar
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            body.classList.toggle('sidebar-collapsed');
            
            // Store sidebar state in localStorage
            localStorage.setItem('premium-sidebar-collapsed', body.classList.contains('sidebar-collapsed'));
        });
    }
    
    // Handle dropdowns in sidebar
    dropdownMenus.forEach(dropdown => {
        const trigger = dropdown.previousElementSibling;
        
        if (trigger) {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                dropdown.classList.toggle('show');
                
                // Toggle arrow icon if present
                const arrow = this.querySelector('.dropdown-arrow');
                if (arrow) {
                    arrow.classList.toggle('rotate');
                }
            });
        }
    });
    
    // Auto-collapse sidebar on small screens
    function handleResize() {
        if (window.innerWidth < 992) {
            if (!body.classList.contains('sidebar-collapsed') && !body.classList.contains('sidebar-open')) {
                body.classList.add('sidebar-collapsed');
            }
        } else {
            if (savedSidebarState !== 'true' && body.classList.contains('sidebar-collapsed')) {
                body.classList.remove('sidebar-collapsed');
            }
        }
    }
    
    // Handle window resize
    window.addEventListener('resize', handleResize);
    
    // Initial check
    handleResize();
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992 && 
            !e.target.closest('.premium-sidebar') && 
            !e.target.closest('#sidebar-toggle') && 
            body.classList.contains('sidebar-open')) {
            
            body.classList.remove('sidebar-open');
        }
    });
    
    // Add animation classes to elements with data-animate attribute
    const animatedElements = document.querySelectorAll('[data-animate]');
    
    animatedElements.forEach((el, index) => {
        const animationType = el.getAttribute('data-animate');
        const delay = el.getAttribute('data-delay') || index * 100;
        
        setTimeout(() => {
            el.classList.add('animate__animated', `animate__${animationType}`);
        }, delay);
    });
    
    // Handle theme toggle if present
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        const savedTheme = localStorage.getItem('premium-dark-theme');
        
        if (savedTheme === 'false') {
            body.classList.remove('dark-theme');
        }
        
        themeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-theme');
            localStorage.setItem('premium-dark-theme', body.classList.contains('dark-theme'));
        });
    }
    
    // Show/hide password in login form
    const passwordToggles = document.querySelectorAll('.password-toggle');
    
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}); 