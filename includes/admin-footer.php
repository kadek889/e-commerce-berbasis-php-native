        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Mobile Sidebar Toggle -->
    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.admin-sidebar');
            const content = document.querySelector('.admin-content');
            
            // Add toggle button for mobile
            if (window.innerWidth <= 991) {
                const toggleBtn = document.createElement('button');
                toggleBtn.className = 'btn btn-primary-custom position-fixed';
                toggleBtn.style.cssText = 'bottom: 20px; right: 20px; z-index: 1001; border-radius: 50%; width: 50px; height: 50px;';
                toggleBtn.innerHTML = '<i class="bi bi-list"></i>';
                document.body.appendChild(toggleBtn);
                
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
                
                content.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                });
            }
        });
    </script>
</body>
</html>
