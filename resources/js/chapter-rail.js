/**
 * Índice lateral do "Atlas em Capítulos".
 *
 * O progresso é uma função da posição de scroll (como a referência faz com o
 * stepIndex das cenas), não uma animação temporal: só atualiza em rAF e usa
 * transform/opacity para não gerar layout. O capítulo ativo é o que cruza a
 * linha de leitura a 38% da altura da janela.
 */
const rail = document.querySelector('[data-lp-rail]');

if (rail) {
    const links = [...rail.querySelectorAll('[data-lp-rail-link]')];
    const chapters = links
        .map((link) => document.getElementById(link.dataset.lpRailLink || ''))
        .filter(Boolean);
    const fill = rail.querySelector('[data-lp-rail-fill]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // A referência não usa scrollIntoView: o controlador interpola a posição
    // com factor 0.33 por frame (ease-out inercial). Replicamos exactamente
    // esse mecanismo para a transição entre capítulos.
    const PAGER_LERP = 0.33;
    let pageRaf = 0;
    let targetY = 0;
    let raf = 0;

    const update = () => {
        raf = 0;

        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollable > 0
            ? Math.min(1, Math.max(0, window.scrollY / scrollable))
            : 0;

        if (fill) {
            fill.style.transform = `scaleY(${progress.toFixed(4)})`;
        }

        const readingLine = window.scrollY + window.innerHeight * 0.38;
        let active = 0;

        chapters.forEach((chapter, index) => {
            if (chapter.getBoundingClientRect().top + window.scrollY <= readingLine) {
                active = index;
            }
        });

        links.forEach((link, index) => {
            const isActive = index === active;
            link.classList.toggle('is-active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'true');
            } else {
                link.removeAttribute('aria-current');
            }
        });

        rail.classList.toggle('is-on-dark', chapters[active]?.dataset.lpTone === 'dark');
    };

    const schedule = () => {
        if (!raf) {
            raf = requestAnimationFrame(update);
        }
    };

    const stopPaging = () => {
        if (pageRaf) {
            cancelAnimationFrame(pageRaf);
            pageRaf = 0;
        }
    };

    const pageStep = () => {
        const delta = targetY - window.scrollY;
        if (Math.abs(delta) < 0.5) {
            window.scrollTo(0, targetY);
            pageRaf = 0;
            schedule();
            return;
        }

        window.scrollTo(0, window.scrollY + delta * PAGER_LERP);
        pageRaf = requestAnimationFrame(pageStep);
    };

    const goToChapter = (element) => {
        const top = Math.max(0, element.getBoundingClientRect().top + window.scrollY);
        stopPaging();

        if (reduceMotion) {
            window.scrollTo(0, top);
            schedule();
            return;
        }

        targetY = top;
        pageRaf = requestAnimationFrame(pageStep);
    };

    for (const link of links) {
        link.addEventListener('click', (event) => {
            const target = document.getElementById(link.dataset.lpRailLink || '');
            if (!target) {
                return;
            }

            event.preventDefault();
            goToChapter(target);
            window.history.replaceState(null, '', `#${target.id}`);
        });
    }

    update();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', () => {
        stopPaging();
        schedule();
    });
    window.addEventListener('wheel', stopPaging, { passive: true });
    window.addEventListener('touchstart', stopPaging, { passive: true });
}
