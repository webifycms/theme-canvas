/*
 * Focus helpers for the two overlays. Keyboard users must be able to reach
 * every control inside the drawer, and must not be able to tab out of it by
 * accident.
 */

const FOCUSABLE = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

/**
 * Lists the visible controls inside a container, in reading order.
 *
 * @param {HTMLElement} container
 * @returns {HTMLElement[]}
 */
export function getFocusable(container) {
    return Array.from(container.querySelectorAll(FOCUSABLE)).filter(
        (element) => element.getClientRects().length > 0,
    );
}

/**
 * Keeps Tab and Shift+Tab inside the container.
 *
 * Without this, a press of Tab from the last control would move focus to the
 * page behind the drawer, which is hidden from assistive technology.
 *
 * @param {KeyboardEvent} event
 * @param {HTMLElement} container
 */
export function trapTabKey(event, container) {
    if ('Tab' !== event.key) {
        return;
    }

    const focusable = getFocusable(container);

    if (0 === focusable.length) {
        event.preventDefault();
        return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    const active = document.activeElement;

    if (event.shiftKey && (active === first || !container.contains(active))) {
        event.preventDefault();
        last.focus();
        return;
    }

    if (!event.shiftKey && (active === last || !container.contains(active))) {
        event.preventDefault();
        first.focus();
    }
}
