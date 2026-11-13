import './bootstrap';

// Initialize animations and interactive features
document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll reveal animation via IntersectionObserver + Scroll listener
    const initScrollAnimate = () => {
        const scrollElements = document.querySelectorAll('.scroll-animate, [data-scroll]');
        
        if ('IntersectionObserver' in window && scrollElements.length > 0) {
            const scrollObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view', 'visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -20px 0px'
            });

            scrollElements.forEach(el => scrollObserver.observe(el));
        } else {
            scrollElements.forEach(el => el.classList.add('in-view', 'visible'));
        }
    };
    initScrollAnimate();

    // 2. Smooth active menu detection & page navigation transitions
    const currentPath = window.location.pathname;
    document.querySelectorAll('.menu-link, aside a').forEach(link => {
        const href = link.getAttribute('href');
        if (href && (href === currentPath || href.endsWith(currentPath))) {
            link.classList.add('menu-active', 'active');
        }
    });

    // 3. Page-enter animation when loading a page/menu
    const mainContent = document.querySelector('main, .main-content');
    if (mainContent) {
        mainContent.classList.add('page-enter');
    }

    // 4. Click animation on ALL buttons & interactive triggers
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('button, .btn-primary, .btn-secondary, .btn-accent, .btn-success, .btn-danger, [type="submit"], [type="button"], a[class*="btn-"]');
        if (btn) {
            btn.classList.remove('btn-bounce');
            // Force reflow to replay animation if clicked multiple times
            void btn.offsetWidth;
            btn.classList.add('btn-bounce');
            setTimeout(() => {
                btn.classList.remove('btn-bounce');
            }, 300);
        }
    });
});
