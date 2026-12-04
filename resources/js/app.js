import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Global quote modal store
Alpine.store('quoteModal', {
    isOpen: false,
    selectedService: '',
    open(service = '') {
        this.selectedService = service;
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    },
    close() {
        this.isOpen = false;
        document.body.style.overflow = '';
    }
});

Alpine.start();

// Navbar scroll elevation and active indicator
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('main-navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 30) {
                navbar.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-md', 'py-3');
                navbar.classList.remove('bg-white', 'py-4', 'shadow-sm');
            } else {
                navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-md', 'py-3');
                navbar.classList.add('bg-white', 'py-4', 'shadow-sm');
            }
        }, { passive: true });
    }

    // Scroll-reveal animations (respects prefers-reduced-motion)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReducedMotion) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('[data-reveal]').forEach(el => {
            observer.observe(el);
        });
    } else {
        document.querySelectorAll('[data-reveal]').forEach(el => {
            el.classList.add('animate-in');
        });
    }
});
