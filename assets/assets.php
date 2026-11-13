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

/*
 * The names this theme's JavaScript may import, and where they point.
 *
 * The kernel reads this file from the theme's own folder — it is a PHP file,
 * so it is never published to the web — and merges it with every other
 * package's list, giving the application the last word.
 *
 * `alpinejs` points at the copy of Alpine that ships beside this file, so
 * `app.js` can write `import Alpine from 'alpinejs'` with no bundler and no
 * `node_modules`.
 *
 * The targets are relative to the theme's published folder, so
 * `vendor/alpine.esm.js` is served from `public/assets/<canvas>/vendor/`.
 */

return [
	'imports' => [
		'alpinejs' => 'vendor/alpine.esm.js',
	],
];
