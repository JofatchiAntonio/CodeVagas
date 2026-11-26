/**
 * CodeVagas Landing Motion & Interactions.
 *
 * Princípios aplicados:
 * - Apenas propriedades GPU-friendly (transform, opacity, clip-path, filter < 20px).
 * - Interrupções limpas com transições CSS em vez de keyframes reiniciáveis.
 * - Efeitos de ponteiro/magnéticos condicionados a `(hover: hover) and (pointer: fine)`.
 * - Respeito integral a `prefers-reduced-motion`.
 */
const landing = document.querySelector('[data-cv-landing]');

if (landing) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    initParallax(landing, reduceMotion);
    initScrollReveals(landing, reduceMotion);
    initMagneticButtons(landing, reduceMotion, finePointer);
    initWorkbench(landing);
    initJobsLedger(landing);
    initDualTabs(landing);
    initQuotes(landing);
}

function initParallax(landing, reduceMotion) {
    const parallaxNodes = reduceMotion ? [] : [...landing.querySelectorAll('[data-lp-parallax]')];
    if (parallaxNodes.length === 0) {
        return;
    }

    let raf = 0;

    const update = () => {
        raf = 0;
        const y = window.scrollY;
        if (y >= window.innerHeight * 1.2) {
            return;
        }

        for (const node of parallaxNodes) {
            const factor = Number.parseFloat(node.dataset.lpParallax || '0.12');
            node.style.transform = `translate3d(0, ${(y * factor).toFixed(1)}px, 0)`;
        }
    };

    const schedule = () => {
        if (!raf) {
            raf = requestAnimationFrame(update);
        }
    };

    update();
    window.addEventListener('scroll', schedule, { passive: true });
}

function initScrollReveals(landing, reduceMotion) {
    const sections = [...landing.querySelectorAll('[data-lp-reveal]')];
    const clipTitles = [...landing.querySelectorAll('[data-lp-clip-reveal]')];
    const staggers = [...landing.querySelectorAll('[data-lp-stagger]')];
    const diagram = landing.querySelector('[data-lp-diagram]');

    const revealSection = (section) => {
        section.classList.add('is-in');
        for (const el of section.querySelectorAll('[data-lp-clip-reveal], [data-lp-stagger]')) {
            el.classList.add('is-in');
        }
        const innerDiagram = section.querySelector('[data-lp-diagram]');
        if (innerDiagram) {
            innerDiagram.classList.add('is-drawn');
        }
    };

    if (reduceMotion || !('IntersectionObserver' in window)) {
        for (const s of sections) revealSection(s);
        for (const el of clipTitles) el.classList.add('is-in');
        for (const el of staggers) el.classList.add('is-in');
        if (diagram) diagram.classList.add('is-drawn');
        return;
    }

    for (const el of [...sections, ...clipTitles, ...staggers]) {
        el.classList.add('is-armed');
    }

    const revealPastViewport = () => {
        const thresholdY = window.innerHeight * 0.94;
        for (const section of sections) {
            if (!section.classList.contains('is-in') && section.getBoundingClientRect().top <= thresholdY) {
                revealSection(section);
            }
        }
    };

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting || entry.boundingClientRect.top <= window.innerHeight) {
                    revealSection(entry.target);
                    observer.unobserve(entry.target);
                }
            }
        },
        { threshold: 0.06, rootMargin: '0px 0px -4% 0px' },
    );

    for (const section of sections) {
        observer.observe(section);
    }

    revealPastViewport();
    window.addEventListener('scroll', revealPastViewport, { passive: true });
}

function initMagneticButtons(landing, reduceMotion, finePointer) {
    if (reduceMotion || !finePointer) {
        return;
    }

    const buttons = landing.querySelectorAll('[data-lp-magnetic]');

    for (const btn of buttons) {
        let tx = 0;
        let ty = 0;
        let cx = 0;
        let cy = 0;
        let raf = 0;
        let hovering = false;

        const tick = () => {
            cx += (tx - cx) * 0.22;
            cy += (ty - cy) * 0.22;

            if (!hovering && Math.abs(cx) < 0.05 && Math.abs(cy) < 0.05) {
                btn.style.transform = '';
                raf = 0;
                return;
            }

            btn.style.transform = `translate3d(${cx.toFixed(2)}px, ${cy.toFixed(2)}px, 0)`;
            raf = requestAnimationFrame(tick);
        };

        const ensureLoop = () => {
            if (!raf) {
                raf = requestAnimationFrame(tick);
            }
        };

        btn.addEventListener('pointermove', (event) => {
            const rect = btn.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / rect.width - 0.5;
            const relY = (event.clientY - rect.top) / rect.height - 0.5;
            hovering = true;
            tx = relX * 10;
            ty = relY * 8;
            ensureLoop();
        });

        btn.addEventListener('pointerdown', () => {
            hovering = false;
            tx = 0;
            ty = 0;
            btn.style.transform = '';
        });

        btn.addEventListener('pointerleave', () => {
            hovering = false;
            tx = 0;
            ty = 0;
            ensureLoop();
        });
    }
}

