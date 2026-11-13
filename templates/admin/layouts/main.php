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
 * The page frame for the administration.
 *
 * An extension's page — the dashboard, for one — asks for this frame by name
 * and is placed in the middle of it.
 *
 * The two stylesheets are linked in order: the first one declares the theme's
 * layer, the second one adds to it. The script module is the same one the
 * public site uses.
 *
 * The icon drawings are copied into the page, so an icon is written as
 * `<use href="#grid"/>` and needs no request of its own.
 *
 * @var ViewInterface $view
 * @var string        $content
 * @var string        $title
 */
$title ??= 'WebifyCMS Admin';

// The icon drawings live in a file the theme ships. Copying them into the
// page is what lets an icon be named with no request of its own.
$sprite = dirname(__DIR__, 3) . '/assets/static/icons/sprite.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <?= $view->importMap(); ?>
    <?= $view->assetEntrypoint('css/style.css'); ?>
    <?= $view->assetEntrypoint('css/admin.css'); ?>
    <?php foreach ($view->styles() as $style) { ?>
    <style><?= $style; ?></style>
    <?php } ?>
</head>
<body x-data="adminApp()">
<?= is_file($sprite) ? file_get_contents($sprite) : ''; ?>
<div class="canvas-admin">
    <?= $view->partial('_sidebar', ['currentPage' => $currentPage ?? 'dashboard']); ?>
    <div class="canvas-admin__main">
        <header class="canvas-admin__topbar">
            <div class="canvas-cluster">
                <button type="button" class="canvas-admin__icon-btn" aria-label="Toggle navigation">
                    <svg class="canvas-icon" aria-hidden="true"><use href="#list"/></svg>
                </button>
                <h1 class="canvas-admin__topbar-title"><?= $title; ?></h1>
            </div>
            <div class="canvas-admin__topbar-actions">
                <button type="button" class="canvas-admin__icon-btn" @click="toggleDark()" :aria-pressed="darkMode" aria-label="Toggle colour scheme">
                    <svg class="canvas-icon" aria-hidden="true"><use :href="darkMode ? '#sun' : '#moon'"/></svg>
                </button>
                <a href="<?= $view->path('/'); ?>" class="canvas-admin__icon-btn" aria-label="View site" target="_blank" rel="noopener noreferrer">
                    <svg class="canvas-icon" aria-hidden="true"><use href="#box-arrow-up-right"/></svg>
                </a>
                <a href="#" class="canvas-admin__icon-btn" aria-label="Notifications">
                    <svg class="canvas-icon" aria-hidden="true"><use href="#bell"/></svg>
                </a>
            </div>
        </header>
        <main class="canvas-admin__content">
            <?= $content; ?>
        </main>
        <footer class="canvas-admin__footer">
            &copy; <?= date('Y'); ?> WebifyCMS. All rights reserved.
        </footer>
    </div>
</div>
<?= $view->assetEntrypoint('js/app.js'); ?>
<?php foreach ($view->scripts() as $script) { ?>
<script><?= $script; ?></script>
<?php } ?>
</body>
</html>
