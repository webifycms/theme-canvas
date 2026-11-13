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

namespace Webify\Canvas\Provider;

use Webify\Base\Infrastructure\Contract\Provider\ServiceInterface;
use Webify\Base\Infrastructure\Contract\Template\{RendererInterface, ResolverInterface};
use Webify\Canvas\Service\PhpTemplateRenderer;

use function DI\{autowire, get};

/**
 * Registers what this theme adds to the application.
 *
 * It adds one thing: the template renderer, wired to the kernel's template
 * resolver so that files are found in the usual order. The theme's own files
 * under `assets/` need no registration — the kernel picks them up on its own.
 */
final class Service implements ServiceInterface
{
	/**
	 * {@inheritDoc}
	 */
	public function getDefinitions(): array
	{
		return [
			RendererInterface::class => autowire(PhpTemplateRenderer::class)
				->constructor(get(ResolverInterface::class)),
		];
	}
}
