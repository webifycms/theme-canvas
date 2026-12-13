/*
 * The top-bar search.
 *
 * It matches module names, descriptions and hidden keywords. Results appear
 * as you type, the arrow keys move through them, Enter opens the highlighted
 * one, and Ctrl/Command+K focuses the field from anywhere on the page.
 */

import { filterModules } from '../core/apps.js';
import { isCommandK } from '../core/keyboard.js';

export function createSearchBox() {
    return {
        query: '',
        isOpen: false,
        activeIndex: 0,
        shortcutLabel: 'Ctrl K',

        get results() {
            return filterModules(this.query).slice(0, 6);
        },

        get activeId() {
            if (0 === this.results.length) {
                return null;
            }

            return `search-option-${Math.min(this.activeIndex, this.results.length - 1)}`;
        },

        /**
         * Called on focus and on every keystroke. An empty field keeps the
         * result list shut, so clicking into the box shows no noise.
         */
        open() {
            if ('' === this.query.trim()) {
                this.isOpen = false;

                return;
            }

            this.isOpen = true;
        },

        close() {
            this.isOpen = false;
            this.activeIndex = 0;
        },

        refresh() {
            this.activeIndex = 0;
            this.open();
        },

        /**
         * @param {number} step 1 for the next result, -1 for the previous one.
         */
        move(step) {
            if (!this.isOpen) {
                this.open();
            }

            const count = this.results.length;

            if (0 === count) {
                return;
            }

            this.activeIndex = (this.activeIndex + step + count) % count;

            this.$nextTick(() => {
                const active = this.$refs.results?.querySelector('.is-active');

                active?.scrollIntoView({ block: 'nearest' });
            });
        },

        /**
         * Opens a result, or the first one when Enter is pressed without
         * having moved the highlight.
         *
         * @param {number} [index]
         */
        choose(index = this.activeIndex) {
            const app = this.results[index] ?? this.results[0];

            if (!app) {
                return;
            }

            window.location.hash = app.href;
            this.query = '';
            this.close();
        },

        init() {
            this.shortcutLabel = /Mac|iPhone|iPad/.test(navigator.userAgent) ? '⌘ K' : 'Ctrl K';

            this.onShortcut = (event) => {
                if (!isCommandK(event) || this.$store.appDrawer.isOpen) {
                    return;
                }

                event.preventDefault();
                this.$refs.input?.focus();
                this.open();
            };

            this.onPointerDown = (event) => {
                if (!this.$el.contains(event.target)) {
                    this.close();
                }
            };

            window.addEventListener('keydown', this.onShortcut);
            document.addEventListener('pointerdown', this.onPointerDown);
        },

        destroy() {
            window.removeEventListener('keydown', this.onShortcut);
            document.removeEventListener('pointerdown', this.onPointerDown);
        },
    };
}
