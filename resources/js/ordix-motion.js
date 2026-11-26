/**
 * Motion layer for the public landing page only.
 *
 * The timings/easings live in resources/css/app.css; this module only decides
 * *when* a state applies (entry, scroll position, hover) and writes the few
 * CSS custom properties that cannot be expressed declaratively.
 * It is a no-op on every other page of the application.
 */
const scope = document.querySelector('[data-cv-motion]');

if (scope) {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const markReady = () => document.body.classList.add('cv-motion-ready');
    const root = document.documentElement;

    if (root.classList.contains('cv-loading')) {
        // Start the hero phrase as soon as the preloader curtain lifts — no
        // extra gate after the page becomes visible.
        const observer = new MutationObserver(() => {
            if (!root.classList.contains('cv-loading')) {
                observer.disconnect();
                markReady();
            }
        });
        observer.observe(root, { attributes: true, attributeFilter: ['class'] });
    } else {
        requestAnimationFrame(markReady);
    }

    if (!prefersReducedMotion) {
        const parallaxItems = [...scope.querySelectorAll('[data-cv-parallax]')].map((element) => ({
            element,
            fromShift: Number(element.dataset.shiftFrom ?? 40),
            toShift: Number(element.dataset.shiftTo ?? -40),
            fromScale: Number(element.dataset.scaleFrom ?? 0.97),
            toScale: Number(element.dataset.scaleTo ?? 1),
        }));

        let ticking = false;

        const paintParallax = () => {
            ticking = false;
            const viewport = window.innerHeight;

            for (const item of parallaxItems) {
                const rect = item.element.getBoundingClientRect();
                if (rect.bottom < -200 || rect.top > viewport + 200) {
                    continue;
                }

                const progress = Math.min(1, Math.max(0, (viewport - rect.top) / (viewport + rect.height)));
                const shift = item.fromShift + (item.toShift - item.fromShift) * progress;
                const scale = item.fromScale + (item.toScale - item.fromScale) * progress;

                item.element.style.setProperty('--cv-shift', `${shift.toFixed(2)}px`);
                item.element.style.setProperty('--cv-scale', scale.toFixed(4));
            }
        };

        const scheduleParallax = () => {
            if (ticking) {
                return;
            }
            ticking = true;
            requestAnimationFrame(paintParallax);
        };

        window.addEventListener('scroll', scheduleParallax, { passive: true });
        window.addEventListener('resize', scheduleParallax);
        scheduleParallax();

        // Wheel scrolling is left native. The previous target/lerp loop delayed
        // every wheel event and felt laggy; only the parallax paint is scheduled
        // here, so scrolling responds immediately.
    }

    const revealItems = [...scope.querySelectorAll('[data-cv-reveal]')];

    if ('IntersectionObserver' in window && revealItems.length > 0) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) {
                        continue;
                    }
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            },
            { threshold: 0.18, rootMargin: '0px 0px -8% 0px' },
        );

        revealItems.forEach((element) => revealObserver.observe(element));
    } else {
        revealItems.forEach((element) => element.classList.add('is-visible'));
    }

    if (!prefersReducedMotion) {
        scope.querySelectorAll('.cv-squiggle-link').forEach((link) => {
            const path = link.querySelector('.cv-squiggle path');
            if (!path || !window.matchMedia('(pointer: fine)').matches) {
                return;
            }

            const length = path.getTotalLength();
            let eraseTimer;

            path.style.strokeDasharray = String(length);
            path.style.strokeDashoffset = String(length);

            const draw = () => {
                window.clearTimeout(eraseTimer);
                path.style.transition = 'none';
                path.style.strokeDashoffset = String(length);
                void path.getBoundingClientRect();
                path.style.transition = `stroke-dashoffset 500ms cubic-bezier(0.65, 0, 0.35, 1)`;
                path.style.strokeDashoffset = '0';
            };

            const erase = () => {
                path.style.transition = 'stroke-dashoffset 350ms ease-in';
                path.style.strokeDashoffset = String(-length);
                eraseTimer = window.setTimeout(() => {
                    path.style.transition = 'none';
                    path.style.strokeDashoffset = String(length);
                }, 360);
            };

            link.addEventListener('mouseenter', draw);
            link.addEventListener('mouseleave', erase);
            link.addEventListener('focus', draw);
            link.addEventListener('blur', erase);
        });
    }
}
