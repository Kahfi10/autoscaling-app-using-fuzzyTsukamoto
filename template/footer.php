</div> </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// Enable Bootstrap tooltips
	document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
	// Simple fade-in on load
	window.addEventListener('DOMContentLoaded', () => {
		document.querySelectorAll('.fade-in-up').forEach((el, idx) => {
			setTimeout(() => el.classList.add('appear'), 60 * idx);
		});
	});
	// Optional: collapse sidebar on very small screens
	// (Add a toggler button in pages if needed by toggling 'd-none' or custom class)
</script>
</body>
</html>