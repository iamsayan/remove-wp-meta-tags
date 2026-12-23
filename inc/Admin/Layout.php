<?php
/**
 * The settings screen: tabs, sections, labels and help texts.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Frontend\AmpCode;

defined( 'ABSPATH' ) || exit;

/**
 * Texts of the settings screen. Types, defaults and allowed values are in
 * Settings\Schema. Moving a field here never changes its option key.
 *
 * A field shows when one of the toggles in "show_if" is on, and when the field
 * in "condition" has one of the listed values.
 *
 * @phpstan-type FieldText array{label: string, help?: string, show_if?: string[], condition?: array{0: string, 1: string[]}}
 * @phpstan-type Section array{title: string, description: string, fields: array<string, FieldText>}
 * @phpstan-type Tab array{label: string, icon: string, sections: array<string, Section>}
 */
final class Layout {

	/**
	 * The tabs with settings.
	 *
	 * @return array<string, Tab>
	 */
	public static function tabs(): array {
		$tabs = array(
			'code'     => array(
				'label'    => __( 'Header & Footer', 'remove-wp-meta-tags' ),
				'icon'     => 'editor-code',
				'sections' => array(
					'site' => array(
						'title'       => __( 'Site-wide Code', 'remove-wp-meta-tags' ),
						'description' => __( 'Printed on every page of your site. Use it for analytics, tracking pixels, fonts, meta tags and custom CSS. To use PHP, see the Advanced tab.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_custom_header_ta'      => array(
								'label' => __( 'Header Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'Printed before </head>. Add tags such as <script>, <style> or <meta>.', 'remove-wp-meta-tags' ),
							),
							'rm_header_code_priority'  => array(
								'label' => __( 'Header Code Priority', 'remove-wp-meta-tags' ),
								'help'  => __( 'A lower number prints the code earlier in the header. Default: 10.', 'remove-wp-meta-tags' ),
							),
							'rm_custom_body_open_code' => array(
								'label' => __( 'Body Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'Printed right after <body>. Your theme must support it, as most current themes do.', 'remove-wp-meta-tags' ),
							),
							'rm_custom_footer_ta'      => array(
								'label' => __( 'Footer Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'Printed before </body>.', 'remove-wp-meta-tags' ),
							),
							'rm_footer_code_priority'  => array(
								'label' => __( 'Footer Code Priority', 'remove-wp-meta-tags' ),
								'help'  => __( 'A higher number prints the code later in the footer. Default: 10.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'amp'  => array(
						'title'       => __( 'AMP Code', 'remove-wp-meta-tags' ),
						'description' => __( 'Printed on the pages of the AMP plugin in its Reader mode.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_amp_header_code' => array(
								'label' => __( 'AMP Header Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'Printed before </head> on AMP pages.', 'remove-wp-meta-tags' ),
							),
							'rm_amp_footer_code' => array(
								'label' => __( 'AMP Footer Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'Printed before </body> on AMP pages.', 'remove-wp-meta-tags' ),
							),
							'rm_amp_css_code'    => array(
								'label' => __( 'AMP CSS', 'remove-wp-meta-tags' ),
								'help'  => __( 'CSS rules only, without a <style> tag.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
			'meta'     => array(
				'label'    => __( 'Head Cleanup', 'remove-wp-meta-tags' ),
				'icon'     => 'editor-removeformatting',
				'sections' => array(
					'tags'     => array(
						'title'       => __( 'Tags in the Page Head', 'remove-wp-meta-tags' ),
						'description' => __( 'Remove tags most sites do not need. Your visitors will not see a difference.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_meta_generator_cb'         => array(
								'label' => __( 'Remove Generator Tags', 'remove-wp-meta-tags' ),
								'help'  => __( 'They show the version of WordPress and of plugins such as WooCommerce, WPBakery, WPML and LayerSlider.', 'remove-wp-meta-tags' ),
							),
							'rm_meta_rsd_cb'               => array(
								'label' => __( 'Remove RSD Link', 'remove-wp-meta-tags' ),
								'help'  => __( 'Used by old blogging apps to find XML-RPC.', 'remove-wp-meta-tags' ),
							),
							'rm_meta_wpmanifest_cb'        => array(
								'label' => __( 'Remove Windows Live Writer Link', 'remove-wp-meta-tags' ),
								'help'  => __( 'For an editor that no longer exists. WordPress 6.3 and later do not add it.', 'remove-wp-meta-tags' ),
							),
							'rm_meta_short_links_cb'       => array(
								'label' => __( 'Remove Shortlink', 'remove-wp-meta-tags' ),
								'help'  => __( 'The ?p=123 address of each post, in the page and in its headers.', 'remove-wp-meta-tags' ),
							),
							'rm_meta_feed_cb'              => array(
								'label' => __( 'Remove Feed Links', 'remove-wp-meta-tags' ),
								'help'  => __( 'Readers no longer find your feeds by themselves, but the feeds still work. To turn them off, use the Features tab.', 'remove-wp-meta-tags' ),
							),
							'rm_disable_auto_dns_cb'       => array(
								'label' => __( 'Remove DNS Prefetch Hints', 'remove-wp-meta-tags' ),
								'help'  => __( 'They connect the browser to other sites early. Only the ones WordPress adds are removed.', 'remove-wp-meta-tags' ),
							),
							'rm_posts_rel_link_wp_head_cb' => array(
								'label' => __( 'Remove Previous and Next Links', 'remove-wp-meta-tags' ),
								'help'  => __( 'Links to the posts before and after the current one. WordPress 5.6 and later do not add them, but some themes do.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'viewport' => array(
						'title'       => __( 'Viewport Tag', 'remove-wp-meta-tags' ),
						'description' => __( 'This tag makes your site fit the screen of a phone. Leave it, unless your theme prints it twice.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_meta_viewport_cb' => array(
								'label' => __( 'Remove Viewport Tag', 'remove-wp-meta-tags' ),
								'help'  => __( 'Not recommended: phones then show the desktop layout. Add your own tag as Header Code.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
			'disable'  => array(
				'label'    => __( 'Features', 'remove-wp-meta-tags' ),
				'icon'     => 'admin-plugins',
				'sections' => array(
					'features' => array(
						'title'       => __( 'WordPress Features', 'remove-wp-meta-tags' ),
						'description' => __( 'Turn off what your site does not use.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_meta_feed_disable_cb'      => array(
								'label' => __( 'Disable Feeds', 'remove-wp-meta-tags' ),
								'help'  => __( 'All RSS and Atom addresses answer "404 Not Found". Podcasts and newsletter tools need feeds.', 'remove-wp-meta-tags' ),
							),
							'rm_meta_xml_rpc_cb'           => array(
								'label' => __( 'Disable XML-RPC', 'remove-wp-meta-tags' ),
								'help'  => __( 'Stops remote logins and pingbacks through xmlrpc.php. Jetpack and old mobile apps need it.', 'remove-wp-meta-tags' ),
							),
							'rm_disable_wpjson_restapi_cb' => array(
								'label' => __( 'Disable REST API for Visitors', 'remove-wp-meta-tags' ),
								'help'  => __( 'Only logged-in users can use it. Contact forms, shop carts and Jetpack often need it for visitors, so test your site after you turn this on.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
			'security' => array(
				'label'    => __( 'Security', 'remove-wp-meta-tags' ),
				'icon'     => 'shield',
				'sections' => array(
					'users'   => array(
						'title'       => __( 'Usernames', 'remove-wp-meta-tags' ),
						'description' => __( 'Attackers collect usernames before they guess passwords.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_disable_user_enu_cb' => array(
								'label' => __( 'Hide Usernames from Visitors', 'remove-wp-meta-tags' ),
								'help'  => __( 'Blocks ?author=1 addresses, the user list of the REST API and the user sitemap.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'headers' => array(
						'title'       => __( 'Security Headers', 'remove-wp-meta-tags' ),
						'description' => __( 'Instructions your site sends to browsers with each page. Caching plugins may need their cache cleared before you see a change.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_enable_no_sniff_cb'    => array(
								'label' => __( 'No-Sniff Header', 'remove-wp-meta-tags' ),
								'help'  => __( 'Stops browsers from guessing the type of a file. Safe for every site.', 'remove-wp-meta-tags' ),
							),
							'rm_enable_xframe_cb'      => array(
								'label' => __( 'Frame Protection', 'remove-wp-meta-tags' ),
								'help'  => __( 'Decides which sites can show your pages in a frame. Stops clickjacking.', 'remove-wp-meta-tags' ),
							),
							'rm_enable_iframe_protec'  => array(
								'label'   => __( 'Who Can Frame Your Site', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_xframe_cb' ),
							),
							'rm_enable_iframe_protec_allow' => array(
								'label'     => __( 'Allowed Sites', 'remove-wp-meta-tags' ),
								'help'      => __( 'Addresses separated by spaces, for example https://example.com. Your own site is always allowed.', 'remove-wp-meta-tags' ),
								'show_if'   => array( 'rm_enable_xframe_cb' ),
								'condition' => array( 'rm_enable_iframe_protec', array( 'ALLOW-FROM' ) ),
							),
							'rm_disable_powered_by_cb' => array(
								'label' => __( 'Remove X-Powered-By', 'remove-wp-meta-tags' ),
								'help'  => __( 'This header shows your PHP version.', 'remove-wp-meta-tags' ),
							),
							'rm_enable_xss_cb'         => array(
								'label' => __( 'XSS Protection Header', 'remove-wp-meta-tags' ),
								'help'  => __( 'Obsolete: current browsers ignore it. Turn it on only when a security scan asks for it.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'hsts'    => array(
						'title'       => __( 'HTTPS Only (HSTS)', 'remove-wp-meta-tags' ),
						'description' => __( 'Tells browsers to open your site only over HTTPS. If HTTPS stops working later, visitors are locked out until the period ends.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_enable_hsts_cb'        => array(
								'label' => __( 'HSTS Header', 'remove-wp-meta-tags' ),
								'help'  => __( 'Sent only on HTTPS pages. Turn it on when HTTPS works on your whole site.', 'remove-wp-meta-tags' ),
							),
							'rm_hsts_expire_time'      => array(
								'label'   => __( 'Period', 'remove-wp-meta-tags' ),
								'help'    => __( 'How long browsers remember it. Start with one month.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_hsts_cb' ),
							),
							'rm_enable_hsts_directive' => array(
								'label'   => __( 'Options', 'remove-wp-meta-tags' ),
								'help'    => __( 'Preload lists need subdomains, preload and a period of 12 months.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_hsts_cb' ),
							),
						),
					),
					'privacy' => array(
						'title'       => __( 'Privacy and Permissions', 'remove-wp-meta-tags' ),
						'description' => __( 'What other sites learn from links on yours, and what pages and embeds may ask your visitors for.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_referrer_policy'   => array(
								'label' => __( 'Referrer Policy', 'remove-wp-meta-tags' ),
								'help'  => __( 'How much of the address of your page a browser sends to the sites you link to.', 'remove-wp-meta-tags' ),
							),
							'rm_block_camera_cb'   => array(
								'label' => __( 'Block Camera and Microphone', 'remove-wp-meta-tags' ),
								'help'  => __( 'Not for sites with video calls or voice recording.', 'remove-wp-meta-tags' ),
							),
							'rm_block_location_cb' => array(
								'label' => __( 'Block Location', 'remove-wp-meta-tags' ),
								'help'  => __( 'Not for sites with a store finder that asks where the visitor is.', 'remove-wp-meta-tags' ),
							),
							'rm_block_payment_cb'  => array(
								'label' => __( 'Block Payment Requests and USB', 'remove-wp-meta-tags' ),
								'help'  => __( 'Not for shops: Apple Pay and Google Pay need payment requests.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'csp'     => array(
						'title'       => __( 'Content Security Policy', 'remove-wp-meta-tags' ),
						'description' => __( 'A list of the places your pages may load scripts, styles and other files from. For advanced users: a wrong list breaks the site.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_csp_mode'   => array(
								'label' => __( 'Policy', 'remove-wp-meta-tags' ),
								'help'  => __( 'Start with a test: the browser console then lists what the policy would block, and nothing is blocked.', 'remove-wp-meta-tags' ),
							),
							'rm_csp_policy' => array(
								'label'     => __( 'Rules', 'remove-wp-meta-tags' ),
								'help'      => __( 'For example: default-src \'self\' https: data:; script-src \'self\' \'unsafe-inline\' https:; object-src \'none\'. Code you add on the other tabs needs its sites in this list, too.', 'remove-wp-meta-tags' ),
								'condition' => array( 'rm_csp_mode', array( 'report', 'enforce' ) ),
							),
						),
					),
				),
			),
			'script'   => array(
				'label'    => __( 'Scripts & Styles', 'remove-wp-meta-tags' ),
				'icon'     => 'media-code',
				'sections' => array(
					'versions'    => array(
						'title'       => __( 'File Versions', 'remove-wp-meta-tags' ),
						'description' => __( 'WordPress adds ?ver= to the address of scripts and stylesheets. Without it, visitors may keep an old file after an update until their browser cache ends.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_ver_remove_style_cb'  => array(
								'label' => __( 'Remove Version from Stylesheets', 'remove-wp-meta-tags' ),
							),
							'rm_ver_remove_script_cb' => array(
								'label' => __( 'Remove Version from Scripts', 'remove-wp-meta-tags' ),
							),
							'rm_ver_remove_script_exclude_css' => array(
								'label'   => __( 'Files to Skip', 'remove-wp-meta-tags' ),
								'help'    => __( 'File names separated by commas, for example style.css, main.js. Their version stays.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_ver_remove_style_cb', 'rm_ver_remove_script_cb' ),
							),
						),
					),
					'loading'     => array(
						'title'       => __( 'Script Loading', 'remove-wp-meta-tags' ),
						'description' => __( 'Let the page appear before scripts are loaded.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_add_defer_script_cb'      => array(
								'label' => __( 'Load Scripts', 'remove-wp-meta-tags' ),
								'help'  => __( 'Defer keeps the order of scripts and is the safer choice. Async does not, and can break scripts that need jQuery.', 'remove-wp-meta-tags' ),
							),
							'rm_add_defer_script_exclude' => array(
								'label'     => __( 'Scripts to Skip', 'remove-wp-meta-tags' ),
								'help'      => __( 'File names or script handles separated by commas, for example jquery.min.js. They load as usual.', 'remove-wp-meta-tags' ),
								'condition' => array( 'rm_add_defer_script_cb', array( 'defer', 'async', 'both' ) ),
							),
						),
					),
					'jquery'      => array(
						'title'       => __( 'jQuery Migrate', 'remove-wp-meta-tags' ),
						'description' => __( 'WordPress loads this script for themes and plugins made for old versions of jQuery.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_jquery_migrate_cb' => array(
								'label' => __( 'Remove jQuery Migrate', 'remove-wp-meta-tags' ),
								'help'  => __( 'If a slider, menu or form stops working, turn this off.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'stylesheets' => array(
						'title'       => __( 'Stylesheet Tags', 'remove-wp-meta-tags' ),
						'description' => __( 'The <link> tags WordPress prints for stylesheets.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_disable_css_link' => array(
								'label' => __( 'Clean Up Stylesheet Tags', 'remove-wp-meta-tags' ),
								'help'  => __( 'Removes attributes browsers do not need. Only media="all" is removed; other media values change the design.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
			'minify'   => array(
				'label'    => __( 'Minify', 'remove-wp-meta-tags' ),
				'icon'     => 'editor-contract',
				'sections' => array(
					'minify'    => array(
						'title'       => __( 'HTML Minification', 'remove-wp-meta-tags' ),
						'description' => __( 'Makes pages smaller by removing spaces and comments. If you use a caching plugin that minifies HTML, use only one of the two.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_enable_html_minify' => array(
								'label' => __( 'Minify HTML', 'remove-wp-meta-tags' ),
								'help'  => __( 'Also minifies the CSS inside the page.', 'remove-wp-meta-tags' ),
							),
							'rm_enable_minify_liu'  => array(
								'label'   => __( 'Minify for Logged-in Users', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
							'rm_enable_js_minify'   => array(
								'label'   => __( 'Minify Inline JavaScript', 'remove-wp-meta-tags' ),
								'help'    => __( 'Scripts inside the page. Script files do not change.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
							'rm_remove_html_js_css_comment' => array(
								'label'   => __( 'Remove Comments', 'remove-wp-meta-tags' ),
								'help'    => __( 'From the HTML and from the CSS and JavaScript inside the page. Conditional comments and license comments (/*!) stay.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
							'rm_remove_xhtml_void'  => array(
								'label'   => __( 'Remove Closing Slashes', 'remove-wp-meta-tags' ),
								'help'    => __( 'Writes <br /> as <br>.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
						),
					),
					'addresses' => array(
						'title'       => __( 'Addresses in the Page', 'remove-wp-meta-tags' ),
						'description' => __( 'Changes to the links and files of the minified page.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_remove_relative_domain_url' => array(
								'label'   => __( 'Shorten Internal Links', 'remove-wp-meta-tags' ),
								'help'    => __( 'Writes https://your-site.com/page/ as /page/. Canonical and social media tags keep the full address.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
							'rm_remove_protocol_domain_url' => array(
								'label'   => __( 'Load http:// Files over HTTPS', 'remove-wp-meta-tags' ),
								'help'    => __( 'Removes "http:" from images, scripts and stylesheets, which fixes mixed content warnings. Links do not change.', 'remove-wp-meta-tags' ),
								'show_if' => array( 'rm_enable_html_minify' ),
							),
						),
					),
					'comments'  => array(
						'title'       => __( 'HTML Comments', 'remove-wp-meta-tags' ),
						'description' => __( 'For sites that do not minify HTML. When Minify HTML is on, Remove Comments above does the same and more.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_remove_html_comments_cb' => array(
								'label' => __( 'Remove HTML Comments', 'remove-wp-meta-tags' ),
								'help'  => __( 'Removes the comments plugins and themes add to the page. Conditional comments stay.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
			'advanced' => array(
				'label'    => __( 'Advanced', 'remove-wp-meta-tags' ),
				'icon'     => 'admin-generic',
				'sections' => array(
					'php'  => array(
						'title'       => __( 'PHP in Code', 'remove-wp-meta-tags' ),
						'description' => __( 'For developers. Lets the code of the Header & Footer tab, and of single posts, contain PHP.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_allow_php_exec' => array(
								'label' => __( 'Run PHP Code', 'remove-wp-meta-tags' ),
								'help'  => __( 'PHP between <?php and ?> runs on every page view. Only code saved by an administrator runs. While this is off, PHP is removed from the page.', 'remove-wp-meta-tags' ),
							),
						),
					),
					'data' => array(
						'title'       => __( 'Plugin Data', 'remove-wp-meta-tags' ),
						'description' => __( 'What happens to your data when you delete this plugin.', 'remove-wp-meta-tags' ),
						'fields'      => array(
							'rm_delete_data' => array(
								'label' => __( 'Delete Data on Uninstall', 'remove-wp-meta-tags' ),
								'help'  => __( 'Deletes all settings and the code of single posts when you delete the plugin. Leave it off to keep them.', 'remove-wp-meta-tags' ),
							),
						),
					),
				),
			),
		);

		if ( ! AmpCode::is_available() ) {
			unset( $tabs['code']['sections']['amp'] );
		}

		return $tabs;
	}

	/**
	 * Labels of the choices of a select field.
	 *
	 * @param string $key Option key.
	 * @return array<int|string, string>
	 */
	public static function choices( string $key ): array {
		$choices = array(
			'rm_enable_iframe_protec'  => array(
				'SAMEORIGIN' => __( 'Only my own site', 'remove-wp-meta-tags' ),
				'DENY'       => __( 'Nobody', 'remove-wp-meta-tags' ),
				'ALLOW-FROM' => __( 'My site and the sites below', 'remove-wp-meta-tags' ),
			),
			'rm_enable_hsts_directive' => array(
				'default'                    => __( 'This domain only', 'remove-wp-meta-tags' ),
				'default_preload'            => __( 'This domain, with preload', 'remove-wp-meta-tags' ),
				'default_subdomains'         => __( 'Include subdomains', 'remove-wp-meta-tags' ),
				'default_subdomains_preload' => __( 'Include subdomains, with preload', 'remove-wp-meta-tags' ),
			),
			'rm_hsts_expire_time'      => array(
				'2592000'  => __( '1 month', 'remove-wp-meta-tags' ),
				'5184000'  => __( '2 months', 'remove-wp-meta-tags' ),
				'7776000'  => __( '3 months', 'remove-wp-meta-tags' ),
				'10368000' => __( '4 months', 'remove-wp-meta-tags' ),
				'12960000' => __( '5 months', 'remove-wp-meta-tags' ),
				'15552000' => __( '6 months', 'remove-wp-meta-tags' ),
				'31536000' => __( '12 months', 'remove-wp-meta-tags' ),
			),
			'rm_referrer_policy'       => array(
				'none'                            => __( 'Do not send this header', 'remove-wp-meta-tags' ),
				'strict-origin-when-cross-origin' => __( 'Only the domain to other sites', 'remove-wp-meta-tags' ),
				'strict-origin'                   => __( 'Only the domain, also on your own site', 'remove-wp-meta-tags' ),
				'same-origin'                     => __( 'Nothing to other sites', 'remove-wp-meta-tags' ),
				'no-referrer'                     => __( 'Nothing at all', 'remove-wp-meta-tags' ),
			),
			'rm_csp_mode'              => array(
				'none'    => __( 'Off', 'remove-wp-meta-tags' ),
				'report'  => __( 'Test only', 'remove-wp-meta-tags' ),
				'enforce' => __( 'Block what is not in the rules', 'remove-wp-meta-tags' ),
			),
			'rm_add_defer_script_cb'   => array(
				'none'  => __( 'Normal', 'remove-wp-meta-tags' ),
				'defer' => __( 'Defer', 'remove-wp-meta-tags' ),
				'async' => __( 'Async', 'remove-wp-meta-tags' ),
				'both'  => __( 'Async and defer', 'remove-wp-meta-tags' ),
			),
			'rm_disable_css_link'      => array(
				'none'      => __( 'Keep all attributes', 'remove-wp-meta-tags' ),
				'css_link'  => __( 'Remove id', 'remove-wp-meta-tags' ),
				'css_media' => __( 'Remove media', 'remove-wp-meta-tags' ),
				'both'      => __( 'Remove id and media', 'remove-wp-meta-tags' ),
			),
		);

		// PHP turns numeric keys (the HSTS periods) into integers.
		return $choices[ $key ] ?? array();
	}
}
