<?php
/**
 * Runs PHP inside the code of the user, when that is allowed.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Support;

use Ehf\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * PHP in header and footer code.
 *
 * PHP runs only when the setting is on and the code was saved by someone who
 * may add PHP: each approved piece of code is remembered by its hash, so code
 * changed by anyone else no longer matches. PHP that may not run is removed
 * from the output, never printed.
 */
final class PhpRunner {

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
	 * Whether wp-config.php blocks PHP with EHF_DISABLE_PHP.
	 */
	public static function is_blocked(): bool {
		return defined( 'EHF_DISABLE_PHP' ) && constant( 'EHF_DISABLE_PHP' );
	}

	/**
	 * Whether a text has a PHP opening tag (also the short ones).
	 *
	 * @param string $code Code.
	 */
	public static function contains_php( string $code ): bool {
		return 1 === preg_match( '/<\?(?!xml\b)/i', $code );
	}

	/**
	 * The hash that identifies approved code.
	 *
	 * @param string $code Code.
	 */
	public static function hash( string $code ): string {
		return hash( 'sha256', $code );
	}

	/**
	 * Site-wide code, ready to print.
	 *
	 * @param string $code Code from the settings.
	 */
	public function site_code( string $code ): string {
		// On a single site only administrators ever could save it. On multisite,
		// up to 3.2.2 the administrator of any site could, so it needs approval.
		return $this->render( $code, ! is_multisite() || in_array( self::hash( $code ), $this->options->php_hashes(), true ) );
	}

	/**
	 * Code of a single post, ready to print.
	 *
	 * @param string   $code   Code from the post.
	 * @param string[] $hashes Approved hashes saved with the post.
	 */
	public function post_code( string $code, array $hashes ): string {
		return $this->render( $code, in_array( self::hash( $code ), $hashes, true ) );
	}

	/**
	 * Run or remove the PHP in a piece of code.
	 *
	 * @param string $code    Code.
	 * @param bool   $trusted Whether its PHP is approved.
	 */
	private function render( string $code, bool $trusted ): string {
		if ( ! self::contains_php( $code ) ) {
			return $code;
		}

		if ( ! $trusted || self::is_blocked() || ! $this->options->enabled( 'rm_allow_php_exec' ) ) {
			return (string) preg_replace( '/<\?(?!xml\b).*?(?:\?>\n?|\z)/is', '', $code );
		}

		return self::run( $code );
	}

	/**
	 * Run code. An error in it is logged and does not stop the page.
	 *
	 * @param string $code Code.
	 */
	private static function run( string $code ): string {
		$level = ob_get_level();
		ob_start();

		try {
			// The code gets the global $post, as in a template, and nothing of this class.
			( static function ( string $ehf_code ): void {
				global $post;
				eval( '?>' . $ehf_code ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- The documented purpose of the setting; see the class comment.
			} )( $code );
		} catch ( \Throwable $error ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'Easy Header Footer: PHP error in your code: ' . $error->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			}
		}

		$output = '';
		while ( ob_get_level() > $level ) {
			$output = (string) ob_get_clean() . $output;
		}

		return $output;
	}
}
