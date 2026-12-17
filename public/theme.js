(() => {
    const storageKey = 'drivemaster-theme';
    const root = document.documentElement;
    const applyTheme = (theme) => {
        const isDark = theme === 'dark';

        root.dataset.theme = isDark ? 'dark' : 'light';
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            button.querySelector('[data-theme-icon]').textContent = isDark ? '☀' : '☾';
            button.querySelector('[data-theme-label]').textContent = isDark ? 'Mode terang' : 'Mode gelap';
        });
    };

    applyTheme(localStorage.getItem(storageKey));
    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(root.dataset.theme);
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';

                localStorage.setItem(storageKey, nextTheme);
                applyTheme(nextTheme);
            });
        });
    });
})();
