/*
 * Turns a list of numbers into the two SVG paths the traffic chart draws: the
 * line itself and the filled area below it.
 *
 * The values are stretched to fill the box, with `padding` keeping the line
 * away from the edges. A flat list is drawn as a flat line rather than
 * dividing by zero.
 */

function toPoints(values, width, height, padding) {
    const highest = Math.max(...values);
    const lowest = Math.min(...values);
    const range = highest - lowest || 1;
    const usableWidth = width - padding * 2;
    const usableHeight = height - padding * 2;

    return values.map((value, index) => ({
        x: padding + (index * usableWidth) / Math.max(values.length - 1, 1),
        y: height - padding - ((value - lowest) / range) * usableHeight,
    }));
}

/**
 * Builds the smooth line path.
 *
 * @param {number[]} values
 * @param {number} width
 * @param {number} height
 * @param {number} [padding]
 * @returns {string}
 */
export function buildLinePath(values, width, height, padding = 12) {
    const points = toPoints(values, width, height, padding);

    return points.reduce((path, point, index) => {
        if (0 === index) {
            return `M ${point.x.toFixed(2)} ${point.y.toFixed(2)}`;
        }

        const previous = points[index - 1];
        const controlX = (previous.x + point.x) / 2;

        return `${path} C ${controlX.toFixed(2)} ${previous.y.toFixed(2)}, ${controlX.toFixed(2)} ${point.y.toFixed(2)}, ${point.x.toFixed(2)} ${point.y.toFixed(2)}`;
    }, '');
}

/**
 * Builds the path that closes the line down to the bottom edge, which the
 * chart fills with a gradient.
 *
 * @param {number[]} values
 * @param {number} width
 * @param {number} height
 * @param {number} [padding]
 * @returns {string}
 */
export function buildAreaPath(values, width, height, padding = 12) {
    const line = buildLinePath(values, width, height, padding);

    if ('' === line) {
        return '';
    }

    const points = toPoints(values, width, height, padding);
    const last = points[points.length - 1];
    const first = points[0];
    const floor = height - padding;

    return `${line} L ${last.x.toFixed(2)} ${floor} L ${first.x.toFixed(2)} ${floor} Z`;
}
