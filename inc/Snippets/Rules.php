<?php
/**
 * Decides on which pages a snippet shows.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Snippets;

defined( 'ABSPATH' ) || exit;

/**
 * The rules of a snippet against the current page. Use it after WordPress has
 * read the request.
 *
 * @phpstan-import-type Snippet from Snippets
 */
final class Rules {

	/**
	 * Functions of WooCommerce that recognize its pages.
	 */
	private const SHOP_CHECKS = array(
		'shop'     => 'is_shop',
		'cart'     => 'is_cart',
		'checkout' => 'is_checkout',
		'thankyou' => 'is_order_received_page',
		'account'  => 'is_account_page',
	);

	/**
	 * Whether a snippet shows on this page, to this visitor.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	public static function matches( array $snippet ): bool {
		if ( 'all' !== $snippet['visitors'] && is_user_logged_in() !== ( 'in' === $snippet['visitors'] ) ) {
			return false;
		}

		if ( 'all' !== $snippet['device'] && wp_is_mobile() !== ( 'mobile' === $snippet['device'] ) ) {
			return false;
		}

		return Snippets::EVERYWHERE === $snippet['where'] || self::is_listed( $snippet ) === ( Snippets::ONLY === $snippet['where'] );
	}

	/**
	 * Whether the current page is one of those the snippet names.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	private static function is_listed( array $snippet ): bool {
		foreach ( $snippet['kinds'] as $kind ) {
			if ( self::is_kind( $kind ) ) {
				return true;
			}
		}

		$object = get_queried_object();
		if ( $object instanceof \WP_Post && in_array( $object->ID, $snippet['ids'], true ) ) {
			return true;
		}

		if ( array() !== $snippet['terms'] && array() !== array_intersect( $snippet['terms'], self::terms( $object ) ) ) {
			return true;
		}

		foreach ( $snippet['paths'] as $path ) {
			if ( self::is_path( $path, self::current_path() ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether the current page is of a kind.
	 *
	 * @param string $kind One of Snippets::KINDS, or "type:" and a post type.
	 */
	private static function is_kind( string $kind ): bool {
		if ( 0 === strpos( $kind, 'type:' ) ) {
			return is_singular( substr( $kind, 5 ) );
		}

		if ( isset( self::SHOP_CHECKS[ $kind ] ) ) {
			// The "thank you" page is part of the checkout for WooCommerce, but a
			// purchase must not be counted before it happened, or twice.
			return self::is_shop_page( $kind ) && ( 'checkout' !== $kind || ! self::is_shop_page( 'thankyou' ) );
		}

		switch ( $kind ) {
			case 'front':
				return is_front_page();
			case 'blog':
				return is_home();
			case 'archive':
				return is_archive();
			case 'search':
				return is_search();
			case '404':
				return is_404();
		}

		return false;
	}

	/**
	 * Whether this is a page of WooCommerce.
	 *
	 * @param string $kind Key of SHOP_CHECKS.
	 */
	private static function is_shop_page( string $kind ): bool {
		$check = self::SHOP_CHECKS[ $kind ];

		return function_exists( $check ) && (bool) call_user_func( $check );
	}

	/**
	 * Slugs of the category, tag or other term of an archive, or of all terms of a post.
	 *
	 * @param mixed $page What the page shows.
	 * @return string[]
	 */
	private static function terms( $page ): array {
		if ( $page instanceof \WP_Term ) {
			return array( $page->slug );
		}

		$slugs = array();
		if ( $page instanceof \WP_Post && is_singular() ) {
			foreach ( get_object_taxonomies( $page->post_type ) as $taxonomy ) {
				$terms = get_the_terms( $page, $taxonomy );
				if ( is_array( $terms ) ) {
					$slugs = array_merge( $slugs, wp_list_pluck( $terms, 'slug' ) );
				}
			}
		}

		return $slugs;
	}

	/**
	 * Path of the current page, below the address of the site.
	 */
	private static function current_path(): string {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only compared.
		$path = rawurldecode( (string) strtok( $uri, '?' ) );
		$home = rtrim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		if ( '' !== $home && 0 === strpos( $path . '/', $home . '/' ) ) {
			$path = substr( $path, strlen( $home ) );
		}

		return '/' . ltrim( $path, '/' );
	}

	/**
	 * Whether a path matches a pattern. "*" stands for any text; a "/" at the end
	 * makes no difference.
	 *
	 * @param string $pattern Pattern from clean_path().
	 * @param string $path    Path.
	 */
	public static function is_path( string $pattern, string $path ): bool {
		$pattern = '*' === substr( $pattern, -1 ) ? $pattern : trailingslashit( $pattern );
		$regex   = str_replace( '\*', '.*', preg_quote( $pattern, '~' ) );

		return 1 === preg_match( '~^' . $regex . '$~isD', trailingslashit( $path ) );
	}

	/**
	 * Clean a pattern: only the path, also when a whole address was pasted.
	 *
	 * @param string $path Text from the user.
	 */
	public static function clean_path( string $path ): string {
		$path = (string) preg_replace( '~^https?://[^/]*~i', '', trim( $path ) );
		$path = wp_strip_all_tags( wp_check_invalid_utf8( rawurldecode( (string) preg_replace( '~[?#].*$~s', '', $path ) ) ), true );

		return (string) preg_replace( '~\*+~', '*', '/' . ltrim( $path, '/' ) );
	}
}
