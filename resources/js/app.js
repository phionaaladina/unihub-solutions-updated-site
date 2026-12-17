document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const setMenu = (open) => {
        if (!menuButton || !mobileMenu) return;
        mobileMenu.classList.toggle('hidden', !open);
        menuButton.setAttribute('aria-expanded', String(open));
    };

    // Mobile menu toggle; close it after choosing a section
    menuButton?.addEventListener('click', () => {
        setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
    });
    mobileMenu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));

    // Navbar shadow after scrolling
    const nav = document.getElementById('site-nav');

    // Scroll spy: highlight the nav item for the section in view
    const sections = [...document.querySelectorAll('[data-section]')];
    const navLinks = [...document.querySelectorAll('[data-nav]')];

    const updateActive = () => {
        nav?.classList.toggle('is-scrolled', window.scrollY > 8);
        if (!sections.length) return;

        const offset = (nav?.offsetHeight || 80) + 40;
        let current = sections[0].id;
        for (const section of sections) {
            if (section.getBoundingClientRect().top - offset <= 0) current = section.id;
        }
        // At the very bottom, the last section is active
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
            current = sections[sections.length - 1].id;
        }

        navLinks.forEach((link) => {
            const active = link.dataset.nav === current;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    };

    updateActive();
    window.addEventListener('scroll', updateActive, { passive: true });
    window.addEventListener('resize', updateActive);

    // Buttons that jump to the contact form can preselect its topic
    const topicSelect = document.getElementById('topic');
    document.querySelectorAll('[data-topic]').forEach((el) => {
        el.addEventListener('click', () => {
            if (topicSelect) topicSelect.value = el.dataset.topic;
        });
    });

    // Stop a double click sending the same request twice
    const bookingForm = document.getElementById('booking-form');
    const bookingButton = bookingForm?.querySelector('[type="submit"]');
    bookingForm?.addEventListener('submit', () => { bookingButton.disabled = true; });
    window.addEventListener('pageshow', () => { if (bookingButton) bookingButton.disabled = false; });

    // Movement tied to the scroll position (skipped for people who prefer reduced motion)
    const progress = document.getElementById('scroll-progress');
    const heroImage = document.querySelector('[data-hero-image]');
    const heroContent = document.querySelector('[data-hero-content]');
    const parallax = [...document.querySelectorAll('[data-parallax]')];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let queued = false;

    const moveWithScroll = () => {
        queued = false;
        const y = window.scrollY;
        const vh = window.innerHeight;

        if (progress) {
            const max = document.documentElement.scrollHeight - vh;
            progress.style.transform = `scaleX(${max > 0 ? Math.min(y / max, 1) : 0})`;
        }
        if (reduceMotion.matches) return;

        if (y < vh * 1.2) {
            if (heroImage) heroImage.style.transform = `translateY(${y * 0.25}px)`;
            if (heroContent) {
                heroContent.style.transform = `translateY(${y * 0.12}px)`;
                heroContent.style.opacity = Math.max(1 - y / (vh * 0.85), 0);
            }
        }

        // Images glide inside their frames: -1 at the bottom of the screen, 1 at the top.
        // Measure every frame first, then move them, to avoid repeated layout work.
        const positions = parallax.map((el) => el.parentElement.getBoundingClientRect());
        parallax.forEach((el, i) => {
            const { top, height } = positions[i];
            if (top > vh || top + height < 0) return;
            const p = 1 - (2 * (top + height)) / (vh + height);
            el.style.transform = `translateY(${(p * 4.5).toFixed(2)}%) scale(1.1)`;
        });
    };

    const queueMove = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(moveWithScroll);
    };

    moveWithScroll();
    window.addEventListener('scroll', queueMove, { passive: true });
    window.addEventListener('resize', queueMove);

    // Reveal on scroll
    const animated = document.querySelectorAll('[data-animate]');
    if (!('IntersectionObserver' in window)) {
        animated.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    // Replays in both directions: shown at 12% in view, reset only once fully off screen
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting, intersectionRatio }) => {
            if (!isIntersecting) {
                target.classList.remove('is-visible');
            } else if (intersectionRatio >= 0.12) {
                target.classList.add('is-visible');
            }
        });
    }, { threshold: [0, 0.12] });

    // Remember which side each element left from, even after a menu jump. Each root is
    // stretched far past one edge, so "not intersecting" means beyond the other edge.
    const leftAbove = new IntersectionObserver((entries) => {
        entries.forEach((e) => !e.isIntersecting && e.target.classList.add('from-above'));
    }, { rootMargin: '0px 0px 100000px 0px' });
    const leftBelow = new IntersectionObserver((entries) => {
        entries.forEach((e) => !e.isIntersecting && e.target.classList.remove('from-above'));
    }, { rootMargin: '100000px 0px 0px 0px' });

    animated.forEach((el) => {
        observer.observe(el);
        leftAbove.observe(el);
        leftBelow.observe(el);
    });
});
