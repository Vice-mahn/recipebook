<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isMenuButton = event.target.closest('[onclick="toggleSidebar()"]');

        if (!isClickInsideSidebar && !isMenuButton && !sidebar.classList.contains('-translate-x-full')) {
            // Only close on mobile (check if sidebar is visible as overlay)
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        }
    });


</script>
</body>

</html>