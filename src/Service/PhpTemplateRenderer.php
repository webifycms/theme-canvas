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

namespace Webify\Canvas\Service;

use Webify\Base\Infrastructure\Contract\Template\{Layout, RendererInterface, ResolverInterface};
use Webify\Base\Infrastructure\Exception\{PartialWithoutTemplateException, TemplateNotFoundException};
use Webify\Base\Infrastructure\ValueObject\TemplateSource;

use function array_key_last;
use function array_pop;
use function dirname;
use function explode;
use function extract;
use function file_exists;
use function implode;
use function ob_get_clean;
use function ob_start;
use function str_starts_with;

/**
 * Renders a template file and returns the HTML it produced.
 *
 * Which file is used is decided elsewhere. The kernel's resolver looks through
 * the application, the themes and the extensions in that order and hands back
 * the first file it finds; this class only does the rendering itself.
 *
 * The frame the result is wrapped in is chosen for each render rather than
 * fixed: a view can be wrapped in the active theme's own layout, in a layout
 * the caller names, or left on its own.
 *
 * Assets are found on their own list of packages, so nothing here has to say
 * which package a template belongs to.
 */
final class PhpTemplateRenderer implements RendererInterface
{
	/**
	 * The file suffix this renderer asks the resolver for.
	 *
	 * The resolver does not know the file format, so the renderer tells it:
	 * this theme's templates are plain PHP files.
	 */
	private const string EXT = '.php';

	/**
	 * The folders of the templates being included right now, innermost last.
	 *
	 * A fragment is looked up beside the file that asked for it, and the file
	 * being included is the innermost one on this list.
	 *
	 * @var list<string>
	 */
	private array $currentDirectories = [];

	public function __construct(
		private readonly ResolverInterface $resolver
	) {}

	/**
	 * Renders a view and returns the finished document.
	 *
	 * 1. Asks the resolver which file the view path names.
	 * 2. Includes that file and captures everything it writes.
	 * 3. Wraps the captured text in a layout, unless the caller asked for the
	 *    view on its own.
	 *
	 * {@inheritDoc}
	 *
	 * @throws TemplateNotFoundException
	 */
	public function render(
		string $templatePath,
		array $data = [],
		Layout|string $layout = Layout::Theme,
	): string {
		$view   = $this->resolver->resolveView($templatePath, self::EXT);
		$output = $this->includeTemplate($view->file, $data);

		return match (true) {
			Layout::None === $layout          => $output,
			Layout::Theme === $layout         => $this->wrapThemeLayout($output, $data),
			default                           => $this->wrapNamedLayout($view->source, $output, $data, $layout),
		};
	}

	/**
	 * Renders a fragment of markup that lives beside the file asking for it.
	 *
	 * 1. Takes the folder of the template being included right now.
	 * 2. Builds the fragment's path inside that folder.
	 * 3. Includes the fragment and captures what it writes.
	 *
	 * A fragment is private to the file that asks for it, so there is no other
	 * place to look for it and no other file allowed to take its place.
	 *
	 * {@inheritDoc}
	 *
	 * @throws PartialWithoutTemplateException
	 * @throws TemplateNotFoundException
	 */
	public function partial(string $templatePath, array $data = []): string
	{
		// The folder of the file that asked for this fragment is the innermost
		// one on the stack. With no template being rendered there is nothing to
		// resolve against, so the call is refused.
		$directory = $this->currentDirectories[array_key_last($this->currentDirectories)] ?? null;

		if (null === $directory) {
			throw PartialWithoutTemplateException::forPartial($templatePath);
		}

		$segments = $this->fragmentSegments($templatePath);

		// The path is joined exactly as it was written, without cleaning it up,
		// so the error message names the path the developer wrote.
		$file = $directory . '/' . implode('/', $segments) . self::EXT;

		if (!file_exists($file)) {
			throw TemplateNotFoundException::forFragment($file, $directory);
		}

		// The fragment is included from inside the folder of the file that asked
		// for it, so it can never belong to a different package.
		return $this->includeTemplate($file, $data);
	}

