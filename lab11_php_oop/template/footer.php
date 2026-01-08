            </main>
            
            <footer>
                <p>&copy; <?php echo date('Y'); ?> - Praktikum Pemrograman Web - Universitas Pelita Bangsa</p>
                <p>Muhammad Said Abimanyu | 312410145</p>
            </footer>
        </div>
    </div>
    
    <script>
        // Toggle sidebar for mobile
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
        
        // Highlight active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const menuLinks = document.querySelectorAll('.sidebar-section a');
            
            menuLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.style.backgroundColor = 'rgba(255, 255, 255, 0.15)';
                    link.style.borderLeftColor = '#38a169';
                    link.style.color = 'white';
                }
            });
        });
    </script>
</body>
</html>