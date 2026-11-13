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
 * The page frame for a site's own pages.
 *
 * It carries the theme's stylesheet and script module, so a page only has to
 * supply its own content.
 *
 * The order in which the theme's rules and an extension's rules apply is
 * decided by the stylesheet itself, so this file only has to link it.
 *
 * The import map is written before the script module that needs it: the
 * module asks for `alpinejs` by name, and that name only resolves once the
 * map has been read.
 *
 * @var ViewInterface $view
 * @var string        $content
 * @var string        $title
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'WebifyCMS'; ?></title>
    <?= $view->importMap(); ?>
    <?= $view->assetEntrypoint('css/style.css'); ?>
    <?php /* A page adds its own CSS with `$view->pushStyle()`. */ ?>
    <?php foreach ($view->styles() as $style) { ?>
    <style><?= $style; ?></style>
    <?php } ?>
</head>
<body>
    <?= $content; ?>

    <?= $view->assetEntrypoint('js/app.js'); ?>
    <?php /* A page adds its own JavaScript with `$view->pushScript()`. */ ?>
    <?php foreach ($view->scripts() as $script) { ?>
    <script><?= $script; ?></script>
    <?php } ?>
</body>
</html>
