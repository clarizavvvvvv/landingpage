</div>

<footer class="bg-gray-800 text-white py-6 mt-10">
    <div class="container mx-auto px-4 text-center">
        <p>&copy; <?php echo date('Y'); ?> Sekolah Management. All rights reserved.</p>
    </div>
</footer>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    // Show alert from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const message = urlParams.get('message');

    if (status && message) {
        Swal.fire({
            icon: status,
            title: message,
            showConfirmButton: false,
            timer: 2000
        });
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>
</body>
</html>
