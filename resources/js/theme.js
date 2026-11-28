const STORAGE_KEY = 'codevagas-theme';

const ICONS = `
    <svg class="cv-theme-toggle__sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
    </svg>
    <svg class="cv-theme-toggle__moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z" />
    </svg>
`;

function savedTheme() {
    try {
        return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
        return null;
    }
}

function systemPrefersDark() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
}

function applyTheme(dark) {
    const root = document.documentElement;
    root.classList.toggle('dark', dark);
    root.style.colorScheme = dark ? 'dark' : 'light';

    const label = dark ? 'Ativar modo claro' : 'Ativar modo escuro';
    document.querySelectorAll('[data-cv-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
    });
}

function persist(dark) {
    try {
        localStorage.setItem(STORAGE_KEY, dark ? 'dark' : 'light');
    } catch (e) {
        // Preferência mantida apenas durante a sessão.
    }
}

export function initTheme() {
    const stored = savedTheme();
    applyTheme(stored ? stored === 'dark' : systemPrefersDark());

    window.cvToggleTheme = function () {
        const dark = !document.documentElement.classList.contains('dark');
        applyTheme(dark);
        persist(dark);
    };

    // A landing tem markup protegido; o botão é criado aqui para não a editar.
    if (!document.querySelector('[data-cv-theme-toggle]') && document.body) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'cv-theme-toggle';
        button.setAttribute('data-cv-theme-toggle', '');
        button.setAttribute('onclick', 'window.cvToggleTheme && window.cvToggleTheme()');
        button.innerHTML = ICONS;
        document.body.appendChild(button);
        applyTheme(document.documentElement.classList.contains('dark'));
    }
}
