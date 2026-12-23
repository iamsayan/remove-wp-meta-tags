<?php
/**
 * Stops visitors from listing usernames.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Closes the places where WordPress tells visitors the usernames of a site:
 * ?author=1, the users of the REST API and the user sitemap.
 */
final class UserEnumeration implements Service {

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
		if ( ! $this->options->enabled( 'rm_disable_user_enu_cb' ) ) {
			return;
		}

		add_action( 'parse_request', array( $this, 'block_author_query' ), 1 );
		add_filter( 'rest_pre_dispatch', array( $this, 'block_rest_users' ), 10, 3 );
		add_filter( 'wp_sitemaps_add_provider', array( $this, 'remove_user_sitemap' ), 10, 2 );
	}

	/**
	 * Send requests for an author ID to the home page.
	 *
	 * WordPress has read the request here, so the ID is found however it was
	 * sent (address, encoded address or POST).
	 *
	 * @param \WP $wp The request.
	 */
	public function block_author_query( $wp ): void {
		if ( is_admin() || is_user_logged_in() || empty( $wp->query_vars['author'] ) ) {
			return;
		}

		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	/**
	 * Refuse the users of the REST API to visitors.
	 *
	 * @param mixed                 $result  Response so far.
	 * @param mixed                 $server  REST server.
	 * @param \WP_REST_Request|null $request Request.
	 * @return mixed
	 */
	public function block_rest_users( $result, $server = null, $request = null ) {
		if ( ! $request instanceof \WP_REST_Request || is_user_logged_in() || ! preg_match( '~^/wp/v2/users(?:/|$)~i', $request->get_route() ) ) {
			return $result;
		}

		return new \WP_Error(
			'rest_user_cannot_view',
			__( 'Sorry, you are not allowed to list users.', 'remove-wp-meta-tags' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}

	/**
	 * Leave the users out of the WordPress sitemap.
	 *
	 * @param mixed  $provider Sitemap provider.
	 * @param string $name     Name of the provider.
	 * @return mixed
	 */
	public function remove_user_sitemap( $provider, $name = '' ) {
		return 'users' === $name ? false : $provider;
	}
}
