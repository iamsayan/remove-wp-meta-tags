<?php
/**
 * Contract of the classes that add hooks.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf;

defined( 'ABSPATH' ) || exit;

/**
 * A part of the plugin that hooks into WordPress.
 */
interface Service {

	/**
	 * Add the hooks of this service.
	 */
	public function register(): void;
}
