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

namespace Webify\Canvas\Test\Unit\Service;

use Closure;
use PHPUnit\Framework\Attributes\{CoversClass, CoversMethod, Test, UsesClass};
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RuntimeException;
use Webify\Base\Domain\ValueObject\TemplatePath;
use Webify\Base\Infrastructure\Contract\Extension\{ExtensionInterface, ExtensionRegistryInterface};
use Webify\Base\Infrastructure\Contract\Template\{
	Layout,
	RendererInterface,
	ResolverInterface as TemplateResolverInterface,
};
use Webify\Base\Infrastructure\Contract\Theme\{ResolverInterface as ThemeResolverInterface, ThemeInterface};
use Webify\Base\Infrastructure\Contract\View\ViewInterface;
use Webify\Base\Infrastructure\Exception\{PartialWithoutTemplateException, TemplateNotFoundException};
use Webify\Base\Infrastructure\Service\Config;
use Webify\Base\Infrastructure\Service\Template\Resolver;
use Webify\Canvas\Service\PhpTemplateRenderer;

/**
 * Proves how the renderer includes files, captures what they write and wraps
 * them in a layout.
 *
 * @internal
 */
#[CoversClass(PhpTemplateRenderer::class)]
#[CoversMethod(PhpTemplateRenderer::class, '__construct')]
#[CoversMethod(PhpTemplateRenderer::class, 'render')]
#[CoversMethod(PhpTemplateRenderer::class, 'partial')]
#[CoversMethod(PhpTemplateRenderer::class, 'includeTemplate')]
#[UsesClass(Config::class)]
#[UsesClass(TemplateResolverInterface::class)]
final class PhpTemplateRendererTest extends TestCase
{
	private string $tempDir;

	/**
	 * {@inheritDoc}
	 */
	protected function setUp(): void
	{
		$this->tempDir = sys_get_temp_dir() . '/canvas_renderer_test_' . uniqid('', true);

		if (!mkdir($this->tempDir, 0o755, true)) {
			self::fail('Failed to create temporary directory.');
		}
	}

	/**
	 * {@inheritDoc}
	 */
	protected function tearDown(): void
	{
		$this->removeDirectory($this->tempDir);
	}

	/**
	 * Test that PhpRenderer implements RendererInterface.
	 */
	#[Test]
	public function testImplementsRendererInterface(): void
	{
		self::assertInstanceOf(RendererInterface::class, $this->createRenderer());
	}

	/**
	 * The renderer must not decide which file wins — that belongs to the
	 * kernel, and a renderer that also picked files would give two places an
	 * answer.
	 */
	#[Test]
	public function testItDependsOnTheKernelResolverAlone(): void
	{
		$constructor = new ReflectionClass(PhpTemplateRenderer::class)->getConstructor();

		self::assertNotNull($constructor);

		$parameters = $constructor->getParameters();

		self::assertCount(1, $parameters);
		self::assertSame(
			TemplateResolverInterface::class,
			(string) $parameters[0]->getType()
		);
	}

	#[Test]
	public function testRenderReturnsTemplateOutput(): void
	{
		$extDir = $this->makeDir('ext');

		$this->write($extDir . '/test_template.php', '<?php echo "Hello from template";');

		$renderer = $this->createRenderer(extensions: [$this->createExtension($extDir)]);

		self::assertSame('Hello from template', $renderer->render('test_template'));
	}

	#[Test]
	public function testRenderPassesDataToTemplate(): void
	{
		$extDir = $this->makeDir('ext');

		$this->write($extDir . '/data_template.php', '<?php echo $name . " " . $age;');

		$renderer = $this->createRenderer(extensions: [$this->createExtension($extDir)]);
		$result   = $renderer->render('data_template', [
			'name' => 'Alice',
			'age'  => 30,
		]);

		self::assertSame('Alice 30', $result);
	}

