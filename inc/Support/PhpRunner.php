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
	 * A PHP opening tag, also the short ones. Not every "<?": "<?xml" and
	 * regular expressions such as /<?div/ in JavaScript are not PHP. Code without
	 * a match is never run, so a miss here cannot run anything.
	 */
	private const OPEN_TAG = '/<\?(?:php\b|=|\s|\$|\z|(?:echo|print|if|else|elseif|for|foreach|while|switch|end[a-z]+|include|require|include_once|require_once|function|return|exit|die)\b|(?!xml\b)[a-z_\\\\][\w\\\\]*\s*(?:\(|::))/i';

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
	 * Whether PHP is blocked: by EHF_DISABLE_PHP in wp-config.php, or by a server
	 * that forbids eval(). "disable_functions" cannot do that, but the Suhosin
	 * extension can, and it would then stop the page in the middle.
	 */
	public static function is_blocked(): bool {
		return ( defined( 'EHF_DISABLE_PHP' ) && constant( 'EHF_DISABLE_PHP' ) )
			|| filter_var( ini_get( 'suhosin.executor.disable_eval' ), FILTER_VALIDATE_BOOLEAN );
	}

	/**
	 * Whether a text has a PHP opening tag.
	 *
	 * @param string $code Code.
	 */
	public static function contains_php( string $code ): bool {
		return 1 === preg_match( self::OPEN_TAG, $code );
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
	 * Whether two texts are the same code. Browsers change the line breaks of a
	 * form field, and that alone does not mean someone wrote or read the code.
	 *
	 * @param string $first  Code.
	 * @param string $second Code.
	 */
	public static function is_same( string $first, string $second ): bool {
		return str_replace( "\r\n", "\n", $first ) === str_replace( "\r\n", "\n", $second );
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
			return self::remove_php( $code );
		}

		return self::run( $code );
	}

	/**
	 * Remove the PHP from a text.
	 *
	 * PHP itself reads the code to find where each part ends: a "?>" inside a
	 * string does not end it, and what follows would show the source.
	 *
	 * @param string $code Code.
	 */
	private static function remove_php( string $code ): string {
		$output = '';
		while ( preg_match( self::OPEN_TAG, $code, $match, PREG_OFFSET_CAPTURE ) ) {
			$output .= substr( $code, 0, $match[0][1] );
			if ( ! function_exists( 'token_get_all' ) ) {
				// Without the tokenizer, the end is not certain: drop the rest.
				return $output;
			}

			// A full tag, so the result does not depend on "short_open_tag".
			$php    = '<?php ' . preg_replace( '/^<\?(?:php\b|=)?/i', '', substr( $code, $match[0][1] ) );
			$length = 0;
			$closed = false;
			foreach ( @token_get_all( $php ) as $token ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- Warns about unfinished comments.
				$length += strlen( is_array( $token ) ? $token[1] : $token );
				if ( is_array( $token ) && T_CLOSE_TAG === $token[0] ) {
					$closed = true;
					break;
				}
			}
			$code = $closed ? substr( $php, $length ) : '';
		}

		return $output . $code;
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
