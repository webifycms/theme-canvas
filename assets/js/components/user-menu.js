/*
 * The account menu in the top bar.
 *
 * Clicking the trigger opens it, clicking anywhere else closes it, and Escape
 * closes it and puts focus back on the trigger. Arrow keys walk the items so
 * the menu works without a mouse.
 */

export function createUserMenu() {
    return {
        isOpen: false,
        activeIndex: -1,

        toggle() {
            if (this.isOpen) {
                this.close();

                return;
            }

            this.open();
        },

        open() {
            this.isOpen = true;
            this.activeIndex = -1;
        },

        /**
         * @param {boolean} [restoreFocus] Put focus back on the trigger when
         *     the menu was dismissed from the keyboard.
         */
        close(restoreFocus = false) {
            this.isOpen = false;
            this.activeIndex = -1;

            if (restoreFocus) {
                this.$refs.trigger?.focus();
            }
        },

        items() {
            return Array.from(this.$refs.menu?.querySelectorAll('[role="menuitem"]') ?? []);
        },

        /**
         * @param {number} step 1 for the next item, -1 for the previous one.
         */
        move(step) {
            if (!this.isOpen) {
                this.open();
            }

            const items = this.items();

            if (0 === items.length) {
                return;
            }

            this.activeIndex = (this.activeIndex + step + items.length) % items.length;
            items[this.activeIndex].focus();
        },

        init() {
            this.onPointerDown = (event) => {
                if (!this.$el.contains(event.target)) {
                    this.close();
                }
            };

            document.addEventListener('pointerdown', this.onPointerDown);
        },

        destroy() {
            document.removeEventListener('pointerdown', this.onPointerDown);
        },
    };
}
