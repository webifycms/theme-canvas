/*
 * The keyboard shortcut the page listens for. It is kept here rather than in
 * the search component so a second caller can use the same rule.
 */

/**
 * True for Ctrl+K on Windows and Linux, and Command+K on a Mac.
 *
 * @param {KeyboardEvent} event
 * @returns {boolean}
 */
export function isCommandK(event) {
    return (
        (event.metaKey || event.ctrlKey) &&
        !event.altKey &&
        !event.shiftKey &&
        'k' === event.key.toLowerCase()
    );
}
