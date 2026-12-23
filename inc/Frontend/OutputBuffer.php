<?php
/**
 * Changes the finished page: viewport tag, HTML comments and minification.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Minify\HtmlMinifier;

defined( 'ABSPATH' ) || exit;

/**
 * Collects the page once and applies the settings that need all of its HTML.
 */
final class OutputBuffer implements Service {

	/**
	 * Marks a tag of the user's own code while the page is collected.
	 */
	private const OWN_TAG = ' data-ehf-own';

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Set the settings to read.
	 *
	 * @param Options $options Saved settings.
	 */
	public function __construct( Options $options ) {
		$this->options = $options;
	}

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'template_redirect', array( $this, 'start' ), 9 );
	}

	/**
	 * Start collecting the page when a setting needs it.
	 */
	public function start(): void {
		if ( is_feed() || is_robots() || is_trackback() || is_customize_preview() ) {
			return;
		}

		$needed = $this->options->enabled( 'rm_meta_viewport_cb' )
			|| $this->options->enabled( 'rm_remove_html_comments_cb' )
			|| $this->should_minify();

		if ( $needed ) {
			ob_start( array( $this, 'process' ) );
		}
	}

	/**
	 * Change the collected page. Anything that is not an HTML page stays as it is.
	 *
	 * @param string $html Page.
	 */
	public function process( string $html ): string {
		if ( ! preg_match( '~^\s*(?:<!--.*?-->\s*)*<(?:!doctype\s+html|html)\b~is', substr( $html, 0, 2000 ) ) ) {
			return $html;
		}

		$output = $html;

		if ( $this->options->enabled( 'rm_meta_viewport_cb' ) ) {
			$output = (string) preg_replace( '~<meta\b(?!' . self::OWN_TAG . ')[^>]*\bname=(["\']?)viewport\1[^>]*>\s*~i', '', $output );
			$output = str_replace( '<meta' . self::OWN_TAG, '<meta', $output );
		}

		$minify   = $this->should_minify();
		$minifier = new HtmlMinifier(
			array(
				'whitespace'      => $minify,
				'inline'          => $minify && $this->options->enabled( 'rm_enable_js_minify' ),
				'comments'        => $this->options->enabled( 'rm_remove_html_comments_cb' ) || ( $minify && $this->options->enabled( 'rm_remove_html_js_css_comment' ) ),
				'void_slash'      => $minify && $this->options->enabled( 'rm_remove_xhtml_void' ),
				'relative_urls'   => $minify && $this->options->enabled( 'rm_remove_relative_domain_url' ),
				'protocol_urls'   => $minify && $this->options->enabled( 'rm_remove_protocol_domain_url' ),
				'inline_comments' => $minify && $this->options->enabled( 'rm_remove_html_js_css_comment' ),
			),
			home_url()
		);

		$output = $minifier->minify( $output );

		// An empty result means a regular expression failed on this page.
		return '' === $output ? $html : $output;
	}

	/**
	 * Mark the viewport tag in the user's own code, so process() keeps it.
	 *
	 * @param string $code Header code.
	 */
	public static function keep_viewport( string $code ): string {
		return (string) preg_replace( '~<meta\b(?=[^>]*\bname=(["\']?)viewport\1)~i', '<meta' . self::OWN_TAG, $code );
	}

	/**
	 * Whether to minify this page.
	 */
	private function should_minify(): bool {
		$minify = $this->options->enabled( 'rm_enable_html_minify' )
			&& ( $this->options->enabled( 'rm_enable_minify_liu' ) || ! is_user_logged_in() );

		/**
		 * Filters whether the current page is minified.
		 *
		 * @since 4.0.0
		 * @param bool $minify Whether to minify, from the settings.
		 */
		return (bool) apply_filters( 'ehf/minify', $minify );
	}
}
