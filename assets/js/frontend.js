/**
 * Optical Category Mega Banner – Frontend JS
 * Full-width fix, touch dropdown toggle & smooth interactions.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        // ── Full-width breakout fix ─────────────────────────────
        var wrapper = document.querySelector('.ocmb-wrapper');
        if (wrapper) {
            function setFullWidth() {
                var rect = wrapper.parentElement.getBoundingClientRect();
                wrapper.style.width = document.documentElement.clientWidth + 'px';
                wrapper.style.marginLeft = -rect.left + 'px';
            }
            setFullWidth();
            window.addEventListener('resize', setFullWidth);
        }

        // ── Touch dropdown toggle ───────────────────────────────
        var catCards = document.querySelectorAll('.ocmb-has-dropdown');
        var isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;

        if (isTouchDevice) {
            catCards.forEach(function (card) {
                var link = card.querySelector('.ocmb-cat-card-link');

                link.addEventListener('click', function (e) {
                    var dropdown = card.querySelector('.ocmb-dropdown');
                    if (!dropdown) return;

                    var isVisible = window.getComputedStyle(dropdown).visibility === 'visible';

                    if (!isVisible) {
                        e.preventDefault();
                        catCards.forEach(function (other) {
                            if (other !== card) {
                                other.classList.remove('ocmb-touch-open');
                            }
                        });
                        card.classList.toggle('ocmb-touch-open');
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.ocmb-cat-card')) {
                    catCards.forEach(function (card) {
                        card.classList.remove('ocmb-touch-open');
                    });
                }
            });
        }

        // ── Animate hero on scroll ──────────────────────────────
        var heroes = document.querySelectorAll('.ocmb-hero');
        if (heroes.length && 'IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('ocmb-hero-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            heroes.forEach(function (hero) {
                observer.observe(hero);
            });
        }
    });
})();
