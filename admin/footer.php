<!-- Footer -->
    <footer style="text-align:center; padding: 15px; background: #f8f9fa; color: #6c757d; position: fixed; bottom: 0; left: var(--sidebar-width); right: 0; height: 40px; line-height: 40px;">
        &copy; <?php echo date('Y'); ?> Rajshri Shahu Mahavidyalaya. All rights reserved.
    </footer>

    <script>
        // Toggle sidebar on mobile
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        // Toggle user profile dropdown
        const userProfile = document.getElementById('userProfile');
        const profileDropdown = document.getElementById('profileDropdown');
        userProfile.addEventListener('click', function() {
            this.classList.toggle('active');
            profileDropdown.classList.toggle('active');
        });

        // Close dropdown if clicked outside
        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target)) {
                userProfile.classList.remove('active');
                profileDropdown.classList.remove('active');
            }
        });

        // Close dropdown when clicking on menu items inside dropdown
        const profileMenuItems = document.querySelectorAll('.profile-menu-item');
        profileMenuItems.forEach(item => {
            item.addEventListener('click', function() {
                userProfile.classList.remove('active');
                profileDropdown.classList.remove('active');
            });
        });
    </script>
</body>
</html>
