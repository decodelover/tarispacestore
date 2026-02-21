    </main>
</div>

<!-- Scripts -->
<script>
    function closeAdminToast(button) {
        const toast = button.closest('[data-toast]');
        if (!toast) return;
        toast.classList.add('opacity-0', 'translate-x-4');
        setTimeout(() => toast.remove(), 220);
    }

    // Toggle Sidebar
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('hidden');
    }
    
    // Close sidebar on resize if desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            document.getElementById('sidebar').classList.remove('active');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
    });
    
    // Quick Search functionality
    const quickSearch = document.getElementById('quick-search');
    if (quickSearch) {
        quickSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    // Determine search context
                    const currentPage = window.location.pathname.split('/').pop();
                    if (currentPage === 'products.php') {
                        window.location.href = 'products.php?search=' + encodeURIComponent(query);
                    } else if (currentPage === 'orders.php') {
                        window.location.href = 'orders.php?search=' + encodeURIComponent(query);
                    } else if (currentPage === 'users.php' || currentPage === 'edit-user.php') {
                        window.location.href = 'users.php?search=' + encodeURIComponent(query);
                    } else {
                        window.location.href = 'products.php?search=' + encodeURIComponent(query);
                    }
                }
            }
        });
    }
    
    // Dropdown toggle for mobile
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            if (window.innerWidth < 768) {
                this.classList.toggle('active');
            }
        });
    });
    
    // Auto-hide toast messages
    setTimeout(function() {
        document.querySelectorAll('[data-toast]').forEach(el => {
            el.classList.add('opacity-0', 'translate-x-4');
            setTimeout(() => el.remove(), 220);
        });
    }, 4200);
    
    // Format numbers with commas
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    // Format currency
    function formatCurrency(amount) {
        return '₦' + formatNumber(parseFloat(amount).toFixed(2));
    }
    
    // Confirm delete
    function confirmDelete(message) {
        return confirm(message || 'Are you sure you want to delete this item?');
    }
    
    // Preview image before upload
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
                document.getElementById(previewId).classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<!-- Animation keyframes -->
<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-slide-down {
        animation: slideDown 0.3s ease-out;
    }
    .admin-toast {
        animation: adminToastIn 0.24s ease-out;
        transition: opacity 0.22s ease, transform 0.22s ease;
    }
    @keyframes adminToastIn {
        from {
            opacity: 0;
            transform: translateX(14px) translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateX(0) translateY(0);
        }
    }
</style>

</body>
</html>