	/**
	 * The default render wraps the page in the theme's own layout, and the
	 * page's text reaches that layout as `$content`.
	 */
	#[Test]
	public function testLayoutThemeWrapsInTheThemeLayout(): void
	{
		$theme = $this->makeDir('theme');

		$this->write($theme . '/page.php', '<?php echo "Body";');
		$this->write($theme . '/layouts/main.php', '<main><?= $content; ?></main>');

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($theme, 'main')]
		);

		self::assertSame('<main>Body</main>', $renderer->render('page'));
	}

	/**
	 * A theme that declares no layout has no frame of its own, so the page is
	 * returned on its own.
	 */
	#[Test]
	public function testAThemeWithNoLayoutRendersBare(): void
	{
		$theme = $this->makeDir('theme');

		$this->write($theme . '/page.php', '<?php echo "Body";');

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($theme, null)]
		);

		self::assertSame('Body', $renderer->render('page'));
	}

	/**
	 * The caller can ask for the page on its own, with no frame around it.
	 */
	#[Test]
	public function testLayoutNoneRendersBare(): void
	{
		$theme = $this->makeDir('theme');

		$this->write($theme . '/page.php', '<?php echo "Body";');
		$this->write($theme . '/layouts/main.php', '<main><?= $content; ?></main>');

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($theme, 'main')]
		);

		self::assertSame('Body', $renderer->render('page', [], Layout::None));
	}

	/**
	 * The frame belongs to the package that supplied the page. Once the
	 * application replaces the page, the application's own frame wins instead —
	 * otherwise an override would land in the wrong frame.
	 */
	#[Test]
	public function testOverridingTheViewCarriesTheLayoutContextToTheOverrider(): void
	{
		$app = $this->makeDir('app');
		$ext = $this->makeDir('ext');

		$this->write($ext . '/page.php', '<?php echo "Body";');
		$this->write($ext . '/layouts/chrome.php', '[EXT]<?= $content; ?>');
		$this->write($app . '/layouts/chrome.php', '[APP]<?= $content; ?>');

		$extension = $this->createExtension($ext);
		// The extension owns the page, so its own frame is found beside it.
		$withoutOverride = $this->createRenderer(
			appPath: $this->makeDir('empty-app'),
			extensions: [$extension]
		);

		self::assertSame('[EXT]Body', $withoutOverride->render('page', [], 'chrome'));
		// The application replaces the page, which moves the frame to the
		// application.
		$this->write($app . '/page.php', '<?php echo "Body";');

		$withOverride = $this->createRenderer(appPath: $app, extensions: [$extension]);

		self::assertSame('[APP]Body', $withOverride->render('page', [], 'chrome'));
	}

	/**
	 * The data a page is given must not be able to change which file is
	 * rendered.
	 */
	#[Test]
	public function testRenderDataCannotRedefineTheTemplatePath(): void
	{
		$decoy = $this->tempDir . '/decoy.php';

		$this->write($decoy, '<?php echo "DECOY";');
		$this->write($this->tempDir . '/wanted.php', '<?php echo "WANTED";');

		$renderer = $this->createRenderer(appPath: $this->tempDir);

		self::assertSame(
			'WANTED',
			$renderer->render('wanted', [
				'template'  => $decoy,
				'data'      => 'ignored',
				'extension' => 'ignored',
				'source'    => 'ignored',
				'output'    => 'ignored',
			])
		);
	}

	#[Test]
	public function testPartialResolvesRelativeToTheIncludingTemplate(): void
	{
		$themeDir = $this->makeDir('theme');

		mkdir($themeDir . '/layouts', 0o755, true);
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$themeDir . '/layouts/main.php',
			'<main><?= $view->partial("_nav", ["currentPage" => $currentPage]) ?></main>'
		);
		$this->write($themeDir . '/layouts/_nav.php', '<nav><?= $currentPage ?></nav>');

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);

		self::assertSame(
			'<main><nav>articles</nav></main>',
			$renderer->render('page', ['view' => $view, 'currentPage' => 'articles'])
		);
	}

	/**
	 * A fragment has no root of its own: it has to be found beside the file
	 * asking for it, or not at all.
	 */
	#[Test]
	public function testPartialDoesNotFallBackToTheTemplateRoot(): void
	{
		$themeDir = $this->makeDir('theme');

		mkdir($themeDir . '/layouts', 0o755, true);
		mkdir($themeDir . '/partials', 0o755, true);

		$this->write($themeDir . '/partials/nav.php', '<?php echo "ROOT";');
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$themeDir . '/layouts/main.php',
			'<?php echo $view->partial("partials/nav");'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);

		$this->expectException(TemplateNotFoundException::class);
		$renderer->render('page', ['view' => $view]);
	}

	/**
	 * A fragment asked for outside any template has nothing to be relative to,
	 * so the call is refused.
	 */
	#[Test]
	public function testPartialOutsideATemplateIsRefused(): void
	{
		$renderer = $this->createRenderer();

		$this->expectException(PartialWithoutTemplateException::class);
		$renderer->partial('_nav');
	}

	/**
	 * A fragment may not climb out of the folder of the file asking for it.
	 */
	#[Test]
	public function testPartialRefusesAParentSegment(): void
	{
		$themeDir = $this->makeDir('theme');

		mkdir($themeDir . '/layouts', 0o755, true);
		$this->write($themeDir . '/_nav.php', '<?php echo "PARENT";');
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$themeDir . '/layouts/main.php',
			'<?php echo $view->partial("../_nav");'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);

		try {
			$renderer->render('page', ['view' => $view]);
			self::fail('Expected the parent segment to be refused.');
		} catch (TemplateNotFoundException $exception) {
			self::assertStringContainsString('../_nav', $exception->getMessage());
		}
	}

	/**
	 * A fragment may not be asked for by an absolute path.
	 */
	#[Test]
	public function testPartialRefusesARootedPath(): void
	{
		$themeDir = $this->makeDir('theme');

		mkdir($themeDir . '/layouts', 0o755, true);
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$themeDir . '/layouts/main.php',
			'<?php echo $view->partial("/_nav");'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);

		try {
			$renderer->render('page', ['view' => $view]);
			self::fail('Expected the rooted path to be refused.');
		} catch (TemplateNotFoundException $exception) {
			self::assertStringContainsString('/_nav', $exception->getMessage());
		}
	}

	/**
	 * When a fragment is missing, the message has to say where it was looked
	 * for, or the developer has no way of finding the file.
	 */
	#[Test]
	public function testAMissingFragmentNamesTheConsultedDirectory(): void
	{
		$themeDir  = $this->makeDir('theme');
		$layoutDir = $themeDir . '/layouts';

		mkdir($layoutDir, 0o755, true);
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$layoutDir . '/main.php',
			'<?php echo $view->partial("_nav");'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);

		try {
			$renderer->render('page', ['view' => $view]);
			self::fail('Expected the missing fragment to be reported.');
		} catch (TemplateNotFoundException $exception) {
			self::assertStringContainsString($layoutDir . '/_nav.php', $exception->getMessage());
			self::assertStringContainsString($layoutDir, $exception->getMessage());
		}
	}

	/**
	 * A fragment that fails halfway must leave neither its output buffer nor
	 * its folder behind, or the next render would write into the wrong place
	 * and the error page would disappear.
	 */
	#[Test]
	public function testAFailingFragmentLeavesNothingBehind(): void
	{
		$themeDir  = $this->makeDir('theme');
		$layoutDir = $themeDir . '/layouts';

		mkdir($layoutDir, 0o755, true);
		$this->write($themeDir . '/page.php', '<?php echo "Body";');
		$this->write(
			$layoutDir . '/main.php',
			'<?php echo $view->partial("_nav");'
		);
		$this->write(
			$layoutDir . '/_nav.php',
			'<?php echo "half a fragment"; throw new RuntimeException("boom");'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, 'main')]
		);
		$view     = $this->createViewStub($renderer);
		$before   = ob_get_level();

		try {
			$renderer->render('page', ['view' => $view]);
			self::fail('Expected the fragment to propagate its failure.');
		} catch (RuntimeException $exception) {
			self::assertSame('boom', $exception->getMessage());
		}

		self::assertSame($before, ob_get_level());

		$this->expectException(PartialWithoutTemplateException::class);

		$renderer->partial('_nav');
	}

	/**
	 * The leading underscore is a naming habit, not a barrier: a fragment can
	 * still be rendered as a page of its own.
	 */
	#[Test]
	public function testAFragmentIsStillReachableAsAPage(): void
	{
		$themeDir = $this->makeDir('theme');

		mkdir($themeDir . '/admin/layouts', 0o755, true);
		$this->write(
			$themeDir . '/admin/layouts/_sidebar.php',
			'<aside><?= $currentPage ?></aside>'
		);

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, null)]
		);

		self::assertSame(
			'<aside>dashboard</aside>',
			$renderer->render('admin/layouts/_sidebar', ['currentPage' => 'dashboard'])
		);
	}

	/**
	 * A page that fails halfway must not leave its output buffer open, or the
	 * error page would be swallowed and the failure would show up as a blank
	 * response.
	 */
	#[Test]
	public function testAFailingTemplateLeavesNoOutputBufferOpen(): void
	{
		$themeDir = $this->makeDir('theme');

		$this->write(
			$themeDir . '/broken.php',
			'<?php echo "partial output"; throw new RuntimeException("boom");'
		);
		$this->write($themeDir . '/fine.php', '<?php echo "FINE";');

		$renderer = $this->createRenderer(
			appPath: $this->makeDir('app'),
			themes: [$this->createTheme($themeDir, null)]
		);

		$before = ob_get_level();

		try {
			$renderer->render('broken');
			self::fail('Expected the template to propagate its failure.');
		} catch (RuntimeException $exception) {
			self::assertSame('boom', $exception->getMessage());
		}

		self::assertSame($before, ob_get_level());

		self::assertSame('FINE', $renderer->render('fine'));
		self::assertSame($before, ob_get_level());
	}

	/**
	 * Makes a folder under the temporary folder.
	 */
	private function makeDir(string $name): string
	{
		$path = $this->tempDir . '/' . $name;

		if (!is_dir($path) && !mkdir($path, 0o755, true)) {
			self::fail('Failed to create directory ' . $path);
		}

		return $path;
	}

	/**
	 * Writes a file, creating its folder when that is missing.
	 */
	private function write(string $path, string $contents): void
	{
		$directory = dirname($path);

		if (!is_dir($directory) && !mkdir($directory, 0o755, true)) {
			self::fail('Failed to create directory ' . $directory);
		}

		file_put_contents($path, $contents);
	}

	/**
	 * Builds a renderer over the given sources.
	 *
	 * The file lookup itself is the kernel's: a real resolver is built over the
	 * same stubs it would get in production, and the renderer only consumes it.
	 *
	 * @param null|string              $appPath    the application templates path
	 * @param list<ThemeInterface>     $themes     the effective themes, active first
	 * @param list<ExtensionInterface> $extensions the configured extensions, in order
	 */
	private function createRenderer(
		?string $appPath = null,
		array $themes = [],
		array $extensions = [],
	): PhpTemplateRenderer {
		return $this->createRendererFor(
			$appPath ?? ($this->tempDir . '/app-templates'),
			$themes,
			$extensions
		);
	}

	/**
	 * Builds a renderer over a resolver made from the given sources.
	 *
	 * Assets are not involved: they are found by the asset system on its own
	 * list of packages, so neither the resolver nor the renderer carries an
	 * owner to hand over.
	 *
	 * @param list<ThemeInterface>     $themes     the effective themes, active first
	 * @param list<ExtensionInterface> $extensions the configured extensions, in order
	 */
	private function createRendererFor(
		string $appTemplatesPath,
		array $themes,
		array $extensions,
	): PhpTemplateRenderer {
		$themeResolver = self::createStub(ThemeResolverInterface::class);

		$themeResolver->method('themes')->willReturn($themes);
		$themeResolver->method('active')->willReturn(
			$themes[0] ?? self::createStub(ThemeInterface::class)
		);

		$registry = self::createStub(ExtensionRegistryInterface::class);

		$registry->method('all')->willReturn($extensions);

		return new PhpTemplateRenderer(
			new Resolver(
				new Config(['templates' => ['path' => $appTemplatesPath]]),
				$themeResolver,
				$registry
			)
		);
	}

	/**
	 * Creates a theme stub whose templates resolve from the given folder.
	 */
	private function createTheme(
		string $templatesPath,
		?string $layout,
		string $id = 'canvas'
	): ThemeInterface {
		$theme = self::createStub(ThemeInterface::class);
		$theme->method('getId')->willReturn($id);
		$theme->method('getTemplatePath')->willReturn(TemplatePath::fromString($templatesPath));
		$theme->method('getLayout')->willReturn($layout);

		return $theme;
	}

	/**
	 * Creates an extension stub whose templates resolve from the given folder.
	 */
	private function createExtension(string $templatesPath): ExtensionInterface
	{
		$extension = self::createStub(ExtensionInterface::class);
		$extension->method('getId')->willReturn('test-extension');
		$extension->method('getTemplatePath')->willReturn(TemplatePath::fromString($templatesPath));

		return $extension;
	}

	/**
	 * Creates a view stub that hands fragment requests to the real renderer.
	 */
	private function createViewStub(PhpTemplateRenderer $renderer): ViewInterface
	{
		$view = self::createStub(ViewInterface::class);

		$view->method('partial')->willReturnCallback($this->partialCallback($renderer, $view));

		return $view;
	}

	/**
	 * The stub's `partial()`: hands the fragment a `$view` and then delegates to
	 * the real renderer.
	 *
	 * @return Closure(string, array<string, mixed>): string
	 */
	private function partialCallback(PhpTemplateRenderer $renderer, ViewInterface $view): Closure
	{
		return function (string $template, array $data = []) use ($renderer, $view): string {
			/** @var array<string, mixed> $data */
			$data['view'] = $view;

			return $renderer->partial($template, $data);
		};
	}

	/**
	 * Removes a folder and everything in it.
	 */
	private function removeDirectory(string $path): void
	{
		if (!is_dir($path)) {
			return;
		}

		$scandir = scandir($path);
		$items   = array_diff(false === $scandir ? [] : $scandir, ['.', '..']);

		foreach ($items as $item) {
			$itemPath = $path . '/' . $item;

			if (is_dir($itemPath)) {
				$this->removeDirectory($itemPath);
			} else {
				unlink($itemPath);
			}
		}

		rmdir($path);
	}
}
