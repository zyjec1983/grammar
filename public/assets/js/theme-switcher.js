/**
 * Theme Switcher for Grammar App
 * Toggles between Bootswatch Slate (dark) and Litera (light)
 * Saves preference in localStorage
 */

(function() {
    const THEMES = {
        litera: 'https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/litera/bootstrap.min.css',
        slate:  'https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/slate/bootstrap.min.css'
    };
    const STORAGE_KEY = 'grammar_theme';

    function setTheme(theme) {
        const link = document.getElementById('theme-stylesheet');
        if (link) {
            link.href = THEMES[theme];
        }
        // This line is CRITICAL for the CSS rules above to work
        document.documentElement.setAttribute('data-bs-theme', theme === 'slate' ? 'dark' : 'light');
        localStorage.setItem(STORAGE_KEY, theme);
    }

    function getStoredTheme() {
        return localStorage.getItem(STORAGE_KEY) || 'litera';
    }

    window.toggleTheme = function() {
        const current = getStoredTheme();
        const next = current === 'litera' ? 'slate' : 'litera';
        setTheme(next);
    };

    setTheme(getStoredTheme());
})();