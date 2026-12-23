<?php
/**
 * Every setting: its type, default and allowed values.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * The settings schema. Labels and help texts are in Layout.
 *
 * The keys and saved values are those of version 3.x, so settings survive the
 * update. Never rename them.
 *
 * @phpstan-type Field array{type: string, default: string, on?: string, off?: string, choices?: string[]}
 */
final class Schema {

	/**
	 * Name of the option that holds all settings.
	 */
	public const OPTION = 'rm_plugin_global_settings';

	/**
	 * Key inside the option with the hashes of approved PHP code. Not a setting:
	 * it is never read from a form or an import.
	 */
	public const PHP_HASHES = 'rm_php_approved';

	public const TOGGLE   = 'toggle';
	public const SELECT   = 'select';
	public const CODE     = 'code';
	public const CSS      = 'css';
	public const PRIORITY = 'priority';
	public const FILES    = 'files';
	public const ORIGINS  = 'origins';
	public const POLICY   = 'policy';

	/**
	 * All fields by option key.
	 *
	 * @return array<string, Field>
	 */
	public static function fields(): array {
		static $fields = null;
		if ( null !== $fields ) {
			return $fields;
		}

		$fields = array(
			// Header & Footer.
			'rm_custom_header_ta'              => self::field( self::CODE ),
			'rm_header_code_priority'          => self::field( self::PRIORITY, '10' ),
			'rm_custom_body_open_code'         => self::field( self::CODE ),
			'rm_custom_footer_ta'              => self::field( self::CODE ),
			'rm_footer_code_priority'          => self::field( self::PRIORITY, '10' ),
			'rm_amp_header_code'               => self::field( self::CODE ),
			'rm_amp_footer_code'               => self::field( self::CODE ),
			'rm_amp_css_code'                  => self::field( self::CSS ),

			// Head Cleanup.
			'rm_meta_generator_cb'             => self::toggle(),
			'rm_meta_wpmanifest_cb'            => self::toggle(),
			'rm_meta_feed_cb'                  => self::toggle(),
			'rm_disable_auto_dns_cb'           => self::toggle(),
			'rm_meta_rsd_cb'                   => self::toggle(),
			'rm_meta_short_links_cb'           => self::toggle(),
			'rm_posts_rel_link_wp_head_cb'     => self::toggle(),
			'rm_meta_viewport_cb'              => self::toggle(),

			// Features.
			'rm_meta_feed_disable_cb'          => self::toggle(),
			'rm_meta_xml_rpc_cb'               => self::toggle(),
			'rm_disable_wpjson_restapi_cb'     => self::toggle(),

			// Security.
			'rm_disable_user_enu_cb'           => self::toggle(),
			'rm_enable_no_sniff_cb'            => self::toggle(),
			'rm_enable_xss_cb'                 => self::toggle(),
			'rm_disable_powered_by_cb'         => self::toggle(),
			'rm_enable_xframe_cb'              => self::toggle(),
			'rm_enable_iframe_protec'          => self::select( array( 'SAMEORIGIN', 'DENY', 'ALLOW-FROM' ), 'SAMEORIGIN' ),
			'rm_enable_iframe_protec_allow'    => self::field( self::ORIGINS ),
			'rm_enable_hsts_cb'                => self::toggle(),
			'rm_enable_hsts_directive'         => self::select( array( 'default', 'default_preload', 'default_subdomains', 'default_subdomains_preload' ), 'default' ),
			'rm_hsts_expire_time'              => self::select( array( '2592000', '5184000', '7776000', '10368000', '12960000', '15552000', '31536000' ), '15552000' ),
			'rm_referrer_policy'               => self::select( array( 'none', 'strict-origin-when-cross-origin', 'strict-origin', 'same-origin', 'no-referrer' ), 'none' ),
			'rm_block_camera_cb'               => self::toggle(),
			'rm_block_location_cb'             => self::toggle(),
			'rm_block_payment_cb'              => self::toggle(),
			'rm_csp_mode'                      => self::select( array( 'none', 'report', 'enforce' ), 'none' ),
			'rm_csp_policy'                    => self::field( self::POLICY ),

			// Scripts & Styles.
			'rm_ver_remove_style_cb'           => self::toggle(),
			'rm_ver_remove_script_cb'          => self::toggle(),
			'rm_ver_remove_script_exclude_css' => self::field( self::FILES ),
			'rm_add_defer_script_cb'           => self::select( array( 'none', 'async', 'defer', 'both' ), 'none' ),
			'rm_add_defer_script_exclude'      => self::field( self::FILES ),
			'rm_jquery_migrate_cb'             => self::toggle(),
			'rm_disable_css_link'              => self::select( array( 'none', 'css_link', 'css_media', 'both' ), 'none' ),

			// Minify.
			'rm_enable_html_minify'            => self::toggle( 'enable', 'disable', false ),
			'rm_enable_js_minify'              => self::toggle( 'yes', 'no', true ),
			'rm_remove_html_js_css_comment'    => self::toggle( 'yes', 'no', true ),
			'rm_remove_xhtml_void'             => self::toggle( 'yes', 'no', true ),
			'rm_remove_relative_domain_url'    => self::toggle( 'yes', 'no', false ),
			'rm_remove_protocol_domain_url'    => self::toggle( 'yes', 'no', false ),
			'rm_enable_minify_liu'             => self::toggle( 'enable', 'disable', false ),
			'rm_remove_html_comments_cb'       => self::toggle(),

			// Advanced.
			'rm_allow_php_exec'                => self::toggle(),
			'rm_delete_data'                   => self::toggle(),
		);

		return $fields;
	}

	/**
	 * Keys of the fields that hold code printed on the site.
	 *
	 * @return string[]
	 */
	public static function code_keys(): array {
		return array_keys(
			array_filter(
				self::fields(),
				static fn( array $field ): bool => in_array( $field['type'], array( self::CODE, self::CSS ), true )
			)
		);
	}

	/**
	 * The default value of every setting.
	 *
	 * @return array<string, string>
	 */
	public static function defaults(): array {
		return array_map( static fn( array $field ): string => $field['default'], self::fields() );
	}

	/**
	 * A field with free input.
	 *
	 * @param string $type          One of the type constants.
	 * @param string $default_value Default value.
	 * @return Field
	 */
	private static function field( string $type, string $default_value = '' ): array {
		return array(
			'type'    => $type,
			'default' => $default_value,
		);
	}

	/**
	 * An on/off field. Without an "off" value, it is left out of the option when off.
	 *
	 * @param string $on      Saved value when on.
	 * @param string $off     Saved value when off.
	 * @param bool   $default_on Whether it is on by default.
	 * @return Field
	 */
	private static function toggle( string $on = '1', string $off = '', bool $default_on = false ): array {
		return array(
			'type'    => self::TOGGLE,
			'default' => $default_on ? $on : $off,
			'on'      => $on,
			'off'     => $off,
		);
	}

	/**
	 * A field with fixed choices.
	 *
	 * @param string[] $choices       Allowed values.
	 * @param string   $default_value Default value.
	 * @return Field
	 */
	private static function select( array $choices, string $default_value ): array {
		return array(
			'type'    => self::SELECT,
			'default' => $default_value,
			'choices' => $choices,
		);
	}
}
