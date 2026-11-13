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

namespace Webify\Canvas\Test\Unit\Provider;

use PHPUnit\Framework\Attributes\{CoversClass, CoversMethod, Test};
use PHPUnit\Framework\TestCase;
use Webify\Base\Infrastructure\Contract\Provider\ServiceInterface;
use Webify\Base\Infrastructure\Contract\Template\RendererInterface;
use Webify\Canvas\Provider\Service;

/**
 * Proves what the theme registers with the application.
 *
 * @internal
 */
#[CoversClass(Service::class)]
#[CoversMethod(Service::class, 'getDefinitions')]
final class ServiceTest extends TestCase
{
	#[Test]
	public function testImplementsServiceInterface(): void
	{
		self::assertInstanceOf(ServiceInterface::class, new Service());
	}

	#[Test]
	public function testGetDefinitionsReturnsArray(): void
	{
		$provider = new Service();

		self::assertIsArray($provider->getDefinitions());
	}

	/**
	 * The theme adds the template renderer and nothing else. Registering the
	 * asset handling as well would give the application two answers to the
	 * same question.
	 */
	#[Test]
	public function testGetDefinitionsRegistersOnlyTheTemplateRenderer(): void
	{
		$definitions = new Service()->getDefinitions();

		self::assertArrayHasKey(RendererInterface::class, $definitions);
		self::assertCount(1, $definitions);
	}
}
