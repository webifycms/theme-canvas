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
 * The page shown at the site's home address.
 *
 * It is written with the theme's own components, so it needs no stylesheet of
 * its own. See `docs/ui-contract.md` for the full list of components.
 *
 * @var ViewInterface $view
 */
$features = [
	[
		'title' => 'Extensible',
		'body'  => 'Build with a clean extension and theming architecture that scales with your needs.',
	],
	[
		'title' => 'Modern Stack',
		'body'  => 'PHP 8.4, native ES modules and Alpine.js — no bundler, no node_modules.',
	],
	[
		'title' => 'Developer First',
		'body'  => 'Designed for developers who value clean code, conventions, and great tooling.',
	],
];
?>
<div class="canvas-container">
    <section class="canvas-hero canvas-stack">
        <h1 class="canvas-title">WebifyCMS</h1>
        <p class="canvas-subtitle">A modern, extensible content management system built for developers.</p>
        <div class="canvas-cluster">
            <a href="<?= $view->path('/'); ?>" class="canvas-btn canvas-btn--primary">Get Started</a>
            <a href="https://webifycms.com/docs" class="canvas-btn">Documentation</a>
        </div>
    </section>

    <section class="canvas-grid canvas-grid--3">
        <?php foreach ($features as $feature) { ?>
        <article class="canvas-card">
            <div class="canvas-card__body canvas-stack">
                <h2 class="canvas-card__title"><?= $feature['title']; ?></h2>
                <p class="canvas-muted"><?= $feature['body']; ?></p>
            </div>
        </article>
        <?php } ?>
    </section>
</div>
