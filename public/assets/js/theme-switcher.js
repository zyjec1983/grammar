/**
 * Theme Switcher for Grammar App
 * Toggles between Bootswatch Slate (dark) and Litera (light)
 * Saves preference in localStorage
 */

(function() {
    const THEME_KEY = 'grammar_theme';
   const THEMES = {
    litera: '/grammar/public/assets/css/litera.min.css',
    slate: '/grammar/public/assets/css/slate.min.css'
};

    function setTheme(theme) {
        let link = document.getElementById('theme-stylesheet');
        if (!link) {
            link = document.createElement('link');
            link.id = 'theme-stylesheet';
            link.rel = 'stylesheet';
            document.head.appendChild(link);
        }
        link.href = THEMES[theme];
        localStorage.setItem(THEME_KEY, theme);
    }

    function getStoredTheme() {
        return localStorage.getItem(THEME_KEY) || 'litera';
    }

    window.toggleTheme = function() {
        const current = getStoredTheme();
        const next = current === 'litera' ? 'slate' : 'litera';
        setTheme(next);
    };

    // Apply stored theme on load
    setTheme(getStoredTheme());
})();