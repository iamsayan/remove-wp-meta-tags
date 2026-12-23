<?php
/**
 * Runs when the plugin is deleted.
 *
 * Settings, snippets and the code of posts are deleted only when "Delete Data on
 * Uninstall" is on.
 *
 * @package EasyHeaderFooter
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once __DIR__ . '/vendor/autoload.php';

/**
 * Delete the data of the current site.
 */
function ehf_uninstall_site(): void {
	$delete_all = ( new \Ehf\Settings\Options() )->enabled( 'rm_delete_data' );

	foreach ( \Ehf\Admin\Notices::option_names() as $name ) {
		delete_option( $name );
	}
	delete_option( \Ehf\Lifecycle::VERSION_OPTION );
	delete_option( \Ehf\Support\SafeMode::OPTION );
	delete_option( \Ehf\Support\SafeMode::KEY_OPTION );
	delete_transient( \Ehf\Lifecycle::WELCOME_TRANSIENT );

	if ( ! $delete_all ) {
		return;
	}

	delete_option( \Ehf\Settings\Schema::OPTION );
	delete_option( \Ehf\Snippets\Snippets::OPTION );
	foreach ( \Ehf\Support\PostCode::meta_keys() as $key ) {
		delete_post_meta_by_key( $key );
	}
}

if ( ! is_multisite() ) {
	ehf_uninstall_site();
	return;
}

$ehf_sites = get_sites(
	array(
		'fields' => 'ids',
		'number' => 0,
	)
);
foreach ( $ehf_sites as $ehf_site ) {
	switch_to_blog( (int) $ehf_site );
	ehf_uninstall_site();
	restore_current_blog();
}
