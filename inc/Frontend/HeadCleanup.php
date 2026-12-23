<?php
/**
 * Removes tags WordPress and plugins add to the page head.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

/**
 * The "Head Cleanup" settings and jQuery Migrate. The viewport tag needs the
 * finished page: see OutputBuffer. DNS prefetch hints are in Features.
 */
final class HeadCleanup implements Service {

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
		add_action( 'init', array( $this, 'remove_tags' ) );
		add_action( 'wp_default_scripts', array( $this, 'remove_jquery_migrate' ) );
	}

	/**
	 * Remove the tags that are turned off.
	 */
	public function remove_tags(): void {
		if ( $this->options->enabled( 'rm_meta_generator_cb' ) ) {
			add_filter( 'the_generator', '__return_empty_string', 99 );
			add_filter( 'ls_meta_generator', '__return_empty_string', 99 ); // LayerSlider.
			add_action( 'wp_head', array( $this, 'remove_plugin_generators' ), 0 );
		}

		if ( $this->options->enabled( 'rm_meta_wpmanifest_cb' ) ) {
			remove_action( 'wp_head', 'wlwmanifest_link' );
		}

		if ( $this->options->enabled( 'rm_meta_feed_cb' ) || $this->options->enabled( 'rm_meta_feed_disable_cb' ) ) {
			remove_action( 'wp_head', 'feed_links', 2 );
			remove_action( 'wp_head', 'feed_links_extra', 3 );
		}

		if ( $this->options->enabled( 'rm_meta_rsd_cb' ) ) {
			remove_action( 'wp_head', 'rsd_link' );
		}

		if ( $this->options->enabled( 'rm_meta_short_links_cb' ) ) {
			remove_action( 'wp_head', 'wp_shortlink_wp_head' );
			remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
		}

		if ( $this->options->enabled( 'rm_posts_rel_link_wp_head_cb' ) ) {
			remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
		}
	}

	/**
	 * Remove the generator tags of WPBakery Page Builder and WPML.
	 */
	public function remove_plugin_generators(): void {
		if ( class_exists( 'Vc_Manager' ) && function_exists( 'visual_composer' ) ) {
			remove_action( 'wp_head', array( visual_composer(), 'addMetaData' ) );
		}

		if ( ! empty( $GLOBALS['sitepress'] ) && is_object( $GLOBALS['sitepress'] ) ) {
			remove_action( 'wp_head', array( $GLOBALS['sitepress'], 'meta_generator_tag' ) );
		}
	}

	/**
	 * Load jQuery without jQuery Migrate on the site.
	 *
	 * @param \WP_Scripts $scripts Registered scripts.
	 */
	public function remove_jquery_migrate( $scripts ): void {
		if ( is_admin() || SafeMode::is_on() || ! $this->options->enabled( 'rm_jquery_migrate_cb' ) || empty( $scripts->registered['jquery'] ) ) {
			return;
		}

		$jquery       = $scripts->registered['jquery'];
		$jquery->deps = array_values( array_diff( (array) $jquery->deps, array( 'jquery-migrate' ) ) );
	}
}