	/**
	 * Wraps the rendered view in the active theme's own layout.
	 *
	 * The layout is looked up inside the theme only, so no other package can
	 * swap the theme's own page frame for a file of its own. A theme that
	 * declares no layout leaves the view unwrapped.
	 *
	 * @param array<string, mixed> $data
	 *
	 * @throws TemplateNotFoundException
	 */
	private function wrapThemeLayout(string $output, array $data): string
	{
		$file = $this->resolver->resolveThemeLayout(self::EXT);

		if (null === $file) {
			return $output;
		}

		$data['content'] = $output;

		return $this->includeTemplate($file, $data);
	}

	/**
	 * Wraps the rendered view in the layout the caller named.
	 *
	 * The layout is looked up beside the view's own package first, then in the
	 * themes. That is what lets a package bring its own page frame without
	 * taking over the theme's.
	 *
	 * @param array<string, mixed> $data
	 *
	 * @throws TemplateNotFoundException
	 */
	private function wrapNamedLayout(
		TemplateSource $owner,
		string $output,
		array $data,
		string $name
	): string {
		$data['content'] = $output;

		return $this->includeTemplate($this->resolver->resolveLayout($name, $owner, self::EXT), $data);
	}

	/**
	 * Splits a fragment path into the pieces allowed after the folder of the
	 * file that asked for it.
	 *
	 * A leading `/` and any `..` piece are refused, because they would let a
	 * fragment reach outside the folder it belongs to while still appearing to
	 * belong to the file that asked for it.
	 *
	 * @return list<string>
	 *
	 * @throws TemplateNotFoundException
	 */
	private function fragmentSegments(string $templatePath): array
	{
		if (str_starts_with($templatePath, '/')) {
			throw TemplateNotFoundException::forFragmentPathNotRelative($templatePath);
		}

		$segments = [];

		foreach (explode('/', $templatePath) as $segment) {
			// An empty piece is a doubled or trailing slash; `.` says nothing.
			if ('' === $segment || '.' === $segment) {
				continue;
			}

			if ('..' === $segment) {
				throw TemplateNotFoundException::forFragmentPathNotRelative($templatePath);
			}

			$segments[] = $segment;
		}

		// Nothing left means the path named no file at all, so there is no
		// relative path here to resolve either.
		if ([] === $segments) {
			throw TemplateNotFoundException::forFragmentPathNotRelative($templatePath);
		}

		return $segments;
	}

	/**
	 * Includes a template file and returns everything it wrote.
	 *
	 * Two things have to be undone however the include ends, which is why they
	 * share one `finally`:
	 *
	 * 1. The folder that lets a fragment resolve beside the file asking for it.
	 * 2. The output buffer the template wrote into.
	 *
	 * Leaving either behind would break the render that comes next, and an
	 * undrained buffer would swallow the error page as well — the failure would
	 * show up as a blank response instead of as the error that caused it.
	 *
	 * @param array<string, mixed> $data
	 */
	private function includeTemplate(string $template, array $data): string
	{
		ob_start();

		// The folder is remembered as it was pushed, so a template that failed
		// before it was pushed cannot remove the one enclosing it.
		$pushedDirectory = false;

		try {
			// The template body is a plain `include`, so it shares this
			// method's variables. The data is added without overwriting them: a
			// data key named `template` would otherwise decide which file is
			// rendered.
			extract($data, \EXTR_SKIP);

			// The folder is recorded here, where the file being included is
			// known. Pages and layouts both record their own, which is why a
			// layout can ask for a fragment beside it without a special case.
			$this->currentDirectories[] = dirname($template);
			$pushedDirectory            = true;

			include $template;
		} finally {
			if ($pushedDirectory) {
				array_pop($this->currentDirectories);
			}

			/** @var string $output */
			$output = ob_get_clean();
		}

		return $output;
	}
}
