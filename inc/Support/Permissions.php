<?php
/**
 * Who may do what.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Support;

defined( 'ABSPATH' ) || exit;

/**
 * The permission checks of the plugin, in one place.
 */
final class Permissions {

	/**
	 * May open and save the settings.
	 */
	public static function manage(): bool {
		return current_user_can( 'manage_options' );
	}

	/**
	 * May add HTML and JavaScript to the site. WordPress gives this to
	 * administrators and editors, and on multisite only to super admins.
	 */
	public static function edit_code(): bool {
		return current_user_can( 'unfiltered_html' );
	}

	/**
	 * May add PHP code. Same bar as the theme and plugin editors: not when
	 * wp-config.php turns file editing off.
	 */
	public static function run_php(): bool {
		$locked = ( defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT ) || ! wp_is_file_mod_allowed( 'ehf_php_code' );

		return ! $locked && ! PhpRunner::is_blocked() && self::manage() && self::edit_code();
	}
}
