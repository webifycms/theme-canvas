/*
 * The app drawer: shared open/closed state, plus the panel's own filter.
 *
 * Opening the drawer hides the page behind it from assistive technology and
 * the keyboard, locks scrolling, and puts the cursor in the drawer's search
 * field. Closing undoes all of that and returns focus to the button that
 * opened it, so a keyboard user is never dropped at the top of the page.
 */

import { filterModules } from '../core/apps.js';
import { trapTabKey } from '../core/focus.js';
import { lockScroll, unlockScroll } from '../core/scroll-lock.js';

/**
 * Builds the store Alpine reads as `$store.appDrawer`.
 *
 * @returns {object}
 */
export function createAppDrawerStore() {
    return {
        isOpen: false,
        lastFocused: null,

        /**
         * @param {HTMLElement|null} trigger
         */
        open(trigger = null) {
            if (this.isOpen) {
                return;
            }

            this.lastFocused = trigger instanceof HTMLElement ? trigger : document.activeElement;
            this.isOpen = true;

            const shell = document.getElementById('canvas-shell');

            if (shell) {
                shell.inert = true;
            }

            lockScroll();
        },

        close() {
            if (!this.isOpen) {
                return;
            }

            this.isOpen = false;

            const shell = document.getElementById('canvas-shell');

            if (shell) {
                shell.inert = false;
            }

            unlockScroll();

            if (this.lastFocused instanceof HTMLElement) {
                this.lastFocused.focus();
            }

            this.lastFocused = null;
        },
    };
}

/**
 * Builds the drawer panel's Alpine data: its filter and keyboard handling.
 *
 * @returns {object}
 */
export function createDrawerPanel() {
    return {
        query: '',

        get apps() {
            return filterModules(this.query);
        },

        get appCount() {
            return this.apps.length;
        },

        trapFocus(event) {
            trapTabKey(event, this.$refs.panel);
        },

        /**
         * Escape clears a typed search first, then closes the drawer. Doing
         * it in that order means one Escape never throws away both.
         */
        clearOrClose() {
            if ('' !== this.query.trim()) {
                this.query = '';
                this.$refs.search?.focus();

                return;
            }

            this.$store.appDrawer.close();
        },

        /**
         * The template has one page, so a module opens by changing the hash.
         * A real installation would replace this with a normal link.
         *
         * @param {{href: string}} app
         */
        launch(app) {
            window.location.hash = app.href;
            this.$store.appDrawer.close();
        },

        init() {
            this.$watch('$store.appDrawer.isOpen', (isOpen) => {
                if (isOpen) {
                    // The drawer becomes visible in this same update, so the
                    // focus waits for the new layout before reaching for the
                    // search field. Focusing a hidden field does nothing.
                    this.$nextTick(() => this.$refs.search?.focus());

                    return;
                }

                this.query = '';
            });
        },
    };
}
