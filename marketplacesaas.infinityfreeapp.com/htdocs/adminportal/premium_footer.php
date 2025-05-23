<?php
/**
 * Premium Admin Footer
 * 
 * This file should be included at the end of all admin pages using the premium layout
 */
?>
                <!-- End of main content area -->
            </div>
            
            <!-- Footer -->
            <div class="premium-footer">
                <div>&copy; <?php echo date('Y'); ?> Marketplace Admin Portal - Made with <i class="fas fa-heart" style="color: var(--netflix-red);"></i> by NetflixStyle</div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/premium-admin.js"></script>
    
    <?php if (isset($extra_js) && is_array($extra_js)): ?>
        <?php foreach($extra_js as $js_file): ?>
            <script src="<?php echo htmlspecialchars($js_file); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if (isset($page_scripts)): ?>
        <script>
            <?php echo $page_scripts; ?>
        </script>
    <?php endif; ?>
</body>
</html> 