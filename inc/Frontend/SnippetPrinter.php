<?php
/**
 * Prints the snippets.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Snippets\Rules;
use Ehf\Snippets\Snippets;
use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Adds each snippet that is on to the pages its rules allow.
 *
 * @phpstan-import-type Snippet from Snippets
 */
final class SnippetPrinter implements Service {

	/**
	 * The hook of each place.
	 */
	private const HOOKS = array(
		PostCode::HEADER => 'wp_head',
		PostCode::BODY   => 'wp_body_open',
		PostCode::FOOTER => 'wp_footer',
	);

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Runs or removes PHP in the code.
	 *
	 * @var PhpRunner
	 */
	private PhpRunner $runner;

	/**
	 * Set the settings and the PHP runner.
	 *
	 * @param Options   $options Saved settings.
	 * @param PhpRunner $runner  Runs or removes PHP in the code.
	 */
	public function __construct( Options $options, PhpRunner $runner ) {
		$this->options = $options;
		$this->runner  = $runner;
	}

	/**
	 * Add a hook for each snippet that is on.
	 */
	public function register(): void {
		if ( is_admin() ) {
			return;
		}

		foreach ( Snippets::all() as $snippet ) {
			if ( $snippet['active'] && '' !== trim( $snippet['code'] ) ) {
				add_action(
					self::HOOKS[ $snippet['place'] ],
					function () use ( $snippet ): void {
						$this->print_snippet( $snippet );
					},
					$snippet['priority']
				);
			}
		}
	}

	/**
	 * Print a snippet when its rules allow it.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	private function print_snippet( array $snippet ): void {
		if ( is_feed() || is_robots() || is_trackback() ) {
			return;
		}

		// A post can leave out all code that is not its own.
		$post_id = is_singular() ? get_queried_object_id() : 0;
		$show    = Rules::matches( $snippet ) && ( ! $post_id || ! PostCode::overrides( $post_id, $snippet['place'] ) );

		/**
		 * Filters whether a snippet shows on the current page.
		 *
		 * @since 4.0.0
		 * @param bool  $show    Whether to print it, from its rules.
		 * @param array $snippet The snippet.
		 */
		if ( ! apply_filters( 'ehf/show_snippet', $show, $snippet ) ) {
			return;
		}

		$code = ShareLinks::replace( $this->runner->post_code( $snippet['code'], array( $snippet['php_approved'] ) ), $post_id );

		/** This filter is documented in inc/Frontend/CodeInjector.php */
		$code = (string) apply_filters( 'ehf/code', $code, $snippet['place'], $post_id );

		if ( OutputBuffer::is_active() && $this->options->enabled( 'rm_meta_viewport_cb' ) ) {
			$code = OutputBuffer::keep_viewport( $code );
		}

		if ( '' !== trim( $code ) ) {
			echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML and JavaScript of users with "unfiltered_html"; see Admin\SnippetsTab.
		}
	}
}
