<?php
/**
 * Changes the script and stylesheet tags of the site.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * The "Scripts & Styles" settings.
 */
final class Assets implements Service {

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
		if ( is_admin() ) {
			return;
		}

		if ( $this->options->enabled( 'rm_ver_remove_style_cb' ) ) {
			add_filter( 'style_loader_src', array( $this, 'remove_version' ), 20000 );
		}

		if ( $this->options->enabled( 'rm_ver_remove_script_cb' ) ) {
			add_filter( 'script_loader_src', array( $this, 'remove_version' ), 20000 );
			add_filter( 'script_module_loader_src', array( $this, 'remove_version' ), 20000 );
		}

		if ( 'none' !== $this->options->get( 'rm_add_defer_script_cb' ) ) {
			add_filter( 'script_loader_tag', array( $this, 'delay_script' ), 10, 3 );
		}

		if ( 'none' !== $this->options->get( 'rm_disable_css_link' ) ) {
			add_filter( 'style_loader_tag', array( $this, 'clean_style_tag' ), 10, 4 );
		}
	}

	/**
	 * Whether this is the login screen, which is not part of the site's pages.
	 */
	private function is_login(): bool {
		return isset( $GLOBALS['pagenow'] ) && 'wp-login.php' === $GLOBALS['pagenow'];
	}

	/**
	 * Remove "ver" from the address of a file.
	 *
	 * @param mixed $src Address.
	 * @return mixed
	 */
	public function remove_version( $src ) {
		if ( ! is_string( $src ) || false === strpos( $src, 'ver=' ) || $this->is_login() ) {
			return $src;
		}

		$file = wp_basename( (string) strtok( $src, '?' ) );
		if ( in_array( $file, $this->options->items( 'rm_ver_remove_script_exclude_css' ), true ) ) {
			return $src;
		}

		// Not remove_query_arg(): it drops parameters that are there twice, such as
		// the font families of Google Fonts.
		$clean = preg_replace( array( '~([?&])ver=[^&#]*&?~', '~[?&](?=#|$)~' ), array( '$1', '' ), $src );

		return is_string( $clean ) ? $clean : $src;
	}

	/**
	 * Add async or defer to a script.
	 *
	 * @param mixed  $tag    Script tag, with the inline code around it.
	 * @param string $handle Script handle.
	 * @param mixed  $src    Address of the script.
	 * @return mixed
	 */
	public function delay_script( $tag, $handle = '', $src = '' ) {
		if ( ! is_string( $tag ) || $this->is_login() ) {
			return $tag;
		}

		if ( $this->is_excluded( (string) $handle, $src ) || in_array( $handle, $this->needed_at_once(), true ) ) {
			return $tag;
		}

		$mode       = $this->options->get( 'rm_add_defer_script_cb' );
		$attributes = 'both' === $mode ? 'async defer' : $mode;

		// Only the tag that loads the file: async and defer mean nothing on inline
		// code, and module scripts are deferred already.
		$delayed = preg_replace_callback(
			'~<script\b(?=[^>]*\ssrc=)([^>]*)>~i',
			static function ( array $found ) use ( $attributes ): string {
				if ( preg_match( '~\stype=(["\'])module\1~i', $found[1] ) ) {
					return $found[0];
				}
				$rest = preg_replace( '~\s(?:async|defer)(?:=(["\']).*?\1)?(?=\s|$)~i', '', $found[1] );

				return '<script ' . $attributes . $rest . '>';
			},
			$tag,
			1
		);

		return is_string( $delayed ) ? $delayed : $tag;
	}

	/**
	 * Whether the user excluded a script from async and defer.
	 *
	 * @param string $handle Script handle.
	 * @param mixed  $src    Address of the script.
	 */
	private function is_excluded( string $handle, $src ): bool {
		foreach ( $this->options->items( 'rm_add_defer_script_exclude' ) as $excluded ) {
			if ( $excluded === $handle || ( is_string( $src ) && false !== strpos( $src, $excluded ) ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * The scripts that must load in place: those with inline code after them or
	 * excluded by the user, and every script these need. Inline code runs at once,
	 * so a delayed script would not be there yet. WordPress has the same rule.
	 *
	 * @return string[]
	 */
	private function needed_at_once(): array {
		$scripts = wp_scripts();
		$open    = array_values( array_unique( array_merge( $scripts->queue, $scripts->to_do, $scripts->done ) ) );
		$needed  = array();
		$seen    = array();

		// First every script of the page, then what the ones found need.
		while ( array() !== $open ) {
			$handle = (string) array_pop( $open );
			$script = $scripts->registered[ $handle ] ?? null;
			if ( isset( $seen[ $handle ] ) || null === $script ) {
				continue;
			}
			$seen[ $handle ] = true;
			$open            = array_merge( $open, $script->deps );
			if ( array_filter( (array) $scripts->get_data( $handle, 'after' ) ) || $this->is_excluded( $handle, $script->src ) ) {
				$needed[] = $handle;
			}
		}

		$result = array();
		while ( array() !== $needed ) {
			$handle = (string) array_pop( $needed );
			if ( isset( $result[ $handle ] ) ) {
				continue;
			}
			$result[ $handle ] = $handle;
			if ( isset( $scripts->registered[ $handle ] ) ) {
				$needed = array_merge( $needed, $scripts->registered[ $handle ]->deps );
			}
		}

		return array_values( $result );
	}

	/**
	 * Remove the id or the media attribute of a stylesheet.
	 *
	 * @param mixed  $tag    Link tag.
	 * @param string $handle Stylesheet handle.
	 * @param string $href   Address of the stylesheet.
	 * @param string $media  Value of its media attribute.
	 * @return mixed
	 */
	public function clean_style_tag( $tag, $handle = '', $href = '', $media = 'all' ) {
		if ( ! is_string( $tag ) || $this->is_login() ) {
			return $tag;
		}

		$mode = $this->options->get( 'rm_disable_css_link' );
		if ( in_array( $mode, array( 'css_link', 'both' ), true ) ) {
			$tag = (string) preg_replace( '~\sid=(["\'])' . preg_quote( $handle, '~' ) . '-css\1~', '', $tag );
		}

		// "all" is the default, so only that value can go without changing the page.
		if ( 'all' === $media && in_array( $mode, array( 'css_media', 'both' ), true ) ) {
			$tag = (string) preg_replace( '~\smedia=(["\'])all\1~', '', $tag );
		}

		return $tag;
	}
}
