<?php
/**
 * The settings screen.
 *
 * Tabs with settings come from Admin\Layout; this file adds the header, the
 * previews, the Snippets, Tools and Help tabs and the sidebar.
 *
 * @package EasyHeaderFooter
 *
 * @var array{tabs: array<string, array{label: string, icon: string, sections: array<string, array{title: string, description: string, fields: array<string, array{label: string, help?: string, show_if?: string[], condition?: array{0: string, 1: string[]}}>}>}>, fields: \Ehf\Admin\Fields, options: \Ehf\Settings\Options, review: array<int, array{id: int, title: string, author: string, places: string[], php: string}>} $ehf Set by SettingsPage::render().
 */

use Ehf\Admin\Fields;
use Ehf\Admin\SafeModeActions;
use Ehf\Admin\SettingsPage;
use Ehf\Admin\SnippetsTab;
use Ehf\Admin\Tools;
use Ehf\Support\Docs;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

$ehf_nav = array();
foreach ( $ehf['tabs'] as $ehf_key => $ehf_tab ) {
	$ehf_nav[ $ehf_key ] = array( $ehf_tab['label'], $ehf_tab['icon'] );
	if ( 'code' === $ehf_key ) {
		$ehf_nav[ SnippetsTab::KEY ] = array( __( 'Snippets', 'remove-wp-meta-tags' ), 'shortcode' );
	}
}
$ehf_nav['tools'] = array( __( 'Tools', 'remove-wp-meta-tags' ), 'admin-tools' );
$ehf_nav['help']  = array( __( 'Help', 'remove-wp-meta-tags' ), 'editor-help' );

// The head of an example post: the setting that removes a line, and the line.
$ehf_site = untrailingslashit( home_url() );
$ehf_head = array(
	array( '', '<title>' . get_bloginfo( 'name' ) . '</title>' ),
	array( 'rm_meta_viewport_cb', '<meta name="viewport" content="width=device-width, initial-scale=1">' ),
	array( 'rm_disable_auto_dns_cb', '<link rel="dns-prefetch" href="//www.googletagmanager.com">' ),
	array( 'rm_meta_feed_cb', '<link rel="alternate" type="application/rss+xml" href="' . $ehf_site . '/feed/">' ),
	array( 'rm_meta_rsd_cb', '<link rel="EditURI" type="application/rsd+xml" href="' . $ehf_site . '/xmlrpc.php?rsd">' ),
	array( 'rm_meta_wpmanifest_cb', '<link rel="wlwmanifest" href="' . $ehf_site . '/wp-includes/wlwmanifest.xml">' ),
	array( 'rm_posts_rel_link_wp_head_cb', '<link rel="next" href="' . $ehf_site . '/next-post/">' ),
	array( 'rm_meta_generator_cb', '<meta name="generator" content="WordPress ' . get_bloginfo( 'version' ) . '">' ),
	array( '', '<link rel="canonical" href="' . $ehf_site . '/hello-world/">' ),
	array( 'rm_meta_short_links_cb', '<link rel="shortlink" href="' . $ehf_site . '/?p=1">' ),
);
?>

