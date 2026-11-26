/**
 * The fixed navbar is transparent at the top of the page, but the scrolled
 * page puts a brown hero behind it. Switch to the white-on-dark treatment so
 * the logo, trigger and CTA never disappear into the background.
 */
const root = document.documentElement;

let raf = 0;

const update = () => {
    raf = 0;
    root.classList.toggle('cv-nav-scrolled', window.scrollY > 80);
};

const schedule = () => {
    if (!raf) {
        raf = requestAnimationFrame(update);
    }
};

update();
window.addEventListener('scroll', schedule, { passive: true });
