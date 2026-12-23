<?php
/**
 * Plugin Name:       Easy Header Footer - Header & Footer Code, Code Snippets & Security Headers
 * Plugin URI:        https://wordpress.org/plugins/remove-wp-meta-tags/
 * Description:       Insert header, body and footer code such as Google Analytics or Meta Pixel. Clean up the head, add security headers, minify HTML and defer scripts.
 * Version:           4.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Sayan Datta
 * Author URI:        https://www.sayandatta.co.in
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       remove-wp-meta-tags
 * Domain Path:       /languages
 *
 * Easy Header Footer is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * Easy Header Footer is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Easy Header Footer. If not, see <https://www.gnu.org/licenses/>.
 *
 * @package EasyHeaderFooter
 */

defined( 'ABSPATH' ) || exit;

define( 'EHF_PLUGIN_VERSION', '4.0.0' );
define( 'EHF_PLUGIN_FILE', __FILE__ );
define( 'EHF_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'EHF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once EHF_PLUGIN_PATH . 'vendor/autoload.php';

register_activation_hook( __FILE__, array( \Ehf\Lifecycle::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( \Ehf\Lifecycle::class, 'deactivate' ) );

\Ehf\Plugin::instance()->boot();
