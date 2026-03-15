/**
 * Mobile enhancements for Charitize platform
 * Handles responsive navigation, touch interactions, and mobile-specific features
 */

(function() {
    'use strict';

    // Mobile menu toggle for sidebar
    function initMobileMenu() {
        const sidebarToggle = document.querySelector('.sidebar-toggle, [data-widget="pushmenu"]');
        const sidebar = document.querySelector('.main-sidebar');

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('show');

                // Close sidebar when clicking outside on mobile
                if (window.innerWidth <= 768) {
                    document.addEventListener('click', function closeSidebar(event) {
                        if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                            sidebar.classList.remove('show');
                            document.removeEventListener('click', closeSidebar);
                        }
                    });
                }
            });
        }
    }

    // Touch-friendly interactions
    function initTouchInteractions() {
        // Add active state for touch devices
        if ('ontouchstart' in window) {
            document.addEventListener('touchstart', function() {}, { passive: true });

            // Improve button feedback on touch
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });

                btn.addEventListener('touchend', function() {
                    this.style.transform = '';
                });
            });
        }
    }

    // Responsive table handling
    function initResponsiveTables() {
        const tables = document.querySelectorAll('.table-responsive table');

        tables.forEach(table => {
            if (window.innerWidth <= 768) {
                // Add horizontal scroll indicator
                const wrapper = table.closest('.table-responsive');
                if (wrapper && table.scrollWidth > wrapper.clientWidth) {
                    wrapper.style.position = 'relative';

                    const indicator = document.createElement('div');
                    indicator.className = 'scroll-indicator';
                    indicator.innerHTML = '← Faites défiler horizontalement →';
                    indicator.style.cssText = `
                        position: absolute;
                        top: -30px;
                        left: 50%;
                        transform: translateX(-50%);
                        background: #dc3545;
                        color: white;
                        padding: 5px 10px;
                        border-radius: 3px;
                        font-size: 12px;
                        display: none;
                    `;

                    wrapper.appendChild(indicator);

                    // Show indicator when table is wider than container
                    setTimeout(() => {
                        if (table.scrollWidth > wrapper.clientWidth) {
                            indicator.style.display = 'block';
                            setTimeout(() => indicator.style.display = 'none', 3000);
                        }
                    }, 1000);
                }
            }
        });
    }

    // Form improvements for mobile
    function initMobileForms() {
        // Auto-focus on input fields when tapping
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('touchstart', function() {
                // Small delay to prevent zoom on iOS
                setTimeout(() => {
                    if (this.type !== 'submit' && this.type !== 'button') {
                        this.focus();
                    }
                }, 10);
            });
        });

        // Improve file input styling for mobile
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const fileName = this.files[0]?.name;
                if (fileName) {
                    // Create or update a visual indicator
                    let indicator = this.parentNode.querySelector('.file-indicator');
                    if (!indicator) {
                        indicator = document.createElement('small');
                        indicator.className = 'file-indicator text-success';
                        this.parentNode.appendChild(indicator);
                    }
                    indicator.textContent = `Fichier sélectionné: ${fileName}`;
                }
            });
        });
    }

    // Image lazy loading for better performance
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            images.forEach(img => imageObserver.observe(img));
        } else {
            // Fallback for older browsers
            images.forEach(img => {
                img.src = img.dataset.src;
            });
        }
    }

    // Viewport height fix for mobile browsers
    function fixViewportHeight() {
        // Fix for iOS Safari and other mobile browsers
        function setVH() {
            const vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }

        setVH();
        window.addEventListener('resize', setVH);
        window.addEventListener('orientationchange', setVH);
    }

    // Initialize all mobile enhancements
    function init() {
        initMobileMenu();
        initTouchInteractions();
        initResponsiveTables();
        initMobileForms();
        initLazyLoading();
        fixViewportHeight();

        // Add mobile class to body for CSS targeting
        if (window.innerWidth <= 768) {
            document.body.classList.add('mobile-view');
        }

        // Update on resize
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 768) {
                document.body.classList.add('mobile-view');
            } else {
                document.body.classList.remove('mobile-view');
            }
        });
    }

    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose for debugging
    window.CharitizeMobile = {
        initMobileMenu,
        initTouchInteractions,
        initResponsiveTables,
        initMobileForms,
        initLazyLoading,
        fixViewportHeight
    };

})();