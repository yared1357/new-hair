// Main JavaScript for Eyoba Men's Hair Styles

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function () {

    // Mobile Menu Toggle (Drawer Logic)
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    const mobileBackdrop = document.getElementById('mobile-menu-backdrop');

    function openMobileMenu() {
        if (!mobileMenu || !mobileDrawer) return;
        mobileMenu.classList.remove('hidden');
        // Small delay to allow 'hidden' to be removed before starting transform
        setTimeout(() => {
            mobileDrawer.classList.remove('translate-x-full');
            mobileDrawer.classList.add('translate-x-0');
        }, 10);
    }

    function closeMobileMenu() {
        if (!mobileMenu || !mobileDrawer) return;
        mobileDrawer.classList.remove('translate-x-0');
        mobileDrawer.classList.add('translate-x-full');
        // Wait for animation to finish before hiding
        setTimeout(() => {
            mobileMenu.classList.add('hidden');
        }, 500); // Wait for transition duration
    }

    if (mobileMenuBtn) mobileMenuBtn.onclick = openMobileMenu;
    if (mobileMenuClose) mobileMenuClose.onclick = closeMobileMenu;
    if (mobileBackdrop) mobileBackdrop.onclick = closeMobileMenu;

    // Close mobile menu when clicking on a link
    const mobileLinks = document.querySelectorAll('#mobile-menu a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    // Header phone menus
    const phoneMenus = document.querySelectorAll('.phone-menu');
    phoneMenus.forEach(menu => {
        menu.addEventListener('toggle', () => {
            if (!menu.open) return;
            phoneMenus.forEach(otherMenu => {
                if (otherMenu !== menu) otherMenu.removeAttribute('open');
            });
        });
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.phone-menu')) {
            phoneMenus.forEach(menu => menu.removeAttribute('open'));
        }
    });

    // Smooth Scrolling for Navigation Links
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetSection = document.querySelector(targetId);
            if (targetSection) {
                const offsetTop = targetSection.offsetTop - 80;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Header styling is controlled by the admin Site Branding settings.

    // Intersection Observer for Scroll Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all elements with animate class
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    animateElements.forEach(el => observer.observe(el));

    // Counter Animation for Statistics
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000; // 2 seconds
                const increment = target / (duration / 16); // 60fps
                let current = 0;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };

                updateCounter();
                counterObserver.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));

    // Image Lazy Loading
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Parallax Effect for Hero Section
    window.addEventListener('scroll', function () {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('.parallax-element');

        parallaxElements.forEach(element => {
            const speed = element.getAttribute('data-speed') || 0.5;
            element.style.transform = `translateY(${scrolled * speed}px)`;
        });
    });

    const contactModal = document.getElementById('contact-modal');
    const contactLauncher = document.getElementById('contact');
    const contactCloseButton = document.getElementById('contact-close');
    const contactBackdrop = document.getElementById('contact-backdrop');

    function openContactModal() {
        if (!contactModal) return;
        contactModal.classList.remove('hidden');
        contactModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        contactModal.querySelector('input[name="name"]')?.focus();
    }

    function closeContactModal() {
        if (!contactModal) return;
        contactModal.classList.add('hidden');
        contactModal.classList.remove('flex');
        document.body.style.overflow = '';
        if (window.location.hash === '#contact') {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        }
        contactLauncher?.focus();
    }

    contactLauncher?.addEventListener('click', openContactModal);
    contactCloseButton?.addEventListener('click', closeContactModal);
    contactBackdrop?.addEventListener('click', closeContactModal);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && contactModal && !contactModal.classList.contains('hidden')) {
            closeContactModal();
        }
    });

    document.querySelectorAll('a[href$="#contact"]').forEach(link => {
        link.addEventListener('click', event => {
            const target = new URL(link.href, window.location.href);
            if (target.pathname === window.location.pathname && contactModal) {
                event.preventDefault();
                history.replaceState(null, '', '#contact');
                openContactModal();
            }
        });
    });

    if (window.location.hash === '#contact') {
        openContactModal();
    }

    // Contact Form Submission with AJAX
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        // Set minimum date to today
        const dateInput = document.getElementById('booking_date');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
        }

        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Get form data
            const formData = new FormData(contactForm);

            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            submitBtn.disabled = true;

            // Send AJAX request
            fetch('process_contact.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        contactForm.reset();
                        closeContactModal();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('An error occurred. Please try again or call us directly.', 'error');
                    console.error('Error:', error);
                })
                .finally(() => {
                    // Restore button state
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                });
        });
    }

    // Notification Function
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 px-6 py-4 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white font-semibold`;
        notification.textContent = message;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Gallery Filter (if gallery exists)
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            const filter = this.getAttribute('data-filter');

            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            // Filter items
            galleryItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // Add hover sound effect (optional - uncomment if you want sound)
    /*
    const buttons = document.querySelectorAll('button, .btn-primary, .btn-secondary');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            // Add subtle hover sound here if desired
        });
    });
    */

    // Testimonial Slider (simple auto-rotate)
    const testimonials = document.querySelectorAll('.testimonial-item');
    let currentTestimonial = 0;

    if (testimonials.length > 0) {
        setInterval(() => {
            testimonials[currentTestimonial].classList.remove('active');
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            testimonials[currentTestimonial].classList.add('active');
        }, 5000); // Change every 5 seconds
    }

    // Add loading animation
    window.addEventListener('load', function () {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => loader.style.display = 'none', 300);
        }
    });

    // Initialize AOS-like animations
    function initScrollAnimations() {
        const elements = document.querySelectorAll('[data-animate]');

        elements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'all 0.6s ease';
            element.style.transitionDelay = `${index * 0.1}s`;
        });

        const animObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    animObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        elements.forEach(el => animObserver.observe(el));
    }

    initScrollAnimations();
});

// Booking Modal Functions (if needed)
function openBookingModal() {
    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeBookingModal() {
    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside
window.addEventListener('click', function (e) {
    const modal = document.getElementById('booking-modal');
    if (e.target === modal) {
        closeBookingModal();
    }
});
