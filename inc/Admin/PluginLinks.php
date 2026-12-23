<?php
/**
 * Links on the Plugins screen.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Service;
use Ehf\Support\Docs;

defined( 'ABSPATH' ) || exit;

/**
 * Adds links to the row of the plugin on the Plugins screen.
 */
final class PluginLinks implements Service {

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_filter( 'plugin_action_links_' . plugin_basename( EHF_PLUGIN_FILE ), array( $this, 'action_links' ) );
		add_filter( 'plugin_row_meta', array( $this, 'row_meta' ), 10, 2 );
	}

	/**
	 * Add "Settings" before "Deactivate".
	 *
	 * @param mixed $links Links.
	 * @return array<int|string, string>
	 */
	public function action_links( $links ): array {
		$settings = array( 'settings' => '<a href="' . esc_url( SettingsPage::url() ) . '">' . esc_html__( 'Settings', 'remove-wp-meta-tags' ) . '</a>' );

		return array_merge( $settings, (array) $links );
	}

	/**
	 * Add links after the version and author.
	 *
	 * @param mixed  $links Links.
	 * @param string $file  Plugin file.
	 * @return array<int|string, string>
	 */
	public function row_meta( $links, $file = '' ): array {
		$links = (array) $links;
		if ( plugin_basename( EHF_PLUGIN_FILE ) !== $file ) {
			return $links;
		}

		$items = array(
			Docs::url()                       => __( 'Documentation', 'remove-wp-meta-tags' ),
			'https://wordpress.org/support/plugin/remove-wp-meta-tags/' => __( 'Support', 'remove-wp-meta-tags' ),
			'https://www.paypal.me/iamsayan/' => __( 'Donate', 'remove-wp-meta-tags' ),
		);
		foreach ( $items as $url => $label ) {
			$links[] = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
		}

		return $links;
	}
}
