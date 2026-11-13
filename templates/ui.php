<?php

/**
 * The file is part of the "webifycms/theme-canvas", WebifyCMS theme package.
 *
 * @see https://webifycms.com/theme/canvas
 *
 * @copyright Copyright (c) 2023 - Present WebifyCMS
 * @license https://webifycms.com/license
 * @author Mohammed Shifreen <mshifreen@gmail.com>
 */
declare(strict_types=1);

use Webify\Base\Infrastructure\Contract\View\ViewInterface;

/**
 * The reference page for the theme's user interface.
 *
 * It shows every element, component and setting the theme supports, so a
 * change to one of them shows up here. The application serves it at `/ui`,
 * and only outside production.
 *
 * @var ViewInterface $view
 */
$sprite = dirname(__DIR__) . '/assets/static/icons/sprite.svg';

// The "own design" part of the page is styled by a small stylesheet of its
// own, scoped to the wrapper that carries `data-ext`. It is registered here
// so that the page's styles all live in one place.
$view->pushStyle(<<<'CSS'
	[data-ext="example"] {
	    --example-bg: #4c1d95;
	    --example-fg: #ede9fe;
	}

	[data-ext="example"] .example-panel {
	    padding: 2rem;
	    border-radius: 1rem;
	    background: var(--example-bg);
	    color: var(--example-fg);
	}

	[data-ext="example"] .example-panel h3 {
	    margin: 0 0 0.5rem;
	    font-size: 1.5rem;
	    letter-spacing: 0.02em;
	}
	CSS, 'ui-reference-own-design');

$alerts = [
	'info'    => 'Info alert — the base alert with an accent edge.',
	'success' => 'Success alert — a positive outcome.',
	'warning' => 'Warning alert — something needs attention.',
	'danger'  => 'Danger alert — something went wrong.',
];

$badges = ['accent', 'success', 'warning', 'danger'];
?>
<div class="canvas-container">
    <header class="canvas-page-header">
        <div class="canvas-stack">
            <p class="canvas-eyebrow">Reference</p>
            <h1 class="canvas-title">Canvas UI vocabulary</h1>
            <p class="canvas-subtitle">Every supported element, component and custom property, on one page.</p>
        </div>
        <div class="canvas-page-actions">
            <a class="canvas-btn canvas-btn--primary" href="<?= $view->path('/'); ?>">Back home</a>
            <a class="canvas-btn canvas-btn--ghost" href="#" x-data="{ clicks: 0 }" @click.prevent="clicks++">
                <span x-text="clicks"></span> Alpine clicks
            </a>
        </div>
    </header>

    <div class="canvas-stack canvas-stack--lg">
        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Buttons</h2>
            </div>
            <div class="canvas-card__body canvas-cluster">
                <button type="button" class="canvas-btn canvas-btn--primary">Primary</button>
                <button type="button" class="canvas-btn">Default</button>
                <button type="button" class="canvas-btn canvas-btn--ghost">Ghost</button>
                <button type="button" class="canvas-btn canvas-btn--primary canvas-btn--sm">Small primary</button>
            </div>
        </section>

        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Badges</h2>
            </div>
            <div class="canvas-card__body canvas-cluster">
                <span class="canvas-badge">Neutral</span>
                <?php foreach ($badges as $badge) { ?>
                <span class="canvas-badge canvas-badge--<?= $badge; ?>"><?= ucfirst($badge); ?></span>
                <?php } ?>
            </div>
        </section>

        <section class="canvas-grid canvas-grid--2">
            <?php foreach ($alerts as $tone => $message) { ?>
            <div class="canvas-alert canvas-alert--<?= $tone; ?>">
                <p><?= $message; ?></p>
            </div>
            <?php } ?>
        </section>

        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Typography and text elements</h2>
            </div>
            <div class="canvas-card__body">
                <h1>Heading level 1</h1>
                <h2>Heading level 2</h2>
                <h3>Heading level 3</h3>
                <p>Body copy with <a href="#">a link</a>, <strong>strong text</strong>, <em>emphasis</em>, and <small>small print</small>.</p>
                <p>Inline <code>code</code> and a block:</p>
                <pre><code>import Alpine from 'alpinejs';</code></pre>
                <blockquote>A quotation, marked as such.</blockquote>
                <ul>
                    <li>Unordered item one</li>
                    <li>Unordered item two</li>
                </ul>
                <ol>
                    <li>Ordered item one</li>
                    <li>Ordered item two</li>
                </ol>
                <hr>
                <p class="canvas-muted">Muted helper text.</p>
            </div>
        </section>

        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Table</h2>
            </div>
            <div class="canvas-card__body">
                <table class="canvas-table">
                    <thead>
                        <tr><th>Page</th><th>Status</th><th>Updated</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Home</td><td><span class="canvas-badge canvas-badge--success">Published</span></td><td>Today</td></tr>
                        <tr><td>About</td><td><span class="canvas-badge canvas-badge--warning">Draft</span></td><td>Yesterday</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Form controls</h2>
            </div>
            <div class="canvas-card__body canvas-grid canvas-grid--2">
                <div class="canvas-field">
                    <label class="canvas-label" for="ui-name">Name</label>
                    <input class="canvas-input" id="ui-name" type="text" value="Canvas">
                    <span class="canvas-help">Shown publicly.</span>
                </div>
                <div class="canvas-field">
                    <label class="canvas-label" for="ui-role">Role</label>
                    <select class="canvas-select" id="ui-role">
                        <option>Author</option>
                        <option>Editor</option>
                    </select>
                </div>
                <div class="canvas-field">
                    <label class="canvas-label" for="ui-notes">Notes</label>
                    <textarea class="canvas-textarea" id="ui-notes" rows="3">A textarea.</textarea>
                </div>
                <div class="canvas-field">
                    <span class="canvas-label">Options</span>
                    <label class="canvas-cluster"><input class="canvas-checkbox" type="checkbox" checked> Published</label>
                    <label class="canvas-cluster"><input class="canvas-checkbox" type="checkbox"> Sticky</label>
                </div>
            </div>
        </section>

        <section class="canvas-card">
            <div class="canvas-card__header">
                <h2 class="canvas-card__title">Icons</h2>
            </div>
            <div class="canvas-card__body canvas-cluster">
                <?= is_file($sprite) ? file_get_contents($sprite) : ''; ?>
                <?php foreach (['grid', 'file-text', 'images', 'people', 'gear'] as $icon) { ?>
                <svg class="canvas-icon" role="img" aria-label="<?= $icon; ?>"><use href="#<?= $icon; ?>"/></svg>
                <?php } ?>
            </div>
        </section>

        <section class="canvas-stack">
            <div>
                <p class="canvas-eyebrow">Path two — own design</p>
                <h2 class="canvas-title">Inside <code>[data-ext]</code></h2>
            </div>
            <div class="canvas-grid canvas-grid--2">
                <div class="canvas-card">
                    <div class="canvas-card__body">
                        <p>This column is Canvas defaults: ruled by the classless base and the components above.</p>
                        <button type="button" class="canvas-btn">A Canvas button</button>
                    </div>
                </div>
                <div data-ext="example">
                    <div class="example-panel">
                        <h3>Own design</h3>
                        <p>This subtree starts from a clean slate: the element base does not reach inside it, and <code>example-panel</code> is the extension's own class.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
