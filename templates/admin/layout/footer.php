    </main>

    <!-- Mobile Sidebar JavaScript Toggle Script for Admin -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hamburgerBtn = document.getElementById('admin-hamburger-btn');
            const closeBtn = document.getElementById('admin-close-sidebar-btn');
            const sidebar = document.getElementById('admin-app-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');

            if (hamburgerBtn && closeBtn && sidebar && overlay) {
                // Open Admin Sidebar Drawer
                hamburgerBtn.addEventListener('click', function () {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                    setTimeout(() => {
                        overlay.classList.add('opacity-100');
                    }, 50);
                });

                // Close Admin Sidebar Drawer
                function closeAdminSidebar() {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.remove('opacity-100');
                    setTimeout(() => {
                        overlay.classList.add('hidden');
                    }, 300);
                }

                closeBtn.addEventListener('click', closeAdminSidebar);
                overlay.addEventListener('click', closeAdminSidebar);
            }
        });
    </script>
</body>
</html>
