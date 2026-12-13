/*
 * The light/dark mode state.
 *
 * On the first visit there is no saved choice, so the operating system is
 * followed. Pressing the switch saves an explicit choice and stops following
 * the system; the page then keeps that choice on the next visit.
 */

const STORAGE_KEY = 'canvas:theme';
const darkQuery = window.matchMedia('(prefers-color-scheme: dark)');

function readPreference() {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);

        if ('light' === saved || 'dark' === saved) {
            return saved;
        }
    } catch {
        // Storage can be blocked; the system setting still works.
    }

    return 'system';
}

function resolveMode(preference) {
    if ('system' === preference) {
        return darkQuery.matches ? 'dark' : 'light';
    }

    return preference;
}

function paint(mode) {
    const root = document.documentElement;

    root.dataset.theme = mode;
    root.style.colorScheme = mode;
}

/**
 * Builds the store Alpine reads as `$store.theme`.
 *
 * @returns {object}
 */
export function createThemeStore() {
    const preference = readPreference();

    return {
        preference,
        mode: resolveMode(preference),

        get isDark() {
            return 'dark' === this.mode;
        },

        toggle() {
            this.setPreference(this.isDark ? 'light' : 'dark');
        },

        /**
         * Switches mode and remembers the choice. Only an explicit choice is
         * stored, so "follow the system" survives a reload.
         *
         * @param {'light'|'dark'} next
         */
        setPreference(next) {
            this.preference = next;
            this.mode = resolveMode(next);
            paint(this.mode);

            try {
                localStorage.setItem(STORAGE_KEY, next);
            } catch {
                // The switch still works for this visit.
            }
        },

        init() {
            paint(this.mode);
        },

        /**
         * Called once Alpine is running, so changes made here reach the page.
         * Only users who have not made a choice follow the system live.
         */
        watchSystem() {
            darkQuery.addEventListener('change', () => {
                if ('system' === this.preference) {
                    this.mode = resolveMode('system');
                    paint(this.mode);
                }
            });
        },
    };
}
