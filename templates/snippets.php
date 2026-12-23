<?php
/**
 * The Snippets tab of the settings screen: the list, or the form of one snippet.
 *
 * @package EasyHeaderFooter
 *
 * @var array{options: \Ehf\Settings\Options} $ehf Set by SettingsPage::render().
 */

use Ehf\Admin\SnippetsTab;
use Ehf\Snippets\Snippets;
use Ehf\Support\Permissions;
use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

$ehf_open   = SnippetsTab::open();
$ehf_action = admin_url( 'admin-post.php' );

if ( null === $ehf_open ) :
	$ehf_snippets = Snippets::all();
	$ehf_can_edit = SnippetsTab::can_edit();
	?>
	<section class="ehf-section">
		<div class="ehf-section__header ehf-section__header--action">
			<div>
				<h2 class="ehf-section__title"><?php esc_html_e( 'Snippets', 'remove-wp-meta-tags' ); ?></h2>
				<p class="ehf-section__description"><?php esc_html_e( 'Keep each code apart, with its own name and switch, and choose the pages it shows on.', 'remove-wp-meta-tags' ); ?></p>
			</div>
			<?php if ( $ehf_can_edit ) : ?>
				<a class="button button-primary" href="<?php echo esc_url( SnippetsTab::url( 'new' ) ); ?>"><?php esc_html_e( 'Add Snippet', 'remove-wp-meta-tags' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="ehf-section__body">
			<?php if ( ! $ehf_can_edit ) : ?>
				<p class="ehf-field__note"><?php esc_html_e( 'You cannot change snippets. Your user account is not allowed to add unfiltered HTML.', 'remove-wp-meta-tags' ); ?></p>
			<?php endif; ?>
			<?php if ( array() === $ehf_snippets ) : ?>
				<p class="ehf-snippets__empty"><?php esc_html_e( 'No snippets yet. Add one for each service, for example "Google Analytics" on every page and "Purchase pixel" only after an order.', 'remove-wp-meta-tags' ); ?></p>
			<?php else : ?>
				<ul class="ehf-snippets">
					<?php foreach ( $ehf_snippets as $ehf_id => $ehf_snippet ) : ?>
						<li class="ehf-snippets__item">
							<form method="post" action="<?php echo esc_url( $ehf_action ); ?>">
								<input type="hidden" name="action" value="ehf_snippet_switch" />
								<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_snippet_switch' ) ); ?>" />
								<input type="hidden" name="id" value="<?php echo esc_attr( $ehf_id ); ?>" />
								<input type="hidden" name="active" value="<?php echo $ehf_snippet['active'] ? '' : '1'; ?>" />
								<button type="submit" class="ehf-switch" role="switch" aria-checked="<?php echo $ehf_snippet['active'] ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( SnippetsTab::name( $ehf_snippet ) ); ?>" <?php disabled( ! $ehf_can_edit ); ?>><span class="ehf-toggle__track" aria-hidden="true"></span></button>
							</form>
							<div class="ehf-snippets__text">
								<?php if ( $ehf_can_edit ) : ?>
									<a class="ehf-snippets__name" href="<?php echo esc_url( SnippetsTab::url( $ehf_id ) ); ?>"><?php echo esc_html( SnippetsTab::name( $ehf_snippet ) ); ?></a>
								<?php else : ?>
									<span class="ehf-snippets__name"><?php echo esc_html( SnippetsTab::name( $ehf_snippet ) ); ?></span>
								<?php endif; ?>
								<p class="ehf-snippets__summary"><?php echo esc_html( SnippetsTab::summary( $ehf_snippet ) ); ?></p>
								<?php if ( Snippets::needs_approval( $ehf_snippet ) ) : ?>
									<p class="ehf-field__note"><?php esc_html_e( 'Its PHP is not approved, so it does not run. Open the snippet to approve it.', 'remove-wp-meta-tags' ); ?></p>
								<?php elseif ( PhpRunner::contains_php( $ehf_snippet['code'] ) && ! $ehf['options']->enabled( 'rm_allow_php_exec' ) ) : ?>
									<p class="ehf-field__note"><?php esc_html_e( 'Its PHP does not run: Run PHP Code on the Advanced tab is off.', 'remove-wp-meta-tags' ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return;
endif;

$ehf_is_new  = '' === $ehf_open['id'];
$ehf_selects = array(
	'where'    => array( __( 'Show On', 'remove-wp-meta-tags' ), SnippetsTab::wheres(), '' ),
	'visitors' => array( __( 'Show To', 'remove-wp-meta-tags' ), SnippetsTab::visitors(), '' ),
	'device'   => array( __( 'Devices', 'remove-wp-meta-tags' ), SnippetsTab::devices(), __( 'If you use a page cache, choose this only when it keeps separate pages for phones.', 'remove-wp-meta-tags' ) ),
);
$ehf_lists   = array(
	'ids'   => array( __( 'Post IDs', 'remove-wp-meta-tags' ), implode( ', ', $ehf_open['ids'] ), __( 'IDs of posts or pages, separated by commas. The ID is in the address of the edit screen: post=123.', 'remove-wp-meta-tags' ) ),
	'terms' => array( __( 'Categories and Tags', 'remove-wp-meta-tags' ), implode( ', ', array_map( 'urldecode', $ehf_open['terms'] ) ), __( 'Slugs, separated by commas, for example news, summer-sale. Covers their archives and all posts in them.', 'remove-wp-meta-tags' ) ),
);
?>
<form method="post" action="<?php echo esc_url( $ehf_action ); ?>" id="ehf-snippet-form" autocomplete="off">
	<input type="hidden" name="action" value="ehf_snippet_save" />
	<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_snippet_save' ) ); ?>" />
	<input type="hidden" name="id" value="<?php echo esc_attr( $ehf_open['id'] ); ?>" />

	<p class="ehf-back"><a href="<?php echo esc_url( SnippetsTab::url() ); ?>">&larr; <?php esc_html_e( 'All snippets', 'remove-wp-meta-tags' ); ?></a></p>

	<section class="ehf-section">
		<div class="ehf-section__header">
			<h2 class="ehf-section__title"><?php echo $ehf_is_new ? esc_html__( 'Add Snippet', 'remove-wp-meta-tags' ) : esc_html__( 'Edit Snippet', 'remove-wp-meta-tags' ); ?></h2>
		</div>
		<div class="ehf-section__body">
			<div class="ehf-field">
				<div class="ehf-field__label"><label for="ehf-snippet-name"><?php esc_html_e( 'Name', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<input type="text" class="ehf-input" id="ehf-snippet-name" name="snippet[name]" value="<?php echo esc_attr( $ehf_open['name'] ); ?>" aria-describedby="ehf-snippet-name-help" />
					<p class="ehf-field__help" id="ehf-snippet-name-help"><?php esc_html_e( 'Only you see it, in the list of snippets.', 'remove-wp-meta-tags' ); ?></p>
				</div>
			</div>
			<div class="ehf-field ehf-field--toggle">
				<div class="ehf-field__label"><label for="ehf-snippet-active"><?php esc_html_e( 'Active', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<span class="ehf-toggle">
						<input type="checkbox" role="switch" class="ehf-toggle__input" id="ehf-snippet-active" name="snippet[active]" value="1" <?php checked( $ehf_open['active'] ); ?> />
						<span class="ehf-toggle__track" aria-hidden="true"></span>
					</span>
				</div>
			</div>
			<div class="ehf-field">
				<div class="ehf-field__label"><label for="ehf-snippet-code"><?php esc_html_e( 'Code', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<textarea class="ehf-input ehf-code" id="ehf-snippet-code" name="snippet[code]" rows="10" spellcheck="false" data-mode="html" aria-describedby="ehf-snippet-code-help"><?php echo "\n" . esc_textarea( $ehf_open['code'] ); ?></textarea>
					<p class="ehf-field__help" id="ehf-snippet-code-help"><?php esc_html_e( 'HTML with its tags, such as <script>, <style> or <meta>. To use PHP, see the Advanced tab.', 'remove-wp-meta-tags' ); ?></p>
					<?php if ( Snippets::needs_approval( $ehf_open ) ) : ?>
						<p class="ehf-field__note"><?php esc_html_e( 'This code contains PHP that is not approved, so it does not run.', 'remove-wp-meta-tags' ); ?></p>
						<?php if ( Permissions::run_php() ) : ?>
							<p><label><input type="checkbox" name="ehf_approve_php" value="1" /> <?php esc_html_e( 'I have read the code. Let its PHP run.', 'remove-wp-meta-tags' ); ?></label></p>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="ehf-field">
				<div class="ehf-field__label"><label for="ehf-snippet-place"><?php esc_html_e( 'Place', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<select class="ehf-input" id="ehf-snippet-place" name="snippet[place]">
						<option value="<?php echo esc_attr( PostCode::HEADER ); ?>" <?php selected( $ehf_open['place'], PostCode::HEADER ); ?>><?php esc_html_e( 'Header, before </head>', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( PostCode::BODY ); ?>" <?php selected( $ehf_open['place'], PostCode::BODY ); ?>><?php esc_html_e( 'Body, right after <body>', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( PostCode::FOOTER ); ?>" <?php selected( $ehf_open['place'], PostCode::FOOTER ); ?>><?php esc_html_e( 'Footer, before </body>', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( Snippets::BEFORE_CONTENT ); ?>" <?php selected( $ehf_open['place'], Snippets::BEFORE_CONTENT ); ?>><?php esc_html_e( 'Before the content of a post or page', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( Snippets::AFTER_CONTENT ); ?>" <?php selected( $ehf_open['place'], Snippets::AFTER_CONTENT ); ?>><?php esc_html_e( 'After the content of a post or page', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( Snippets::IN_CONTENT ); ?>" <?php selected( $ehf_open['place'], Snippets::IN_CONTENT ); ?>><?php esc_html_e( 'In the content, after a paragraph', 'remove-wp-meta-tags' ); ?></option>
						<option value="<?php echo esc_attr( Snippets::SHORTCODE ); ?>" <?php selected( $ehf_open['place'], Snippets::SHORTCODE ); ?>><?php esc_html_e( 'Where I put its shortcode', 'remove-wp-meta-tags' ); ?></option>
					</select>
				</div>
			</div>
			<div class="ehf-field" data-condition="ehf-snippet-place" data-values="<?php echo esc_attr( Snippets::IN_CONTENT ); ?>">
				<div class="ehf-field__label"><label for="ehf-snippet-paragraph"><?php esc_html_e( 'After Paragraph', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<input type="number" class="ehf-input ehf-input--small" id="ehf-snippet-paragraph" name="snippet[paragraph]" value="<?php echo esc_attr( (string) $ehf_open['paragraph'] ); ?>" min="1" max="999" step="1" aria-describedby="ehf-snippet-paragraph-help" />
					<p class="ehf-field__help" id="ehf-snippet-paragraph-help"><?php esc_html_e( 'Posts with fewer paragraphs do not show the snippet. Paragraphs in quotes, lists and tables do not count.', 'remove-wp-meta-tags' ); ?></p>
				</div>
			</div>
			<div class="ehf-field" data-condition="ehf-snippet-place" data-values="<?php echo esc_attr( Snippets::SHORTCODE ); ?>">
				<div class="ehf-field__label"><label for="ehf-snippet-shortcode"><?php esc_html_e( 'Shortcode', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<?php if ( $ehf_is_new ) : ?>
						<p class="ehf-field__help" id="ehf-snippet-shortcode"><?php esc_html_e( 'Save the snippet first. The list then shows its shortcode.', 'remove-wp-meta-tags' ); ?></p>
					<?php else : ?>
						<input type="text" class="ehf-input ehf-copy" id="ehf-snippet-shortcode" value="<?php echo esc_attr( SnippetsTab::shortcode( $ehf_open['id'] ) ); ?>" readonly aria-describedby="ehf-snippet-shortcode-help" />
						<p class="ehf-field__help" id="ehf-snippet-shortcode-help"><?php esc_html_e( 'Paste it in a post, page or widget. The rules below still apply.', 'remove-wp-meta-tags' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="ehf-field" data-condition="ehf-snippet-place" data-values="<?php echo esc_attr( implode( ' ', array_diff( Snippets::places(), array( Snippets::SHORTCODE ) ) ) ); ?>">
				<div class="ehf-field__label"><label for="ehf-snippet-priority"><?php esc_html_e( 'Priority', 'remove-wp-meta-tags' ); ?></label></div>
				<div class="ehf-field__control">
					<input type="number" class="ehf-input ehf-input--small" id="ehf-snippet-priority" name="snippet[priority]" value="<?php echo esc_attr( (string) $ehf_open['priority'] ); ?>" min="0" max="99999" step="1" aria-describedby="ehf-snippet-priority-help" />
					<p class="ehf-field__help" id="ehf-snippet-priority-help"><?php esc_html_e( 'A lower number prints the code earlier. Default: 10.', 'remove-wp-meta-tags' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="ehf-section">
		<div class="ehf-section__header">
			<h2 class="ehf-section__title"><?php esc_html_e( 'Where It Shows', 'remove-wp-meta-tags' ); ?></h2>
			<p class="ehf-section__description"><?php esc_html_e( 'If you name pages in several ways, a page only has to match one of them.', 'remove-wp-meta-tags' ); ?></p>
		</div>
		<div class="ehf-section__body">
			<?php foreach ( $ehf_selects as $ehf_key => list( $ehf_label, $ehf_choices, $ehf_help ) ) : ?>
				<div class="ehf-field">
					<div class="ehf-field__label"><label for="ehf-snippet-<?php echo esc_attr( $ehf_key ); ?>"><?php echo esc_html( $ehf_label ); ?></label></div>
					<div class="ehf-field__control">
						<select class="ehf-input" id="ehf-snippet-<?php echo esc_attr( $ehf_key ); ?>" name="snippet[<?php echo esc_attr( $ehf_key ); ?>]" <?php echo '' !== $ehf_help ? 'aria-describedby="ehf-snippet-' . esc_attr( $ehf_key ) . '-help"' : ''; ?>>
							<?php foreach ( $ehf_choices as $ehf_value => $ehf_text ) : ?>
								<option value="<?php echo esc_attr( $ehf_value ); ?>" <?php selected( $ehf_open[ $ehf_key ], $ehf_value ); ?>><?php echo esc_html( $ehf_text ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php if ( '' !== $ehf_help ) : ?>
							<p class="ehf-field__help" id="ehf-snippet-<?php echo esc_attr( $ehf_key ); ?>-help"><?php echo esc_html( $ehf_help ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<?php
				if ( 'where' !== $ehf_key ) {
					continue;
				}
				?>
				<div class="ehf-field" data-condition="ehf-snippet-where" data-values="only except" role="group" aria-labelledby="ehf-snippet-kinds">
					<div class="ehf-field__label"><span class="ehf-field__name" id="ehf-snippet-kinds"><?php esc_html_e( 'Kinds of Pages', 'remove-wp-meta-tags' ); ?></span></div>
					<div class="ehf-field__control ehf-checks">
						<?php foreach ( SnippetsTab::kinds( $ehf_open['kinds'] ) as $ehf_value => $ehf_text ) : ?>
							<label><input type="checkbox" name="snippet[kinds][]" value="<?php echo esc_attr( (string) $ehf_value ); ?>" <?php checked( in_array( (string) $ehf_value, $ehf_open['kinds'], true ) ); ?> /> <?php echo esc_html( $ehf_text ); ?></label>
						<?php endforeach; ?>
					</div>
				</div>
				<?php foreach ( $ehf_lists as $ehf_list => list( $ehf_label, $ehf_value, $ehf_text ) ) : ?>
					<div class="ehf-field" data-condition="ehf-snippet-where" data-values="only except">
						<div class="ehf-field__label"><label for="ehf-snippet-<?php echo esc_attr( $ehf_list ); ?>"><?php echo esc_html( $ehf_label ); ?></label></div>
						<div class="ehf-field__control">
							<input type="text" class="ehf-input" id="ehf-snippet-<?php echo esc_attr( $ehf_list ); ?>" name="snippet[<?php echo esc_attr( $ehf_list ); ?>]" value="<?php echo esc_attr( $ehf_value ); ?>" spellcheck="false" aria-describedby="ehf-snippet-<?php echo esc_attr( $ehf_list ); ?>-help" />
							<p class="ehf-field__help" id="ehf-snippet-<?php echo esc_attr( $ehf_list ); ?>-help"><?php echo esc_html( $ehf_text ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
				<div class="ehf-field" data-condition="ehf-snippet-where" data-values="only except">
					<div class="ehf-field__label"><label for="ehf-snippet-paths"><?php esc_html_e( 'Addresses', 'remove-wp-meta-tags' ); ?></label></div>
					<div class="ehf-field__control">
						<textarea class="ehf-input" id="ehf-snippet-paths" name="snippet[paths]" rows="3" spellcheck="false" aria-describedby="ehf-snippet-paths-help"><?php echo "\n" . esc_textarea( implode( "\n", $ehf_open['paths'] ) ); ?></textarea>
						<p class="ehf-field__help" id="ehf-snippet-paths-help"><?php esc_html_e( 'One per line, without the domain, for example /contact/. A * stands for any text: /shop/* is every page under /shop/.', 'remove-wp-meta-tags' ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<div class="ehf-savebar">
		<?php if ( ! $ehf_is_new ) : ?>
			<button type="submit" form="ehf-snippet-delete" class="button-link button-link-delete ehf-savebar__delete"><?php esc_html_e( 'Delete', 'remove-wp-meta-tags' ); ?></button>
		<?php endif; ?>
		<?php submit_button( __( 'Save Snippet', 'remove-wp-meta-tags' ), 'primary', 'ehf-snippet-save', false ); ?>
	</div>
</form>
<?php if ( ! $ehf_is_new ) : ?>
	<form method="post" action="<?php echo esc_url( $ehf_action ); ?>" id="ehf-snippet-delete" data-confirm="ehf-delete-dialog">
		<input type="hidden" name="action" value="ehf_snippet_delete" />
		<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'ehf_snippet_delete' ) ); ?>" />
		<input type="hidden" name="id" value="<?php echo esc_attr( $ehf_open['id'] ); ?>" />
	</form>
	<dialog id="ehf-delete-dialog" class="ehf-dialog" aria-labelledby="ehf-delete-title">
		<h2 id="ehf-delete-title"><?php esc_html_e( 'Delete this snippet?', 'remove-wp-meta-tags' ); ?></h2>
		<p><?php esc_html_e( 'This cannot be undone. To keep the code for later, turn the snippet off instead.', 'remove-wp-meta-tags' ); ?></p>
		<form method="dialog" class="ehf-dialog__actions">
			<button class="button" value="cancel"><?php esc_html_e( 'Cancel', 'remove-wp-meta-tags' ); ?></button>
			<button class="button ehf-button-danger" value="confirm"><?php esc_html_e( 'Delete Snippet', 'remove-wp-meta-tags' ); ?></button>
		</form>
	</dialog>
<?php endif; ?>
