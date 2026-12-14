(() => {
    const root = document.documentElement;
    const buttons = document.querySelectorAll('[data-theme-toggle]');
    const topbar = document.querySelector('.topbar');
    if (topbar) {
        const updateTopbarSpace = () => {
            root.style.setProperty('--topbar-height', `${topbar.getBoundingClientRect().height}px`);
        };
        updateTopbarSpace();
        if ('ResizeObserver' in window) new ResizeObserver(updateTopbarSpace).observe(topbar);
        else window.addEventListener('resize', updateTopbarSpace);
    }

    const applyTheme = (theme, persist = false) => {
        root.dataset.theme = theme;
        buttons.forEach(button => {
            const icon = button.querySelector('[data-theme-icon]');
            button.setAttribute('aria-checked', String(theme === 'dark'));
            button.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            if (icon) icon.textContent = String.fromCodePoint(theme === 'dark' ? 9790 : 9728);
        });
        if (persist) {
            try { localStorage.setItem('capstone-theme', theme); } catch (error) { /* Theme still changes for this page. */ }
        }
    };

    applyTheme(root.dataset.theme === 'dark' ? 'dark' : 'light');
    buttons.forEach(button => button.addEventListener('click', () => {
        applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark', true);
    }));

    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        if (!input) return;
        button.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.classList.toggle('is-visible', visible);
            button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        });
    });
})();
