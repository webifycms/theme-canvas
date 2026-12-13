/*
 * Stops the page behind an overlay from scrolling. A counter is used so two
 * overlays opened in sequence do not unlock the page on the first close.
 */

let holders = 0;

export function lockScroll() {
    holders += 1;

    if (1 === holders) {
        document.documentElement.classList.add('canvas-scroll-locked');
    }
}

export function unlockScroll() {
    holders = Math.max(0, holders - 1);

    if (0 === holders) {
        document.documentElement.classList.remove('canvas-scroll-locked');
    }
}
