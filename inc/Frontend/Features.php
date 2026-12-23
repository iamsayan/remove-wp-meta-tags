<?php
/**
 * Turns WordPress features off: feeds, XML-RPC, the REST API and DNS prefetch.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * The "Features" settings, and the DNS prefetch hints of "Head Cleanup".
 */
final class Features implements Service {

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
		if ( $this->options->enabled( 'rm_meta_feed_disable_cb' ) ) {
			add_action( 'template_redirect', array( $this, 'block_feeds' ), 0 );
		}

		if ( $this->options->enabled( 'rm_disable_auto_dns_cb' ) ) {
			add_filter( 'wp_resource_hints', array( $this, 'remove_dns_prefetch' ), 99, 2 );
		}

		if ( $this->options->enabled( 'rm_meta_xml_rpc_cb' ) ) {
			// "xmlrpc_enabled" only stops methods that need a login. Without methods,
			// pingbacks (used for attacks on other sites) stop too.
			add_filter( 'xmlrpc_enabled', '__return_false', 99 );
			add_filter( 'xmlrpc_methods', '__return_empty_array', 99 );
			add_filter( 'wp_headers', array( $this, 'remove_pingback_header' ), 99 );
			add_filter( 'bloginfo_url', array( $this, 'remove_pingback_url' ), 99, 2 );
		}

		if ( $this->options->enabled( 'rm_disable_wpjson_restapi_cb' ) ) {
			add_action( 'init', array( $this, 'remove_rest_links' ) );
			add_filter( 'rest_authentication_errors', array( $this, 'restrict_rest_api' ), 99 );
		}
	}

	/**
	 * Answer every feed address with "404 Not Found".
	 */
	public function block_feeds(): void {
		if ( ! is_feed() ) {
			return;
		}

		wp_die(
			esc_html__( 'Feeds are turned off on this site.', 'remove-wp-meta-tags' ),
			'',
			array( 'response' => 404 )
		);
	}

	/**
	 * Remove the DNS prefetch hints WordPress adds by itself; keep others.
	 *
	 * @param mixed  $hints         Hints: addresses, or arrays of attributes.
	 * @param string $relation_type Relation type of the hints.
	 * @return mixed
	 */
	public function remove_dns_prefetch( $hints, $relation_type = '' ) {
		if ( 'dns-prefetch' !== $relation_type || ! is_array( $hints ) ) {
			return $hints;
		}

		$automatic = wp_dependencies_unique_hosts();

		return array_filter(
			$hints,
			static fn( $hint ): bool => ! is_string( $hint ) || ( ! in_array( $hint, $automatic, true ) && false === strpos( $hint, '//s.w.org' ) )
		);
	}

	/**
	 * Remove the X-Pingback header.
	 *
	 * @param mixed $headers Response headers.
	 * @return mixed
	 */
	public function remove_pingback_header( $headers ) {
		if ( is_array( $headers ) ) {
			unset( $headers['X-Pingback'] );
		}

		return $headers;
	}

	/**
	 * Empty the address themes print as <link rel="pingback">.
	 *
	 * @param mixed  $output   Address.
	 * @param string $property Requested bloginfo() property.
	 * @return mixed
	 */
	public function remove_pingback_url( $output, $property = '' ) {
		return 'pingback_url' === $property ? '' : $output;
	}

	/**
	 * Remove the links to the REST API from the page and its headers.
	 */
	public function remove_rest_links(): void {
		remove_action( 'xmlrpc_rsd_apis', 'rest_output_rsd' );
		remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	}

	/**
	 * Allow the REST API only for logged-in users.
	 *
	 * @param mixed $access Result of earlier checks.
	 * @return mixed
	 */
	public function restrict_rest_api( $access ) {
		if ( is_wp_error( $access ) || is_user_logged_in() ) {
			return $access;
		}

		/**
		 * Filters the message visitors get from the REST API when it is turned off.
		 *
		 * @since 3.2.1
		 * @param string $message Error message.
		 */
		$message = apply_filters( 'ehf_disable_wp_rest_api_error', __( 'REST API restricted to only authenticated users.', 'remove-wp-meta-tags' ) );

		return new \WP_Error( 'rest_access_denied', $message, array( 'status' => rest_authorization_required_code() ) );
	}
}
