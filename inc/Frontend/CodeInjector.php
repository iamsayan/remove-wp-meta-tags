<?php
/**
 * Prints the header, body and footer code.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Adds the site-wide code and the code of the current post to the page.
 */
final class CodeInjector implements Service {

	/**
	 * The setting with the site-wide code of each place.
	 */
	private const SITE_KEYS = array(
		PostCode::HEADER => 'rm_custom_header_ta',
		PostCode::BODY   => 'rm_custom_body_open_code',
		PostCode::FOOTER => 'rm_custom_footer_ta',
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
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'wp_head', array( $this, 'header' ), $this->options->priority( 'rm_header_code_priority' ) );
		add_action( 'wp_body_open', array( $this, 'body' ) );
		add_action( 'wp_footer', array( $this, 'footer' ), $this->options->priority( 'rm_footer_code_priority' ) );
	}

	/**
	 * Print the header code.
	 */
	public function header(): void {
		$this->print_code( PostCode::HEADER );
	}

	/**
	 * Print the code after the opening body tag.
	 */
	public function body(): void {
		$this->print_code( PostCode::BODY );
	}

	/**
	 * Print the footer code.
	 */
	public function footer(): void {
		$this->print_code( PostCode::FOOTER );
	}

	/**
	 * Print the code of a place.
	 *
	 * @param string $place One of PostCode::places().
	 */
	private function print_code( string $place ): void {
		if ( is_admin() || is_feed() || is_robots() || is_trackback() ) {
			return;
		}

		// The post of the page, also after other posts were listed on it.
		$post_id = is_singular() ? get_queried_object_id() : 0;
		$parts   = array();

		if ( ! $post_id || ! PostCode::overrides( $post_id, $place ) ) {
			$parts[] = $this->runner->site_code( $this->options->get( self::SITE_KEYS[ $place ] ) );
		}

		if ( $post_id ) {
			$parts[] = $this->runner->post_code( PostCode::code( $post_id, $place ), PostCode::hashes( $post_id ) );
		}

		$code = implode( "\n", array_filter( $parts, static fn( string $part ): bool => '' !== trim( $part ) ) );
		$code = ShareLinks::replace( $code, $post_id );

		/**
		 * Filters the code printed in the header, after the body tag or in the
		 * footer, and the code of each snippet.
		 *
		 * @since 4.0.0
		 * @param string $code    Code of the site and the post.
		 * @param string $place   'header', 'body_open' or 'footer'; for snippets also 'before_content', 'after_content', 'paragraph' or 'shortcode'.
		 * @param int    $post_id Current post, or 0.
		 */
		$code = (string) apply_filters( 'ehf/code', $code, $place, $post_id );

		if ( OutputBuffer::is_active() && $this->options->enabled( 'rm_meta_viewport_cb' ) ) {
			$code = OutputBuffer::keep_viewport( $code );
		}

		if ( '' !== $code ) {
			echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML and JavaScript of users with "unfiltered_html"; see Sanitizer and MetaBox.
		}
	}
}
