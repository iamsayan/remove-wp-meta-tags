<?php
/**
 * The code box on the edit screen of posts.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Service;
use Ehf\Support\Permissions;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Lets users who may add unfiltered HTML add code to a single post.
 */
final class MetaBox implements Service {

	private const NONCE        = 'ehf_meta_box_nonce';
	private const NONCE_ACTION = 'ehf_meta_box_build_nonce';

	/**
	 * Names of the form fields of each place: code, checkbox.
	 */
	private const FIELDS = array(
		PostCode::HEADER => array( 'ehf_add_head_code', 'ehf_header_status' ),
		PostCode::BODY   => array( 'ehf_add_body_open_code', 'ehf_body_open_status' ),
		PostCode::FOOTER => array( 'ehf_add_footer_code', 'ehf_footer_status' ),
	);

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'add_meta_boxes', array( $this, 'add' ) );
		add_action( 'save_post', array( $this, 'save' ) );
		// WordPress does not run "save_post" for media.
		add_action( 'edit_attachment', array( $this, 'save' ) );
	}

	/**
	 * Add the box to every public post type.
	 */
	public function add(): void {
		if ( ! Permissions::edit_code() ) {
			return;
		}

		/**
		 * Filters the post types that show the code box.
		 *
		 * @since 4.0.0
		 * @param string[] $post_types Post type names.
		 */
		$post_types = (array) apply_filters( 'ehf/meta_box_post_types', array_values( get_post_types( array( 'public' => true ) ) ) );
		if ( array() === $post_types ) {
			return;
		}

		add_meta_box( 'ehf_custom_code_meta_box', __( 'Easy Header Footer', 'remove-wp-meta-tags' ), array( $this, 'render' ), $post_types, 'normal', 'default' );
	}

	/**
	 * Print the box.
	 *
	 * @param \WP_Post $post Post.
	 */
	public function render( $post ): void {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE );

		$labels = array(
			PostCode::HEADER => array( __( 'Header Code', 'remove-wp-meta-tags' ), __( 'Do not print the site-wide header code here', 'remove-wp-meta-tags' ) ),
			PostCode::BODY   => array( __( 'Body Code', 'remove-wp-meta-tags' ), __( 'Do not print the site-wide body code here', 'remove-wp-meta-tags' ) ),
			PostCode::FOOTER => array( __( 'Footer Code', 'remove-wp-meta-tags' ), __( 'Do not print the site-wide footer code here', 'remove-wp-meta-tags' ) ),
		);

		echo '<p>' . esc_html__( 'This code is printed only on this page, after the site-wide code.', 'remove-wp-meta-tags' ) . '</p>';
		foreach ( self::FIELDS as $place => $names ) {
			?>
			<p>
				<label for="<?php echo esc_attr( $names[0] ); ?>"><strong><?php echo esc_html( $labels[ $place ][0] ); ?></strong></label>
				<textarea id="<?php echo esc_attr( $names[0] ); ?>" class="large-text code" name="<?php echo esc_attr( $names[0] ); ?>" rows="4" spellcheck="false"><?php echo "\n" . esc_textarea( PostCode::code( $post->ID, $place ) ); ?></textarea>
				<label><input type="checkbox" name="<?php echo esc_attr( $names[1] ); ?>" value="yes" <?php checked( PostCode::overrides( $post->ID, $place ) ); ?> /> <?php echo esc_html( $labels[ $place ][1] ); ?></label>
			</p>
			<?php
		}

		if ( PostCode::needs_approval( $post->ID ) ) {
			echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'This code contains PHP that is not approved, so it does not run. Older versions let authors add PHP here.', 'remove-wp-meta-tags' ) . '</p>';
			if ( Permissions::run_php() ) {
				echo '<p><label><input type="checkbox" name="ehf_approve_php" value="1" /> ' . esc_html__( 'I have read the code. Let its PHP run.', 'remove-wp-meta-tags' ) . '</label></p>';
			}
			echo '</div>';
		}
	}

	/**
	 * Save the box.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save( $post_id ): void {
		$post_id = (int) $post_id;
		$nonce   = isset( $_POST[ self::NONCE ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		// Other posts and revisions can be saved in the same request.
		if ( ! isset( $_POST['post_ID'] ) || absint( $_POST['post_ID'] ) !== $post_id || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}

		if ( ! Permissions::edit_code() || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$codes    = array();
		$disabled = array();
		foreach ( self::FIELDS as $place => $names ) {
			if ( isset( $_POST[ $names[0] ] ) && is_string( $_POST[ $names[0] ] ) ) {
				$codes[ $place ] = wp_check_invalid_utf8( wp_unslash( $_POST[ $names[0] ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- HTML and JavaScript on purpose; the user has "unfiltered_html".
			}
			$disabled[ $place ] = isset( $_POST[ $names[1] ] ) && 'yes' === $_POST[ $names[1] ];
		}

		PostCode::save( $post_id, $codes, $disabled, Permissions::run_php(), isset( $_POST['ehf_approve_php'] ) );
	}
}
