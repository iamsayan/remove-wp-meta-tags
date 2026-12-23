<?php
/**
 * Turns safe mode on and off.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Service;
use Ehf\Support\Permissions;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

/**
 * The buttons on the Tools tab, and the rescue link.
 *
 * The link goes to admin-post.php: no cache answers it, and the user's code
 * never runs there.
 */
final class SafeModeActions implements Service {

	private const RESCUE = 'ehf_rescue';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_post_ehf_safe_mode', array( $this, 'change' ) );
		add_action( 'admin_post_' . self::RESCUE, array( $this, 'rescue' ) );
		add_action( 'admin_post_nopriv_' . self::RESCUE, array( $this, 'rescue' ) );
	}

	/**
	 * The rescue link.
	 */
	public static function url(): string {
		return add_query_arg(
			array(
				'action' => self::RESCUE,
				'key'    => SafeMode::key(),
			),
			admin_url( 'admin-post.php' )
		);
	}

	/**
	 * A button of the Tools tab: "on", "off" or "new-link".
	 */
	public function change(): void {
		check_admin_referer( 'ehf_safe_mode' );
		if ( ! Permissions::manage() ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'remove-wp-meta-tags' ), '', array( 'response' => 403 ) );
		}

		$task   = isset( $_POST['task'] ) ? sanitize_key( $_POST['task'] ) : '';
		$notice = '';
		if ( 'new-link' === $task ) {
			SafeMode::new_key();
			$notice = 'new-link';
		} elseif ( 'on' === $task || 'off' === $task ) {
			SafeMode::set( 'on' === $task );
			$notice = 'on' === $task ? '' : 'safe-mode-off';
		}

		wp_safe_redirect( add_query_arg( array_filter( array( 'ehf-notice' => $notice ) ), SettingsPage::url() ) . '#tools' );
		exit;
	}

	/**
	 * Open the rescue link: ask first, then turn safe mode on. Mail and chat
	 * programs open links to preview them, so opening it alone changes nothing.
	 */
	public function rescue(): void {
		nocache_headers();
		header( 'Referrer-Policy: no-referrer' );

		// The secret key takes the place of a nonce: the visitor is not logged in.
		$key = isset( $_REQUEST['key'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! SafeMode::is_key( $key ) ) {
			wp_die( esc_html__( 'This link does not work any more.', 'remove-wp-meta-tags' ), '', array( 'response' => 403 ) );
		}

		$title = __( 'Safe Mode', 'remove-wp-meta-tags' );
		if ( ! isset( $_POST['confirm'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			wp_die(
				'<h1>' . esc_html( $title ) . '</h1><p>' . esc_html__( 'This turns off all code that Easy Header Footer adds to your site. Nothing is deleted, and an administrator can turn it on again.', 'remove-wp-meta-tags' ) . '</p>'
				. '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="' . esc_attr( self::RESCUE ) . '" /><input type="hidden" name="key" value="' . esc_attr( $key ) . '" />'
				. '<p><button type="submit" name="confirm" value="1" class="button button-large">' . esc_html__( 'Turn On Safe Mode', 'remove-wp-meta-tags' ) . '</button></p></form>',
				esc_html( $title ),
				array( 'response' => 200 )
			);
		}

		SafeMode::set( true );
		wp_die(
			'<h1>' . esc_html__( 'Safe mode is on', 'remove-wp-meta-tags' ) . '</h1><p>' . esc_html__( 'If your site still looks broken, clear its cache. Then log in, correct your code and turn safe mode off on the Tools tab.', 'remove-wp-meta-tags' ) . '</p>'
			. '<p><a href="' . esc_url( SettingsPage::url() . '#tools' ) . '">' . esc_html__( 'Open the settings', 'remove-wp-meta-tags' ) . '</a></p>',
			esc_html( $title ),
			array( 'response' => 200 )
		);
	}
}
