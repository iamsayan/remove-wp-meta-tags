<?php
/**
 * Links to the documentation.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Support;

defined( 'ABSPATH' ) || exit;

/**
 * The only place with the address of the documentation.
 */
final class Docs {

	private const BASE = 'https://github.com/iamsayan/remove-wp-meta-tags/blob/master/docs/';

	/**
	 * Address of a page.
	 *
	 * @param string $page Page inside docs/, for example 'help/faq.md'.
	 */
	public static function url( string $page = 'README.md' ): string {
		return self::BASE . $page;
	}
}
