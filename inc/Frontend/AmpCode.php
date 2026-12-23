<?php
/**
 * Code for the pages of the AMP plugin.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Support\PhpRunner;

defined( 'ABSPATH' ) || exit;

/**
 * Adds code to AMP pages in the "Reader" mode of the AMP plugin (its legacy theme).
 */
final class AmpCode implements Service {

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
	 * Whether the AMP plugin is active.
	 */
	public static function is_available(): bool {
		return defined( 'AMP__VERSION' );
	}

	/**
	 * Add the hooks. They only run on AMP pages.
	 */
	public function register(): void {
		add_action( 'amp_post_template_head', array( $this, 'head' ), 100 );
		add_action( 'amp_post_template_css', array( $this, 'css' ), 100 );
		add_action( 'amp_post_template_footer', array( $this, 'footer' ), 100 );
	}

	/**
	 * Print the AMP header code.
	 */
	public function head(): void {
		$this->print_code( 'rm_amp_header_code' );
	}

	/**
	 * Print the AMP CSS.
	 */
	public function css(): void {
		$this->print_code( 'rm_amp_css_code' );
	}

	/**
	 * Print the AMP footer code.
	 */
	public function footer(): void {
		$this->print_code( 'rm_amp_footer_code' );
	}

	/**
	 * Print a setting.
	 *
	 * @param string $key Option key.
	 */
	private function print_code( string $key ): void {
		$code = $this->options->get( $key );
		if ( '' !== $code ) {
			echo "\n" . $this->runner->site_code( $code ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Code of users with "unfiltered_html"; see Sanitizer.
		}
	}
}