function initWorkbench(landing) {
    const root = landing.querySelector('[data-lp-workbench]');
    if (!root) {
        return;
    }

    const tabs = [...root.querySelectorAll('[data-wb-tab]')];
    const panel = root.querySelector('[data-wb-panel]');
    const roleEl = root.querySelector('[data-wb-role]');
    const companyEl = root.querySelector('[data-wb-company]');
    const locationEl = root.querySelector('[data-wb-location]');
    const scoreEl = root.querySelector('[data-wb-score]');
    const salaryEl = root.querySelector('[data-wb-salary]');
    const snippetEl = root.querySelector('[data-wb-snippet]');
    const criteriaEl = root.querySelector('[data-wb-criteria]');

    let switchTimer = 0;

    const selectTab = (btn) => {
        const payload = JSON.parse(btn.dataset.wbPayload || '{}');

        for (const tab of tabs) {
            const active = tab === btn;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        }

        if (panel) {
            panel.classList.add('is-switching');
            window.clearTimeout(switchTimer);
            switchTimer = window.setTimeout(() => {
                panel.classList.remove('is-switching');
            }, 140);
        }

        if (roleEl) roleEl.textContent = payload.role || '';
        if (companyEl) companyEl.textContent = payload.company || '';
        if (locationEl) locationEl.textContent = payload.location || '';
        if (scoreEl) scoreEl.textContent = String(payload.score || 0);
        if (salaryEl) salaryEl.textContent = payload.salary || '';
        if (snippetEl) snippetEl.textContent = payload.snippet || '';

        if (criteriaEl && Array.isArray(payload.criteria)) {
            const rows = [...criteriaEl.querySelectorAll('.cv-lp-criterion')];
            payload.criteria.forEach((item, index) => {
                const row = rows[index];
                if (!row) return;
                const spans = row.querySelectorAll('.cv-lp-criterion__head span');
                if (spans[0]) spans[0].textContent = item.name;
                if (spans[1]) spans[1].textContent = item.level;
                const fill = row.querySelector('.cv-lp-criterion__fill');
                if (fill) {
                    fill.style.transform = `scaleX(${Math.max(0, Math.min(1, item.pct / 100))})`;
                }
            });
        }
    };

    for (const tab of tabs) {
        tab.addEventListener('click', () => selectTab(tab));
    }
}

function syncClipTabs(container, activeIndex) {
    const activeLayer = container.querySelector('[data-tabs-active-layer]');
    const buttons = [...container.querySelectorAll('[role="tab"]')];
    const target = buttons[activeIndex];
    if (!activeLayer || !target) {
        return;
    }

    const totalWidth = container.clientWidth;
    if (!totalWidth) {
        return;
    }

    const leftPct = (target.offsetLeft / totalWidth) * 100;
    const rightPct = ((totalWidth - (target.offsetLeft + target.offsetWidth)) / totalWidth) * 100;
    activeLayer.style.clipPath = `inset(0 ${Math.max(0, rightPct).toFixed(2)}% 0 ${Math.max(0, leftPct).toFixed(2)}%)`;
}

