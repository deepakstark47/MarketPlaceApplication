    <!-- Footer -->
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; MarketPlace Admin Portal 2023</div>
                <div>
                    <a href="#">Privacy Policy</a>
                    &middot;
                    <a href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
    </div>
    </div>

    <!-- Bootstrap and Chart.js scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom admin scripts -->
    <script>
        // Initialize Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Initialize Bootstrap popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        });
        
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            if (sidebarToggle) {
                // Initial state - check for stored user preference
                const savedState = localStorage.getItem('sb|sidebar-toggle');
                if (savedState && savedState === 'true') {
                    document.body.classList.add('sb-sidenav-toggled');
                }
                
                // Toggle sidebar when button is clicked
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                    // Save user preference
                    localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
                });
            }
            
            // Auto-collapse sidebar on small screens
            const handleResize = function() {
                if (window.innerWidth < 992) {
                    document.body.classList.add('sb-sidenav-toggled');
                } else {
                    const savedState = localStorage.getItem('sb|sidebar-toggle');
                    if (savedState && savedState === 'true') {
                        document.body.classList.add('sb-sidenav-toggled');
                    } else {
                        document.body.classList.remove('sb-sidenav-toggled');
                    }
                }
            };
            
            // Handle window resize
            window.addEventListener('resize', handleResize);
            
            // Initial check
            handleResize();
        });
    </script>
</body>
</html> 