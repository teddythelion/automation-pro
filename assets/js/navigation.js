/**
 * Navigation — dark theme
 * The fixed nav and smooth scroll are handled by CSS.
 * This file only runs mobile-menu logic if the legacy Tailwind
 * elements are present, so it is safe on all page layouts.
 */
(function () {
    'use strict';

    // Sticky shadow — only if the old #site-header element exists
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            header.classList.toggle('shadow-lg', window.pageYOffset > 100);
        });
    }

    // Mobile menu — only if the toggle button exists
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu       = document.getElementById('mobile-menu');
    const menuIcon         = document.getElementById('menu-icon');
    const closeIcon        = document.getElementById('close-icon');

    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function () {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            mobileMenu.classList.toggle('hidden');
            if (menuIcon)  menuIcon.classList.toggle('hidden');
            if (closeIcon) closeIcon.classList.toggle('hidden');
            this.setAttribute('aria-expanded', String(!isExpanded));
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                if (menuIcon)  menuIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Smooth scroll for anchor links (CSS scroll-behavior handles most cases,
    // this adds header-offset awareness)
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            const offset = header ? header.offsetHeight : 62;
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.pageYOffset - offset - 20,
                behavior: 'smooth',
            });
        });
    });

})();
