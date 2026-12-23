<?php
/**
 * Activation, deactivation and updates from older versions.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf;

defined( 'ABSPATH' ) || exit;

/**
 * Lifecycle of the plugin.
 */
final class Lifecycle implements Service {

	public const VERSION_OPTION    = 'ehf_plugin_version';
	public const WELCOME_TRANSIENT = 'ehf-admin-notice-on-activation';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'maybe_upgrade' ) );
	}

	/**
	 * Show the welcome notice after activation.
	 */
	public static function activate(): void {
		set_transient( self::WELCOME_TRANSIENT, true, MINUTE_IN_SECONDS );
	}

	/**
	 * Forget the notices, so they start again if the plugin is activated later.
	 */
	public static function deactivate(): void {
		delete_transient( self::WELCOME_TRANSIENT );
		foreach ( Admin\Notices::option_names() as $name ) {
			delete_option( $name );
		}
	}

	/**
	 * Run once after an update.
	 */
	public function maybe_upgrade(): void {
		$installed = (string) get_option( self::VERSION_OPTION, '' );
		if ( EHF_PLUGIN_VERSION === $installed ) {
			return;
		}

		// Up to 3.2.2, "Disable WP Feed" removed the feed addresses from the saved
		// rewrite rules. Feeds are now blocked when they are requested, so the
		// rules are built again, complete.
		if ( version_compare( $installed, '4.0.0', '<' ) ) {
			flush_rewrite_rules( false );
		}

		// Options that do not exist cost a database query on every page.
		add_option( Snippets\Snippets::OPTION, array() );
		add_option( Support\SafeMode::OPTION, '0' );

		update_option( self::VERSION_OPTION, EHF_PLUGIN_VERSION, false );
	}
}
