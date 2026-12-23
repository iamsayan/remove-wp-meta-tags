<?php
/**
 * Admin notices.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Lifecycle;
use Ehf\Service;
use Ehf\Support\Permissions;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

/**
 * The welcome notice, the results of the Tools tab, and the requests for a
 * review and a donation.
 */
final class Notices implements Service {

	private const INSTALLED = 'ehf_plugin_installed_time';
	private const ACTION    = 'ehf_notice_action';

	/**
	 * Each request: days until it shows, the option that hides it, and the option with the time "maybe later" was clicked.
	 */
	private const REQUESTS = array(
		'rating' => array( 10, 'ehf_plugin_dismiss_rating_notice', 'ehf_plugin_dismissed_time' ),
		'donate' => array( 15, 'ehf_plugin_dismiss_donate_notice', 'ehf_plugin_dismissed_time_donate' ),
	);

	/**
	 * Every option of the notices, also those of version 3.x.
	 *
	 * @return string[]
	 */
	public static function option_names(): array {
		return array(
			self::INSTALLED,
			'ehf_plugin_installed_time_donate',
			'ehf_plugin_dismiss_rating_notice',
			'ehf_plugin_no_thanks_rating_notice',
			'ehf_plugin_dismissed_time',
			'ehf_plugin_dismiss_donate_notice',
			'ehf_plugin_no_thanks_donate_notice',
			'ehf_plugin_dismissed_time_donate',
		);
	}

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'handle_click' ) );
		add_action( 'admin_notices', array( $this, 'show' ) );
		add_filter( 'removable_query_args', array( $this, 'removable_args' ) );
	}

	/**
	 * Let WordPress take the notice out of the address, so it does not come back
	 * when the page is reloaded.
	 *
	 * @param mixed $args Names of query arguments.
	 * @return array<int|string, mixed>
	 */
	public function removable_args( $args ): array {
		return array_merge( (array) $args, array( 'ehf-notice' ) );
	}

	/**
	 * Print the notices.
	 */
	public function show(): void {
		if ( ! Permissions::manage() ) {
			return;
		}

		$this->result();
		$this->safe_mode();
		$this->welcome();

		// One request at a time.
		foreach ( array_keys( self::REQUESTS ) as $type ) {
			if ( $this->is_due( $type ) ) {
				$this->request( $type );
				break;
			}
		}
	}

	/**
	 * The result of an action of the Tools tab.
	 */
	private function result(): void {
		$messages = array(
			'imported'        => array( 'success', __( 'The settings were imported.', 'remove-wp-meta-tags' ) ),
			'imported-part'   => array( 'warning', __( 'The settings were imported, except some code that is not allowed.', 'remove-wp-meta-tags' ) ),
			'import-failed'   => array( 'error', __( 'Nothing was imported. Choose a .json file exported from this plugin, or paste its contents.', 'remove-wp-meta-tags' ) ),
			'snippet-saved'   => array( 'success', __( 'Snippet saved. If you use a caching plugin, clear its cache.', 'remove-wp-meta-tags' ) ),
			'snippet-no-php'  => array( 'warning', __( 'Snippet saved, but its code was not changed: you are not allowed to add PHP.', 'remove-wp-meta-tags' ) ),
			'snippet-deleted' => array( 'success', __( 'Snippet deleted.', 'remove-wp-meta-tags' ) ),
			'safe-mode-off'   => array( 'success', __( 'Safe mode is off. Your code is back on the site.', 'remove-wp-meta-tags' ) ),
			'new-link'        => array( 'success', __( 'There is a new rescue link. The old one does not work any more.', 'remove-wp-meta-tags' ) ),
			'reset'           => array( 'success', __( 'All settings are back to their defaults.', 'remove-wp-meta-tags' ) ),
		);

		$key = isset( $_GET['ehf-notice'] ) ? sanitize_key( $_GET['ehf-notice'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only chooses a message.
		if ( isset( $messages[ $key ] ) ) {
			printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr( $messages[ $key ][0] ), esc_html( $messages[ $key ][1] ) );
		}
	}

	/**
	 * A reminder on every screen while safe mode is on.
	 */
	private function safe_mode(): void {
		if ( ! SafeMode::is_on() ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Safe mode of Easy Header Footer is on: your site gets none of your header, footer and snippet code.', 'remove-wp-meta-tags' ),
			esc_url( SettingsPage::url() . '#tools' ),
			esc_html__( 'Open the Tools tab', 'remove-wp-meta-tags' )
		);
	}

	/**
	 * The notice after activation.
	 */
	private function welcome(): void {
		if ( ! get_transient( Lifecycle::WELCOME_TRANSIENT ) ) {
			return;
		}
		delete_transient( Lifecycle::WELCOME_TRANSIENT );

		printf(
			'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Easy Header Footer is active. Nothing changes on your site until you turn something on.', 'remove-wp-meta-tags' ),
			esc_url( SettingsPage::url() ),
			esc_html__( 'Open the settings', 'remove-wp-meta-tags' )
		);
	}

	/**
	 * Whether a request should show now.
	 *
	 * @param string $type Key of REQUESTS.
	 */
	private function is_due( string $type ): bool {
		list( $days, $dismissed, $later ) = self::REQUESTS[ $type ];

		/** These filters are documented in docs/developers/hooks.md. */
		$hidden = 'rating' === $type ? apply_filters( 'ehf_plugin_show_sticky_notice', false ) : apply_filters( 'ehf_plugin_show_sticky_donate_notice', false );
		if ( $hidden || '1' === get_option( $dismissed ) ) {
			return false;
		}

		$installed = (int) get_option( self::INSTALLED );
		if ( ! $installed ) {
			$installed = time();
			update_option( self::INSTALLED, $installed, false );
		}

		return max( $installed, (int) get_option( $later ) ) < time() - $days * DAY_IN_SECONDS;
	}

	/**
	 * Print a request.
	 *
	 * @param string $type Key of REQUESTS.
	 */
	private function request( string $type ): void {
		if ( 'rating' === $type ) {
			$text = __( 'You have used Easy Header Footer for more than a week. If it helps you, please leave a review on WordPress.org.', 'remove-wp-meta-tags' );
			$link = array( 'https://wordpress.org/support/plugin/remove-wp-meta-tags/reviews/?filter=5#new-post', __( 'Write a review', 'remove-wp-meta-tags' ) );
			$done = __( 'I already did', 'remove-wp-meta-tags' );
		} else {
			$text = __( 'Easy Header Footer is free. If it is useful to you, a donation supports its development.', 'remove-wp-meta-tags' );
			$link = array( 'https://www.paypal.me/iamsayan/', __( 'Donate', 'remove-wp-meta-tags' ) );
			$done = __( 'Do not ask again', 'remove-wp-meta-tags' );
		}

		printf(
			'<div class="notice notice-info"><p>%1$s</p><p><a class="button" href="%2$s" target="_blank" rel="noopener">%3$s</a> &nbsp; <a href="%4$s">%5$s</a> &nbsp; <a href="%6$s">%7$s</a></p></div>',
			esc_html( $text ),
			esc_url( $link[0] ),
			esc_html( $link[1] ),
			esc_url( $this->action_url( 'later', $type ) ),
			esc_html__( 'Maybe later', 'remove-wp-meta-tags' ),
			esc_url( $this->action_url( 'dismiss', $type ) ),
			esc_html( $done )
		);
	}

	/**
	 * Address that hides a request.
	 *
	 * @param string $action 'later' or 'dismiss'.
	 * @param string $type   Key of REQUESTS.
	 */
	private function action_url( string $action, string $type ): string {
		return wp_nonce_url( add_query_arg( self::ACTION, $action . '-' . $type ), self::ACTION );
	}

	/**
	 * Hide a request after a click.
	 */
	public function handle_click(): void {
		if ( empty( $_GET[ self::ACTION ] ) || ! is_string( $_GET[ self::ACTION ] ) ) {
			return;
		}

		check_admin_referer( self::ACTION );
		$parts = explode( '-', sanitize_key( $_GET[ self::ACTION ] ) );
		$type  = $parts[1] ?? '';
		if ( ! Permissions::manage() || ! isset( self::REQUESTS[ $type ] ) ) {
			return;
		}

		list( , $dismissed, $later ) = self::REQUESTS[ $type ];
		if ( 'dismiss' === $parts[0] ) {
			update_option( $dismissed, '1', false );
		} else {
			update_option( $later, time(), false );
		}

		wp_safe_redirect( remove_query_arg( array( self::ACTION, '_wpnonce' ) ) );
		exit;
	}
}
