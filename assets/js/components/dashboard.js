/*
 * The traffic chart's state.
 *
 * The figures, the articles and the rest of the dashboard are written by the
 * server; only the chart needs a browser, because switching the range redraws
 * it without reloading the page. The three ranges and their numbers live here
 * so the chart has something to switch between.
 */

import { buildAreaPath, buildLinePath } from '../core/chart.js';

const TRAFFIC = {
    '7d': {
        caption: 'last 7 days',
        values: [420, 610, 540, 720, 660, 880, 810],
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        delta: 14.2,
    },
    '30d': {
        caption: 'last 30 days',
        values: [380, 460, 520, 490, 610, 720, 690, 780, 860, 820, 940, 1010],
        labels: ['1', '6', '12', '18', '24', '30'],
        delta: 9.7,
    },
    '90d': {
        caption: 'last 90 days',
        values: [220, 310, 280, 390, 460, 420, 540, 610, 580, 720, 800, 910],
        labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
        delta: 23.5,
    },
};

export function createDashboardPage() {
    return {
        range: '7d',

        ranges: [
            { id: '7d', label: '7 days' },
            { id: '30d', label: '30 days' },
            { id: '90d', label: '90 days' },
        ],

        get traffic() {
            const data = TRAFFIC[this.range] ?? TRAFFIC['7d'];
            const total = data.values.reduce((sum, value) => sum + value, 0);

            return {
                ...data,
                total: new Intl.NumberFormat().format(total),
                line: buildLinePath(data.values, 600, 200, 14),
                area: buildAreaPath(data.values, 600, 200, 14),
                deltaLabel: `${0 <= data.delta ? '+' : ''}${data.delta.toFixed(1)}%`,
                isUp: 0 <= data.delta,
            };
        },

        /**
         * @param {string} next
         */
        selectRange(next) {
            if (next in TRAFFIC) {
                this.range = next;
            }
        },
    };
}