function initJobsLedger(landing) {
    const section = landing.querySelector('[data-lp-jobs]');
    if (!section) {
        return;
    }

    const tabContainer = section.querySelector('[data-lp-tabs]');
    const tabs = [...section.querySelectorAll('[data-tab-target]')];
    const jobs = [...section.querySelectorAll('[data-job-item]')];
    const statusEl = section.querySelector('[data-jobs-status]');
    const skillButtons = [...section.querySelectorAll('[data-skill-filter]')];
    const skillReset = section.querySelector('[data-skill-reset]');

    let activeCategory = 'todas';
    let activeSkill = '';

    const applyFilters = () => {
        let visibleCount = 0;

        for (const job of jobs) {
            const cat = job.dataset.jobCategory || '';
            const skills = (job.dataset.jobSkills || '').split('|');
            const matchesCat = activeCategory === 'todas' || cat === activeCategory;
            const matchesSkill = !activeSkill || skills.includes(activeSkill);

            job.hidden = !matchesCat;
            if (matchesCat) {
                visibleCount += 1;
            }

            job.classList.toggle('is-highlighted', Boolean(activeSkill && matchesSkill));
            job.classList.toggle('is-dimmed', Boolean(activeSkill && !matchesSkill));
        }

        if (statusEl) {
            if (activeSkill) {
                const matchingTotal = jobs.filter((j) => !j.hidden && (j.dataset.jobSkills || '').split('|').includes(activeSkill)).length;
                statusEl.innerHTML = `A destacar <strong>${matchingTotal}</strong> vaga(s) compatíveis com <strong>${escapeHtml(activeSkill)}</strong>.`;
            } else {
                statusEl.innerHTML = `A mostrar <strong>${visibleCount}</strong> oportunidade(s) curadas — clique numa linha para inspecionar os critérios.`;
            }
        }
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            activeCategory = tab.dataset.tabTarget || 'todas';
            tabs.forEach((btn, i) => btn.setAttribute('aria-selected', i === index ? 'true' : 'false'));
            if (tabContainer) {
                syncClipTabs(tabContainer, index);
            }
            applyFilters();
        });
    });

    if (tabContainer) {
        requestAnimationFrame(() => syncClipTabs(tabContainer, 0));
        window.addEventListener('resize', () => {
            const current = tabs.findIndex((b) => b.getAttribute('aria-selected') === 'true');
            syncClipTabs(tabContainer, Math.max(0, current));
        });
    }

    for (const job of jobs) {
        const trigger = job.querySelector('[data-job-toggle]');
        const drawer = job.querySelector('[data-job-drawer]');
        if (!trigger || !drawer) continue;

        trigger.addEventListener('click', () => {
            const willOpen = !job.classList.contains('is-expanded');

            for (const other of jobs) {
                if (other === job) continue;
                other.classList.remove('is-expanded');
                const otherBtn = other.querySelector('[data-job-toggle]');
                const otherDrawer = other.querySelector('[data-job-drawer]');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                if (otherDrawer) otherDrawer.hidden = true;
            }

            job.classList.toggle('is-expanded', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            drawer.hidden = !willOpen;
        });
    }

    for (const btn of skillButtons) {
        btn.addEventListener('click', () => {
            const skill = btn.dataset.skillFilter || '';
            activeSkill = activeSkill === skill ? '' : skill;

            for (const other of skillButtons) {
                other.setAttribute('aria-pressed', other.dataset.skillFilter === activeSkill ? 'true' : 'false');
            }

            if (skillReset) {
                skillReset.hidden = !activeSkill;
            }

            applyFilters();
        });
    }

    if (skillReset) {
        skillReset.addEventListener('click', () => {
            activeSkill = '';
            for (const btn of skillButtons) {
                btn.setAttribute('aria-pressed', 'false');
            }
            skillReset.hidden = true;
            applyFilters();
        });
    }
}

function initDualTabs(landing) {
    const dual = landing.querySelector('[data-lp-dual]');
    if (!dual) {
        return;
    }

    const tabContainer = dual.querySelector('[data-lp-dual-tabs]');
    const buttons = [...dual.querySelectorAll('[data-dual-target]')];
    const views = [...dual.querySelectorAll('[data-dual-view]')];

    const select = (index) => {
        buttons.forEach((btn, i) => btn.setAttribute('aria-selected', i === index ? 'true' : 'false'));
        views.forEach((view, i) => {
            const active = i === index;
            view.classList.toggle('is-active', active);
            view.setAttribute('aria-hidden', active ? 'false' : 'true');
        });
        if (tabContainer) {
            syncClipTabs(tabContainer, index);
        }
    };

    buttons.forEach((btn, index) => {
        btn.addEventListener('click', () => select(index));
    });

    if (tabContainer) {
        requestAnimationFrame(() => syncClipTabs(tabContainer, 0));
        window.addEventListener('resize', () => {
            const current = buttons.findIndex((b) => b.getAttribute('aria-selected') === 'true');
            syncClipTabs(tabContainer, Math.max(0, current));
        });
    }
}

function initQuotes(landing) {
    const container = landing.querySelector('[data-lp-quotes]');
    if (!container) {
        return;
    }

    const items = [...container.querySelectorAll('[data-quote-item]')];
    const dots = [...container.querySelectorAll('[data-quote-dot]')];
    const prevBtn = container.querySelector('[data-quote-prev]');
    const nextBtn = container.querySelector('[data-quote-next]');

    let active = 0;

    const goTo = (nextIndex) => {
        const total = items.length;
        const normalized = ((nextIndex % total) + total) % total;
        if (normalized === active) {
            return;
        }

        const forward = nextIndex > active;
        const prevItem = items[active];
        const nextItem = items[normalized];

        // Position nextItem at its entry side before transition starts
        nextItem.style.transition = 'none';
        nextItem.style.transform = `translate3d(${forward ? '20px' : '-20px'}, 0, 0)`;
        void nextItem.offsetWidth;
        nextItem.style.transition = '';
        nextItem.style.transform = '';

        prevItem.classList.remove('is-active');
        prevItem.classList.toggle('is-exiting-left', forward);
        prevItem.setAttribute('aria-hidden', 'true');

        nextItem.classList.remove('is-exiting-left');
        nextItem.classList.add('is-active');
        nextItem.setAttribute('aria-hidden', 'false');

        dots.forEach((dot, i) => {
            const isSelected = i === normalized;
            dot.classList.toggle('is-active', isSelected);
            dot.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        });

        active = normalized;
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
    if (prevBtn) prevBtn.addEventListener('click', () => goTo(active - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => goTo(active + 1));
}

function escapeHtml(text) {
    return text.replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[char]));
}
