/**
 * HOCAN home page hero slideshow.
 *
 * The hero markup was written for Swiper, loaded from a CDN. The CDN assets are
 * blocked by the site Content-Security-Policy and nothing initialised the
 * slider, so all six slides rendered one after another down the page. This
 * script rotates them in place with no third-party dependency.
 */
(function () {
    'use strict';

    var root = document.querySelector('.hero-slider');

    if (!root) {
        return;
    }

    var slides = Array.prototype.slice.call(root.querySelectorAll('.hero-slide'));

    if (slides.length < 2) {
        return;
    }

    var dotsBox = root.querySelector('.swiper-pagination');
    var prevButton = root.querySelector('.swiper-button-prev');
    var nextButton = root.querySelector('.swiper-button-next');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var INTERVAL = 7000;

    var index = 0;
    var timer = null;
    var paused = false;

    function render() {
        slides.forEach(function (slide, i) {
            var isActive = i === index;

            slide.classList.toggle('is-active', isActive);
            slide.classList.toggle('swiper-slide-active', isActive);
            slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });

        if (dotsBox) {
            Array.prototype.forEach.call(dotsBox.children, function (dot, i) {
                dot.classList.toggle('is-active', i === index);
                dot.setAttribute('aria-current', i === index ? 'true' : 'false');
            });
        }
    }

    function go(step) {
        index = (index + step + slides.length) % slides.length;
        render();
    }

    function stop() {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    }

    function start() {
        if (timer || paused || reduceMotion.matches) {
            return;
        }

        timer = window.setInterval(function () {
            go(1);
        }, INTERVAL);
    }

    function restart() {
        stop();
        start();
    }

    if (dotsBox) {
        slides.forEach(function (_, i) {
            var dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'hero-dot';
            dot.setAttribute('aria-label', 'Show slide ' + (i + 1) + ' of ' + slides.length);
            dot.addEventListener('click', function () {
                index = i;
                render();
                restart();
            });

            dotsBox.appendChild(dot);
        });
    }

    if (prevButton) {
        prevButton.addEventListener('click', function () {
            go(-1);
            restart();
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            go(1);
            restart();
        });
    }

    // Pause while the visitor is reading or interacting.
    root.addEventListener('mouseenter', function () {
        paused = true;
        stop();
    });

    root.addEventListener('mouseleave', function () {
        paused = false;
        start();
    });

    root.addEventListener('focusin', function () {
        paused = true;
        stop();
    });

    root.addEventListener('focusout', function () {
        paused = false;
        start();
    });

    // Keyboard control when the slider has focus.
    root.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            go(-1);
            restart();
        } else if (event.key === 'ArrowRight') {
            go(1);
            restart();
        }
    });

    // Do not animate in a background tab.
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    render();
    start();
})();
