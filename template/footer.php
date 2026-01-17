</div> </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile Sidebar Toggle - Simplified & Fixed
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    
    if (!sidebarToggle || !sidebar) return; // Exit if elements don't exist
    
    // Create & manage overlay
    let overlay = null;
    
    const getOrCreateOverlay = () => {
        if (overlay) return overlay;
        overlay = document.createElement('div');
        overlay.id = 'sidebarOverlay';
        overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:1025;display:none;cursor:pointer;';
        document.body.appendChild(overlay);
        return overlay;
    };
    
    const closeSidebar = () => {
        sidebar.classList.remove('show');
        if (overlay) overlay.style.display = 'none';
    };
    
    const openSidebar = () => {
        sidebar.classList.add('show');
        getOrCreateOverlay().style.display = 'block';
    };
    
    // Toggle sidebar on button click
    sidebarToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (sidebar.classList.contains('show')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });
    
    // Close on overlay click
    setTimeout(() => {
        const ov = document.getElementById('sidebarOverlay');
        if (ov) {
            ov.addEventListener('click', (e) => {
                e.stopPropagation();
                closeSidebar();
            });
        }
    }, 100);
    
    // Close on sidebar link click
    const sidebarLinks = sidebar.querySelectorAll('a[href]');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Allow normal navigation
            closeSidebar();
        });
    });
    
    // Close on content click (mobile only)
    if (mainContent) {
        mainContent.addEventListener('click', function(e) {
            if (window.innerWidth < 992 && sidebar.classList.contains('show')) {
                closeSidebar();
            }
        });
    }
    
    // Reset on resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            closeSidebar();
            sidebar.classList.remove('show'); // Force remove
        }
    });
});

// Disable smooth scroll di mobile untuk menghindari bug
if (window.innerWidth < 768) {
    document.documentElement.style.scrollBehavior = 'auto';
} else {
    document.documentElement.style.scrollBehavior = 'smooth';
}

// Initialize Bootstrap components
const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
tooltips.forEach(el => new bootstrap.Tooltip(el));

// Animated counter for stat cards
function animateCounter(element, target, duration = 1000) {
    if (window.innerWidth < 768) {
        // Skip animasi di mobile
        element.textContent = Math.floor(target);
        return;
    }
    
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 16);
}

// Initialize counters on page load
window.addEventListener('DOMContentLoaded', () => {
    // Animate fade-in elements (skip on mobile untuk performa)
    const isMobile = window.innerWidth < 768;
    const fadeElements = document.querySelectorAll('.fade-in-up');
    fadeElements.forEach((el, idx) => {
        if (isMobile) {
            // Langsung tampilkan tanpa animasi di mobile
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        } else {
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, 100 * idx);
        }
    });

    // Animate stat numbers (skip di mobile)
    if (window.innerWidth >= 768) {
        const statNumbers = document.querySelectorAll('.stat-card .display-5');
        statNumbers.forEach(el => {
            const text = el.textContent.trim();
            const num = parseFloat(text.replace(/[^0-9.]/g, ''));
            if (!isNaN(num) && num > 0) {
                el.textContent = '0';
                setTimeout(() => {
                    animateCounter(el, num);
                    // Set final text setelah animasi selesai
                    setTimeout(() => {
                        el.textContent = text;
                    }, 1000);
                }, 300);
            }
        });
    }

    // Add hover effect to table rows (skip di mobile)
    if (window.innerWidth >= 768) {
        const tableRows = document.querySelectorAll('.table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    }

    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });

        // Real-time input validation
        const inputs = form.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.validity.valid) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    });

    // Clear ALL timers dan intervals saat page unload
    window.addEventListener('beforeunload', () => {
        // Clear all timeouts
        let id = setTimeout(() => {}, 0);
        while (id--) {
            clearTimeout(id);
            clearInterval(id);
        }
    });
});

// End of DOMContentLoaded
</script>
</body>
</html>