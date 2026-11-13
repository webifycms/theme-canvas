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
 * The list of links down the left-hand side of the administration.
 *
 * The page frame includes this file, so it is found beside that file. The
 * links are written out here rather than looked up by name, because the theme
 * cannot know what addresses an extension has added.
 *
 * @var ViewInterface $view
 * @var string        $currentPage
 */
$currentPage ??= 'dashboard';

// The pages the sidebar links to. Only the dashboard exists so far, so the
// other links are placeholders.
$items       = [
	'dashboard' => ['icon' => 'grid', 'label' => 'Dashboard'],
	'articles'  => ['icon' => 'file-text', 'label' => 'Articles'],
	'pages'     => ['icon' => 'file-earmark', 'label' => 'Pages'],
	'media'     => ['icon' => 'images', 'label' => 'Media'],
	'users'     => ['icon' => 'people', 'label' => 'Users'],
	'settings'  => ['icon' => 'gear', 'label' => 'Settings'],
];
?>
<aside class="canvas-admin__sidebar">
    <a href="<?= $view->path('/admin'); ?>" class="canvas-admin__brand">
        <span class="canvas-admin__brand-mark">
            <svg class="canvas-icon" aria-hidden="true"><use href="#grid"/></svg>
        </span>
        <span class="canvas-admin__brand-text">
            <span class="canvas-admin__brand-name">WebifyCMS</span>
            <span class="canvas-admin__brand-meta">Admin</span>
        </span>
    </a>

    <nav class="canvas-admin__nav" aria-label="Administration">
        <?php foreach ($items as $page => $item) { ?>
        <?php $active = $currentPage === $page; ?>
        <a href="<?= 'dashboard' === $page ? $view->path('/admin') : '#'; ?>"
           class="canvas-nav-link<?= $active ? ' is-active' : ''; ?>"
           <?= $active ? 'aria-current="page"' : ''; ?>>
            <svg class="canvas-icon" aria-hidden="true"><use href="#<?= $item['icon']; ?>"/></svg>
            <span><?= $item['label']; ?></span>
        </a>
        <?php } ?>
    </nav>

    <a href="#" class="canvas-admin__user">
        <span class="canvas-admin__avatar">AD</span>
        <span>
            <span class="canvas-admin__user-name">Admin User</span>
            <span class="canvas-muted">Administrator</span>
        </span>
    </a>
</aside>
