/**
 * Scroll-driven hero: 9 brown-backed frames crossfaded continuously with the
 * scroll position, plus a staggered headline reveal.
 *
 * The frames are baked with the brown background instead of using
 * mix-blend-mode: lighten. That makes a 50/50 blend a true linear dissolve
 * between two images, not a bright "max()" ghost of both at once.
 */
const section = document.querySelector('[data-cv-hero-sequence]');

if (section && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const frames = [...section.querySelectorAll('[data-cv-hero-frame]')];
    const lines = [...section.querySelectorAll('[data-cv-scroll-line]')];

    // Share of the distance between two frames used for the dissolve.
    const CROSSFADE = 0.46;

    const clamp = (value) => Math.min(1, Math.max(0, value));
    const smoothstep = (value) => value * value * (3 - 2 * value);
    const easeInOut = (value) =>
        value < 0.5 ? 4 * value * value * value : 1 - Math.pow(-2 * value + 2, 3) / 2;

    let raf = 0;
    let pair = [-1, -1];

    // Decode up front so the first scroll never shows an undecoded frame.
    frames.forEach((frame) => {
        if (typeof frame.decode === 'function') {
            frame.decode().catch(() => {});
        }
    });

    const paint = () => {
        raf = 0;

        const rect = section.getBoundingClientRect();
        const distance = Math.max(1, section.offsetHeight - window.innerHeight);
        const progress = clamp(-rect.top / distance);

        // Frame centres are evenly spaced from 0 to frames.length - 1, so
        // frame 01 is fully visible at the top and frame 09 at the bottom.
        const position = progress * (frames.length - 1);
        const from = Math.min(frames.length - 2, Math.floor(position));
        const within = position - from;
        const start = (1 - CROSSFADE) / 2;
        const blend = smoothstep(clamp((within - start) / CROSSFADE, 0, 1));

        if (from !== pair[0]) {
            pair.forEach((index) => {
                if (index >= 0) {
                    frames[index].style.opacity = '0';
                }
            });
            pair = [from, from + 1];
        }
        frames[from].style.opacity = (1 - blend).toFixed(3);
        frames[from + 1].style.opacity = blend.toFixed(3);

        const zoom = easeInOut(progress);
        section.style.setProperty('--cv-hero-zoom', (1 + zoom * 0.12).toFixed(3));

        const text = easeInOut(clamp((progress - 0.42) / 0.5));
        section.style.setProperty('--cv-hero-text', text.toFixed(3));

        const stagger = 0.07;
        const span = Math.max(0.001, 1 - (lines.length - 1) * stagger);
        lines.forEach((line, index) => {
            const revealed = clamp((text - index * stagger) / span);
            line.style.setProperty('--p', revealed.toFixed(3));
        });
    };

    const schedule = () => {
        if (!raf) {
            raf = requestAnimationFrame(paint);
        }
    };

    section.classList.add('is-ready');
    paint();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
}
