(function () {
    const root = document.documentElement;
    const storageKey = 'spendwise-theme';

    function normalizeTheme(theme) {
        return theme === 'dark' ? 'dark' : 'light';
    }

    let savedTheme;
    try {
        savedTheme = localStorage.getItem(storageKey);
    } catch {
        // The switch still works for this page when browser storage is unavailable.
    }
    root.dataset.theme = normalizeTheme(savedTheme);

    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('[data-theme-toggle]');

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            root.dataset.theme = theme;
            toggle.setAttribute('aria-pressed', String(isDark));
            toggle.title = isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
        }

        applyTheme(root.dataset.theme);
        toggle.addEventListener('click', function () {
            const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            applyTheme(theme);
            try {
                localStorage.setItem(storageKey, theme);
            } catch {
                // The selected theme remains active on the current page.
            }
        });

        window.addEventListener('storage', function (event) {
            if (event.key === storageKey || event.key === null) {
                applyTheme(normalizeTheme(event.newValue));
            }
        });
    });
})();
