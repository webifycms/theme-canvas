/*
 * The theme's behaviour for the public site and the admin, in one module.
 *
 * Alpine is imported by its plain name `alpinejs`, which the owner's
 * `assets.php` points at a copy that ships with the theme. No bundler runs
 * over this file: the import map the page prints is what makes the name
 * resolve.
 */

import Alpine from 'alpinejs';

// Exposed on the window so that extension code can call `Alpine.data(...)`.
window.Alpine = Alpine;

/**
 * The icons the theme uses, and the name of each drawing in the sprite.
 */
const ICONS = {
    dashboard: 'grid',
    articles: 'file-text',
    pages: 'file-earmark',
    media: 'images',
    users: 'people',
    settings: 'gear',
};

/**
 * Draws an icon by name and returns the markup for it.
 *
 * The drawing is referred to by name inside the page, so the sprite has to be
 * in the page already — the admin frame puts it there. No request is made.
 *
 * @param {string} name
 * @param {string} [classes]
 * @returns {string}
 */
window.icon = (name, classes = 'canvas-icon') => {
    const id = ICONS[name] ?? '';

    return `<svg class="${classes}" aria-hidden="true"><use href="#${id}"></use></svg>`;
};

/**
 * The admin frame's behaviour.
 *
 * It owns the two settings the frame itself needs — the colour scheme and
 * whether the sidebar is open — and saves them, so the panel comes back the
 * way the user left it.
 */
window.adminApp = () => ({
    darkMode: false,
    sidebarOpen: true,

    /**
     * Sets the colour scheme from the saved choice, or from the operating
     * system's own setting when there is no saved choice.
     */
    init() {
        const stored = localStorage.getItem('admin:darkMode');

        this.darkMode =
            stored !== null
                ? stored === 'true'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;

        this.applyTheme();
    },

    /**
     * Switches the colour scheme and remembers the new choice.
     */
    toggleDark() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('admin:darkMode', String(this.darkMode));
        this.applyTheme();
    },

    /**
     * Marks the page as light or dark.
     *
     * The attribute is set as well as the class, because the attribute wins
     * over the operating system's own setting.
     */
    applyTheme() {
        const root = document.documentElement;

        root.classList.toggle('dark', this.darkMode);
        root.dataset.canvasTheme = this.darkMode ? 'dark' : 'light';
    },
});

Alpine.start();