<div class="ehf-admin">
	<div class="ehf-header">
		<div class="ehf-header__bar">
			<div class="ehf-brand">
				<span class="ehf-brand__icon dashicons dashicons-editor-code" aria-hidden="true"></span>
				<span class="ehf-brand__name">Easy Header Footer</span>
				<span class="ehf-brand__version"><?php echo esc_html( EHF_PLUGIN_VERSION ); ?></span>
			</div>
			<div class="ehf-header__links">
				<a class="ehf-header__link" href="<?php echo esc_url( Docs::url() ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-book" aria-hidden="true"></span><?php esc_html_e( 'Documentation', 'remove-wp-meta-tags' ); ?></a>
				<a class="ehf-header__link" href="https://wordpress.org/support/plugin/remove-wp-meta-tags/" target="_blank" rel="noopener"><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e( 'Support', 'remove-wp-meta-tags' ); ?></a>
			</div>
		</div>
		<nav class="ehf-tabs hide-if-no-js" aria-label="<?php esc_attr_e( 'Settings sections', 'remove-wp-meta-tags' ); ?>">
			<?php foreach ( $ehf_nav as $ehf_key => $ehf_item ) : ?>
				<a href="#<?php echo esc_attr( $ehf_key ); ?>" class="ehf-tab" data-tab="<?php echo esc_attr( $ehf_key ); ?>"><span class="dashicons dashicons-<?php echo esc_attr( $ehf_item[1] ); ?>" aria-hidden="true"></span><?php echo esc_html( $ehf_item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>

	<div class="wrap ehf-wrap">
		<h1 class="screen-reader-text"><?php esc_html_e( 'Easy Header Footer Settings', 'remove-wp-meta-tags' ); ?></h1>
		<hr class="wp-header-end">

		<div class="ehf-layout">
			<div class="ehf-main">
				<form id="ehf-settings-form" method="post" action="options.php" autocomplete="off">
					<?php settings_fields( SettingsPage::GROUP ); ?>

					<?php foreach ( $ehf['tabs'] as $ehf_key => $ehf_tab ) : ?>
						<div class="ehf-panel" data-panel="<?php echo esc_attr( $ehf_key ); ?>">
							<?php if ( 'meta' === $ehf_key ) : ?>
								<section class="ehf-preview">
									<h2 class="ehf-preview__title"><?php esc_html_e( 'Your page head', 'remove-wp-meta-tags' ); ?></h2>
									<p class="ehf-preview__source"><?php esc_html_e( 'An example. Crossed-out lines are removed.', 'remove-wp-meta-tags' ); ?></p>
									<ol class="ehf-source">
										<?php foreach ( $ehf_head as $ehf_line ) : ?>
											<li
												<?php if ( '' !== $ehf_line[0] ) : ?>
													data-removed-by="<?php echo esc_attr( Fields::id( $ehf_line[0] ) ); ?>"
													<?php echo $ehf['options']->enabled( $ehf_line[0] ) ? 'class="is-removed"' : ''; ?>
												<?php endif; ?>
											><code><?php echo esc_html( $ehf_line[1] ); ?></code></li>
										<?php endforeach; ?>
									</ol>
								</section>
							<?php elseif ( 'security' === $ehf_key ) : ?>
								<section class="ehf-preview hide-if-no-js">
									<h2 class="ehf-preview__title"><?php esc_html_e( 'Headers your site sends', 'remove-wp-meta-tags' ); ?></h2>
									<p class="ehf-preview__source"><?php esc_html_e( 'Added by the settings below.', 'remove-wp-meta-tags' ); ?></p>
									<ol class="ehf-source" id="ehf-headers-preview" data-empty="<?php esc_attr_e( 'None yet. Turn on a header below.', 'remove-wp-meta-tags' ); ?>"></ol>
								</section>
							<?php endif; ?>

							<?php foreach ( $ehf_tab['sections'] as $ehf_section ) : ?>
								<section class="ehf-section">
									<div class="ehf-section__header">
										<h2 class="ehf-section__title"><?php echo esc_html( $ehf_section['title'] ); ?></h2>
										<p class="ehf-section__description"><?php echo esc_html( $ehf_section['description'] ); ?></p>
									</div>
									<div class="ehf-section__body">
										<?php
										foreach ( $ehf_section['fields'] as $ehf_field => $ehf_text ) {
											$ehf['fields']->row( $ehf_field, $ehf_text );
										}
										?>
									</div>
								</section>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>

					<div class="ehf-savebar">
						<p class="ehf-savebar__status" role="status" aria-live="polite"></p>
						<span class="ehf-savebar__hint hide-if-no-js">
							<?php
							/* translators: %s: keyboard shortcut, Ctrl+S or ⌘S. */
							printf( esc_html__( 'Press %s to save', 'remove-wp-meta-tags' ), '<kbd>Ctrl+S</kbd>' );
							?>
						</span>
						<?php submit_button( __( 'Save Changes', 'remove-wp-meta-tags' ), 'primary', 'ehf-save', false ); ?>
					</div>
				</form>

				<div class="ehf-panel" data-panel="<?php echo esc_attr( SnippetsTab::KEY ); ?>">
					<?php require __DIR__ . '/snippets.php'; ?>
				</div>

				<div class="ehf-panel" data-panel="tools">
					<section class="ehf-section">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Safe Mode', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'Is your site broken? Safe mode turns off your code and snippets, the content security policy, minification and the Scripts & Styles settings. Nothing is deleted.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ehf-section__body">
							<input type="hidden" name="action" value="ehf_safe_mode" />
							<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_safe_mode' ) ); ?>" />
							<div class="ehf-field">
								<div class="ehf-field__label"><span class="ehf-field__name"><?php echo SafeMode::is_on() ? esc_html__( 'Safe mode is on', 'remove-wp-meta-tags' ) : esc_html__( 'Safe mode is off', 'remove-wp-meta-tags' ); ?></span></div>
								<div class="ehf-field__control">
									<?php if ( SafeMode::is_forced() ) : ?>
										<p class="ehf-field__help"><?php esc_html_e( 'EHF_SAFE_MODE in wp-config.php turns it on. Remove that line to turn it off.', 'remove-wp-meta-tags' ); ?></p>
									<?php elseif ( SafeMode::is_on() ) : ?>
										<button type="submit" name="task" value="off" class="button button-primary"><?php esc_html_e( 'Turn Off Safe Mode', 'remove-wp-meta-tags' ); ?></button>
									<?php else : ?>
										<button type="submit" name="task" value="on" class="button"><?php esc_html_e( 'Turn On Safe Mode', 'remove-wp-meta-tags' ); ?></button>
									<?php endif; ?>
								</div>
							</div>
							<div class="ehf-field">
								<div class="ehf-field__label"><label for="ehf-rescue"><?php esc_html_e( 'Rescue Link', 'remove-wp-meta-tags' ); ?></label></div>
								<div class="ehf-field__control">
									<input type="text" class="ehf-input ehf-copy" id="ehf-rescue" value="<?php echo esc_attr( SafeModeActions::url() ); ?>" readonly aria-describedby="ehf-rescue-help" />
									<p class="ehf-field__help" id="ehf-rescue-help"><?php esc_html_e( 'Turns safe mode on without a login. Keep it somewhere safe outside this site: anyone who has it can turn your code off, but nothing else.', 'remove-wp-meta-tags' ); ?></p>
									<p><button type="submit" name="task" value="new-link" class="button"><?php esc_html_e( 'Make a New Link', 'remove-wp-meta-tags' ); ?></button></p>
								</div>
							</div>
						</form>
					</section>

					<section class="ehf-section">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Posts with Their Own Code', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'Pages and posts with code in their Easy Header Footer box. Check that you know all of it: older versions also let authors add code.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<div class="ehf-section__body ehf-section__body--padded">
							<?php if ( array() === $ehf['review'] ) : ?>
								<p><?php esc_html_e( 'No post has its own code.', 'remove-wp-meta-tags' ); ?></p>
							<?php else : ?>
								<div class="ehf-table">
									<table class="widefat striped">
										<thead>
											<tr>
												<th scope="col"><?php esc_html_e( 'Title', 'remove-wp-meta-tags' ); ?></th>
												<th scope="col"><?php esc_html_e( 'Author', 'remove-wp-meta-tags' ); ?></th>
												<th scope="col"><?php esc_html_e( 'Code in', 'remove-wp-meta-tags' ); ?></th>
												<th scope="col"><?php esc_html_e( 'PHP', 'remove-wp-meta-tags' ); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ( $ehf['review'] as $ehf_post ) : ?>
												<tr>
													<td><a href="<?php echo esc_url( (string) get_edit_post_link( $ehf_post['id'], 'raw' ) ); ?>"><?php echo esc_html( '' !== $ehf_post['title'] ? wp_strip_all_tags( $ehf_post['title'] ) : '#' . $ehf_post['id'] ); ?></a></td>
													<td><?php echo esc_html( $ehf_post['author'] ); ?></td>
													<td><?php echo esc_html( implode( ', ', $ehf_post['places'] ) ); ?></td>
													<td>
														<?php if ( 'approved' === $ehf_post['php'] ) : ?>
															<?php esc_html_e( 'Approved', 'remove-wp-meta-tags' ); ?>
														<?php elseif ( 'blocked' === $ehf_post['php'] ) : ?>
															<strong class="ehf-warning"><?php esc_html_e( 'Not approved', 'remove-wp-meta-tags' ); ?></strong>
														<?php else : ?>
															<?php esc_html_e( 'None', 'remove-wp-meta-tags' ); ?>
														<?php endif; ?>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
								<p class="ehf-field__help"><?php esc_html_e( 'PHP that is not approved does not run. To approve it, open the post, read the code, check the box below it and update the post. Only an administrator can do this.', 'remove-wp-meta-tags' ); ?></p>
								<?php if ( count( $ehf['review'] ) >= Tools::REVIEW_LIMIT ) : ?>
									<p class="ehf-field__help">
										<?php
										/* translators: %d: number of posts. */
										echo esc_html( sprintf( __( 'Only the %d posts changed last are listed.', 'remove-wp-meta-tags' ), Tools::REVIEW_LIMIT ) );
										?>
									</p>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</section>

					<section class="ehf-section">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Export Settings', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'Download the settings as a .json file, or copy them, to use them on another site. The file holds your snippets and your header and footer code, so keep it private if the code has keys in it.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ehf-section__body ehf-actions">
							<input type="hidden" name="action" value="ehf_export" />
							<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_export' ) ); ?>" />
							<?php submit_button( __( 'Export Settings', 'remove-wp-meta-tags' ), 'secondary', 'ehf-export', false ); ?>
							<button type="button" class="button hide-if-no-js" id="ehf-copy"><?php esc_html_e( 'Copy', 'remove-wp-meta-tags' ); ?></button>
							<span id="ehf-copy-status" role="status" aria-live="polite"></span>
						</form>
					</section>

					<section class="ehf-section">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Import Settings', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'Replace all settings and snippets with ones exported from this plugin. Import only files you trust: they can add code to your site.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ehf-section__body ehf-section__body--padded">
							<input type="hidden" name="action" value="ehf_import" />
							<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_import' ) ); ?>" />
							<p>
								<label for="ehf-import-file"><?php esc_html_e( 'Settings file (.json)', 'remove-wp-meta-tags' ); ?></label><br />
								<input type="file" id="ehf-import-file" name="import_file" accept=".json,application/json" />
							</p>
							<p>
								<label for="ehf-import-text"><?php esc_html_e( 'Or paste the copied settings', 'remove-wp-meta-tags' ); ?></label>
								<textarea id="ehf-import-text" name="settings" class="large-text code" rows="3" spellcheck="false"></textarea>
							</p>
							<?php submit_button( __( 'Import Settings', 'remove-wp-meta-tags' ), 'secondary', 'ehf-import', false ); ?>
						</form>
					</section>

					<section class="ehf-section ehf-section--danger">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Reset Settings', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'Delete all settings, with your snippets and site-wide code, and go back to the defaults. This cannot be undone. Code in single posts stays.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ehf-section__body ehf-actions" data-confirm="ehf-reset-dialog">
							<input type="hidden" name="action" value="ehf_reset" />
							<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_reset' ) ); ?>" />
							<?php submit_button( __( 'Reset All Settings', 'remove-wp-meta-tags' ), 'ehf-button-danger', 'ehf-reset', false ); ?>
						</form>
						<dialog id="ehf-reset-dialog" class="ehf-dialog" aria-labelledby="ehf-reset-title">
							<h2 id="ehf-reset-title"><?php esc_html_e( 'Reset all settings?', 'remove-wp-meta-tags' ); ?></h2>
							<p><?php esc_html_e( 'Your snippets and your site-wide header, body and footer code are deleted too. Export your settings first if you may need them.', 'remove-wp-meta-tags' ); ?></p>
							<form method="dialog" class="ehf-dialog__actions">
								<button class="button" value="cancel"><?php esc_html_e( 'Cancel', 'remove-wp-meta-tags' ); ?></button>
								<button class="button ehf-button-danger" value="confirm"><?php esc_html_e( 'Reset All Settings', 'remove-wp-meta-tags' ); ?></button>
							</form>
						</dialog>
					</section>
				</div>

				<div class="ehf-panel" data-panel="help">
					<section class="ehf-section">
						<div class="ehf-section__header">
							<h2 class="ehf-section__title"><?php esc_html_e( 'Frequently Asked Questions', 'remove-wp-meta-tags' ); ?></h2>
							<p class="ehf-section__description"><?php esc_html_e( 'The documentation has more answers and explains every setting.', 'remove-wp-meta-tags' ); ?></p>
						</div>
						<div class="ehf-section__body ehf-faq">
							<details>
								<summary><?php esc_html_e( 'I saved a setting but my site did not change.', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Clear the cache of your caching plugin, host or CDN. Then open the page in a private window and view its source.', 'remove-wp-meta-tags' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I add Google Analytics or a tracking pixel?', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Paste the whole code, with its <script> tags, in Header Code on the Header & Footer tab and save. Some services also give you a <noscript> part: put it in Body Code.', 'remove-wp-meta-tags' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I add code to one page only?', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Edit the page and use the Easy Header Footer box below the content. There you can also leave out the site-wide code. For several pages, add a snippet and choose the pages under Show On.', 'remove-wp-meta-tags' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'The Body Code does not show.', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Your theme does not call wp_body_open(). Ask its author to add it, or put the code in Footer Code.', 'remove-wp-meta-tags' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'A menu, slider or form stopped working.', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Turn on safe mode on the Tools tab to see if this plugin is the cause. If it is, on the Scripts & Styles tab, set Load Scripts to Normal and turn off Remove jQuery Migrate. If a form does not send, turn off Disable REST API for Visitors.', 'remove-wp-meta-tags' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Who can add code?', 'remove-wp-meta-tags' ); ?></summary>
								<p><?php esc_html_e( 'Administrators can add site-wide code. Administrators and editors can add code to single posts. On a multisite network, only super admins can add code.', 'remove-wp-meta-tags' ); ?></p>
							</details>
						</div>
					</section>
				</div>
			</div>

			<aside class="ehf-sidebar" aria-label="<?php esc_attr_e( 'Help and support', 'remove-wp-meta-tags' ); ?>">
				<div class="ehf-card">
					<h2 class="ehf-card__title"><?php esc_html_e( 'Documentation', 'remove-wp-meta-tags' ); ?></h2>
					<p><?php esc_html_e( 'Every feature and setting, explained step by step.', 'remove-wp-meta-tags' ); ?></p>
					<ul class="ehf-card__links">
						<li><a href="<?php echo esc_url( Docs::url( 'getting-started/quick-start.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Quick start', 'remove-wp-meta-tags' ); ?></a></li>
						<li><a href="<?php echo esc_url( Docs::url( 'settings/overview.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Settings reference', 'remove-wp-meta-tags' ); ?></a></li>
						<li><a href="<?php echo esc_url( Docs::url( 'help/faq.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FAQ', 'remove-wp-meta-tags' ); ?></a></li>
						<li><a href="<?php echo esc_url( Docs::url( 'help/troubleshooting.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Troubleshooting', 'remove-wp-meta-tags' ); ?></a></li>
					</ul>
				</div>

				<div class="ehf-card">
					<h2 class="ehf-card__title"><?php esc_html_e( 'Buy me a coffee!', 'remove-wp-meta-tags' ); ?></h2>
					<p><?php esc_html_e( 'This plugin is free. If it is useful to you, a donation supports its development. You can donate via PayPal.', 'remove-wp-meta-tags' ); ?></p>
					<div class="ehf-coffee">
						<label for="ehf-coffee-amount" class="screen-reader-text"><?php esc_html_e( 'Amount', 'remove-wp-meta-tags' ); ?></label>
						<select id="ehf-coffee-amount">
							<?php foreach ( range( 5, 15 ) as $ehf_amount ) : ?>
								<option value="<?php echo esc_attr( $ehf_amount . 'usd' ); ?>" <?php selected( 10, $ehf_amount ); ?>>$<?php echo esc_html( (string) $ehf_amount ); ?></option>
							<?php endforeach; ?>
							<option value=""><?php esc_html_e( 'Custom', 'remove-wp-meta-tags' ); ?></option>
						</select>
						<a class="button button-primary ehf-coffee__button" href="https://www.paypal.me/iamsayan/10usd" data-link="https://www.paypal.me/iamsayan/" target="_blank" rel="noopener"><?php esc_html_e( 'Buy me a coffee!', 'remove-wp-meta-tags' ); ?></a>
					</div>
				</div>

				<div class="ehf-card">
					<h2 class="ehf-card__title"><?php esc_html_e( 'Spread the word', 'remove-wp-meta-tags' ); ?></h2>
					<p><?php esc_html_e( 'A review or a share helps others find the plugin.', 'remove-wp-meta-tags' ); ?></p>
					<div class="ehf-share">
						<a class="button" href="https://wordpress.org/support/plugin/remove-wp-meta-tags/reviews/?filter=5#new-post" target="_blank" rel="noopener"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php esc_html_e( 'Rate 5 stars', 'remove-wp-meta-tags' ); ?></a>
						<a class="button ehf-share__icon" href="https://twitter.com/intent/tweet?text=Check%20out%20Easy%20Header%20Footer%2C%20a%20%23WordPress%20plugin%20that%20adds%20header%20and%20footer%20code%20and%20cleans%20up%20your%20pages.&amp;url=https%3A%2F%2Fwordpress.org%2Fplugins%2Fremove-wp-meta-tags%2F&amp;via=im_sayaan" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on X', 'remove-wp-meta-tags' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on X', 'remove-wp-meta-tags' ); ?></span></a>
						<a class="button ehf-share__icon" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fwordpress.org%2Fplugins%2Fremove-wp-meta-tags%2F" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on Facebook', 'remove-wp-meta-tags' ); ?>"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false"><path fill="currentColor" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.026 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.49 0-1.955.93-1.955 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on Facebook', 'remove-wp-meta-tags' ); ?></span></a>
					</div>
				</div>

				<div class="ehf-card">
					<h2 class="ehf-card__title"><?php esc_html_e( 'More plugins by the author', 'remove-wp-meta-tags' ); ?></h2>
					<ul class="ehf-card__links">
						<li><a href="https://wordpress.org/plugins/wp-last-modified-info/" target="_blank" rel="noopener">WP Last Modified Info</a></li>
						<li><a href="https://wordpress.org/plugins/wp-auto-republish/" target="_blank" rel="noopener">RevivePress</a></li>
						<li><a href="https://wordpress.org/plugins/simple-posts-ticker/" target="_blank" rel="noopener">Simple Posts Ticker</a></li>
						<li><a href="https://wordpress.org/plugins/migrate-wp-cron-to-action-scheduler/" target="_blank" rel="noopener">Advanced Cron Scheduler</a></li>
						<li><a href="https://wordpress.org/plugins/change-wp-page-permalinks/" target="_blank" rel="noopener">WP Page Permalink Extension</a></li>
					</ul>
				</div>

				<p class="ehf-credits">Developed with <span class="ehf-credits__heart">♥</span> by <a href="https://www.sayandatta.co.in" target="_blank" rel="noopener">Sayan Datta</a> · <a href="https://www.sayandatta.co.in/contact/" target="_blank" rel="noopener">Hire Me</a> · <a href="https://github.com/iamsayan/remove-wp-meta-tags" target="_blank" rel="noopener">GitHub</a> · <a href="https://translate.wordpress.org/projects/wp-plugins/remove-wp-meta-tags" target="_blank" rel="noopener">Translate</a></p>
			</aside>
		</div>
	</div>
</div>
