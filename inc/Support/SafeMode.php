<?php
/**
 * Safe mode: turns off everything that can break a page.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Support;

defined( 'ABSPATH' ) || exit;

/**
 * While safe mode is on, the site gets none of the user's code, and none of the
 * settings that change scripts or the finished page. Nothing is deleted.
 *
 * The rescue link turns it on without a login, for when the site is too broken
 * to log in. Its key can do only that.
 */
final class SafeMode {

	/**
	 * Option that holds "1" while safe mode is on.
	 */
	public const OPTION = 'ehf_safe_mode';

	/**
	 * Option with the key of the rescue link.
	 */
	public const KEY_OPTION = 'ehf_safe_mode_key';

	/**
	 * Whether wp-config.php turns safe mode on with EHF_SAFE_MODE.
	 */
	public static function is_forced(): bool {
		return defined( 'EHF_SAFE_MODE' ) && constant( 'EHF_SAFE_MODE' );
	}

	/**
	 * Whether safe mode is on.
	 */
	public static function is_on(): bool {
		return self::is_forced() || '1' === (string) get_option( self::OPTION, '0' );
	}

	/**
	 * Turn safe mode on or off.
	 *
	 * @param bool $on Whether to turn it on.
	 */
	public static function set( bool $on ): void {
		update_option( self::OPTION, $on ? '1' : '0' );
	}

	/**
	 * The key of the rescue link. Made when it is first needed.
	 */
	public static function key(): string {
		$key = get_option( self::KEY_OPTION );

		return is_string( $key ) && strlen( $key ) >= 32 ? $key : self::new_key();
	}

	/**
	 * Replace the key, so the old link stops working.
	 */
	public static function new_key(): string {
		$key = wp_generate_password( 40, false );
		update_option( self::KEY_OPTION, $key, false );

		return $key;
	}

	/**
	 * Whether a key from a request is the right one.
	 *
	 * @param string $key Key.
	 */
	public static function is_key( string $key ): bool {
		$saved = get_option( self::KEY_OPTION );

		return is_string( $saved ) && strlen( $saved ) >= 32 && hash_equals( $saved, $key );
	}
}
