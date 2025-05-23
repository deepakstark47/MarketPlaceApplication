/**
 * MarketPlace Animations and Interactive Elements
 * Enhances the user experience with smooth animations and dynamic content
 */

// Wait for the document to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize animation for elements appearing on scroll
    initScrollAnimations();
    
    // Initialize product rating stars
    initRatingStars();
    
    // Add hover effects to navigation
    initNavHoverEffects();
    
    // Initialize search box animations
    initSearchAnimation();
    
    // Add badge animations
    initBadgeAnimations();
    
    // Initialize tooltips and popovers if Bootstrap is available
    initBootstrapComponents();
});

/**
 * Initialize scroll-based animations for page elements
 */
function initScrollAnimations() {
    // Get all elements that should animate on scroll
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    
    // Create a new IntersectionObserver instance
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // If the element is in the viewport
            if (entry.isIntersecting) {
                // Add the animation class
                entry.target.classList.add('animated');
                // Stop observing the element
                observer.unobserve(entry.target);
            }
        });
    }, {
        root: null, // Use the viewport as the root
        threshold: 0.1, // Trigger when 10% of the element is visible
        rootMargin: '0px' // No margin
    });
    
    // Start observing each element
    animatedElements.forEach(element => {
        observer.observe(element);
    });
    
    // Add animation classes to section headings if they don't already have them
    document.querySelectorAll('section h2').forEach(heading => {
        if (!heading.classList.contains('animate-on-scroll')) {
            heading.classList.add('animate-on-scroll');
            heading.classList.add('fade-in-left');
            observer.observe(heading);
        }
    });
}

/**
 * Initialize star ratings for products
 */
function initRatingStars() {
    // Find all elements with the data-rating attribute
    document.querySelectorAll('[data-rating]').forEach(element => {
        const rating = parseFloat(element.getAttribute('data-rating')) || 0;
        const maxRating = 5;
        let starsHTML = '';
        
        // Create filled and unfilled stars based on the rating
        for (let i = 1; i <= maxRating; i++) {
            if (i <= rating) {
                starsHTML += '<i class="fas fa-star"></i>';
            } else if (i - 0.5 <= rating) {
                starsHTML += '<i class="fas fa-star-half-alt"></i>';
            } else {
                starsHTML += '<i class="far fa-star"></i>';
            }
        }
        
        // Set the stars HTML inside the element
        element.innerHTML = starsHTML;
    });
}

/**
 * Add hover effects to navigation elements
 */
function initNavHoverEffects() {
    // Add hover effect to navigation links
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

/**
 * Initialize search box animations
 */
function initSearchAnimation() {
    // Get the search form and input
    const searchForm = document.querySelector('.search-form');
    const searchInput = document.querySelector('.search-form .form-control');
    
    if (searchForm && searchInput) {
        // Add focus class to form when input is focused
        searchInput.addEventListener('focus', function() {
            searchForm.classList.add('focused');
        });
        
        // Remove focus class when input loses focus
        searchInput.addEventListener('blur', function() {
            searchForm.classList.remove('focused');
        });
    }
}

/**
 * Initialize badge animations
 */
function initBadgeAnimations() {
    // Add animation to the "New" badges
    document.querySelectorAll('.badge-new').forEach(badge => {
        // Randomly change the pulse animation duration for each badge
        const duration = 2 + Math.random(); // Between 2 and 3 seconds
        badge.style.animationDuration = `${duration}s`;
    });
}

/**
 * Initialize Bootstrap components if available
 */
function initBootstrapComponents() {
    // Check if Bootstrap's JavaScript is loaded
    if (typeof bootstrap !== 'undefined') {
        // Initialize all tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Initialize all popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    }
}

/**
 * Add a product card hover effect
 */
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.classList.add('shadow');
    });
    
    card.addEventListener('mouseleave', function() {
        this.classList.remove('shadow');
    });
});

/**
 * Smooth scroll for internal links
 */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
            // Scroll smoothly to the target element
            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

/**
 * Add "Back to Top" button when scrolling down
 */
(function() {
    // Create the button element
    const backToTopButton = document.createElement('button');
    backToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopButton.className = 'back-to-top';
    backToTopButton.title = 'Back to Top';
    
    // Add the button to the document
    document.body.appendChild(backToTopButton);
    
    // Show/hide the button based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('show');
        } else {
            backToTopButton.classList.remove('show');
        }
    });
    
    // Scroll to top when clicked
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
})(); 