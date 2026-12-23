<?php
/**
 * The Snippets tab: the list, the form and its actions.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Frontend\SnippetPrinter;
use Ehf\Service;
use Ehf\Snippets\Snippets;
use Ehf\Support\Permissions;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Snippets are saved with normal requests, one at a time, so the tab works
 * without JavaScript. The markup is in templates/snippets.php.
 *
 * @phpstan-import-type Snippet from Snippets
 */
final class SnippetsTab implements Service {

	public const KEY = 'snippets';

	/**
	 * Query argument with the ID of the snippet to edit, or "new".
	 */
	public const ARG = 'ehf-snippet';

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_post_ehf_snippet_save', array( $this, 'save' ) );
		add_action( 'admin_post_ehf_snippet_switch', array( $this, 'switch' ) );
		add_action( 'admin_post_ehf_snippet_delete', array( $this, 'delete' ) );
	}

	/**
	 * Address of the tab.
	 *
	 * @param string $snippet Snippet ID or "new" for the form, '' for the list.
	 * @param string $notice  Notice key, see Notices::result().
	 */
	public static function url( string $snippet = '', string $notice = '' ): string {
		$args = array_filter(
			array(
				self::ARG    => $snippet,
				'ehf-notice' => $notice,
			)
		);

		return add_query_arg( $args, SettingsPage::url() ) . '#' . self::KEY;
	}

	/**
	 * Whether the user may add, change and delete snippets.
	 */
	public static function can_edit(): bool {
		return Permissions::manage() && Permissions::edit_code();
	}

	/**
	 * The snippet the form shows, or null for the list.
	 *
	 * @return Snippet|null
	 */
	public static function open(): ?array {
		$id = isset( $_GET[ self::ARG ] ) ? sanitize_key( $_GET[ self::ARG ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only chooses what to show.
		if ( '' === $id || ! self::can_edit() ) {
			return null;
		}

		return 'new' === $id ? Snippets::blank() : Snippets::get( $id );
	}

	/**
	 * Save the form.
	 */
	public function save(): void {
		$this->check( 'ehf_snippet_save' );

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Checked above.
		$input = isset( $_POST['snippet'] ) ? wp_unslash( $_POST['snippet'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Snippets::save() checks each value.
		$saved = Snippets::save( $this->sent_id(), $input, Permissions::run_php(), isset( $_POST['ehf_approve_php'] ) );
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		$this->finish( $saved ? 'snippet-saved' : 'snippet-no-php' );
	}

	/**
	 * Turn a snippet on or off.
	 */
	public function switch(): void {
		$this->check( 'ehf_snippet_switch' );
		Snippets::set_active( $this->sent_id(), ! empty( $_POST['active'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked above.
		$this->finish( '' );
	}

	/**
	 * Delete a snippet.
	 */
	public function delete(): void {
		$this->check( 'ehf_snippet_delete' );
		Snippets::delete( $this->sent_id() );
		$this->finish( 'snippet-deleted' );
	}

	/**
	 * The places a snippet can go.
	 *
	 * @return array<string, string>
	 */
	public static function places(): array {
		return array(
			PostCode::HEADER         => __( 'Header', 'remove-wp-meta-tags' ),
			PostCode::BODY           => __( 'Body', 'remove-wp-meta-tags' ),
			PostCode::FOOTER         => __( 'Footer', 'remove-wp-meta-tags' ),
			Snippets::BEFORE_CONTENT => __( 'Before the content', 'remove-wp-meta-tags' ),
			Snippets::AFTER_CONTENT  => __( 'After the content', 'remove-wp-meta-tags' ),
			Snippets::IN_CONTENT     => __( 'After a paragraph', 'remove-wp-meta-tags' ),
			Snippets::SHORTCODE      => __( 'Shortcode', 'remove-wp-meta-tags' ),
		);
	}

	/**
	 * Where a snippet shows.
	 *
	 * @return array<string, string>
	 */
	public static function wheres(): array {
		return array(
			Snippets::EVERYWHERE => __( 'Every page', 'remove-wp-meta-tags' ),
			Snippets::ONLY       => __( 'Only the pages below', 'remove-wp-meta-tags' ),
			Snippets::EXCEPT     => __( 'Every page except those below', 'remove-wp-meta-tags' ),
		);
	}

	/**
	 * Who sees a snippet.
	 *
	 * @return array<string, string>
	 */
	public static function visitors(): array {
		return array(
			'all' => __( 'Everyone', 'remove-wp-meta-tags' ),
			'out' => __( 'Logged-out visitors', 'remove-wp-meta-tags' ),
			'in'  => __( 'Logged-in users', 'remove-wp-meta-tags' ),
		);
	}

	/**
	 * The devices a snippet is for.
	 *
	 * @return array<string, string>
	 */
	public static function devices(): array {
		return array(
			'all'     => __( 'All devices', 'remove-wp-meta-tags' ),
			'desktop' => __( 'Computers', 'remove-wp-meta-tags' ),
			'mobile'  => __( 'Phones and tablets', 'remove-wp-meta-tags' ),
		);
	}

	/**
	 * The kinds of pages to choose from.
	 *
	 * @param string[] $selected Kinds that must be in the list, also when their plugin is not active.
	 * @return array<int|string, string> PHP turns the key "404" into a number.
	 */
	public static function kinds( array $selected = array() ): array {
		$kinds = array(
			'front' => __( 'Home page', 'remove-wp-meta-tags' ),
			'blog'  => __( 'Blog page', 'remove-wp-meta-tags' ),
		);

		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) {
			/* translators: %s: name of a post type, such as Posts. */
			$kinds[ 'type:' . $type->name ] = sprintf( __( 'Single: %s', 'remove-wp-meta-tags' ), $type->labels->name );
		}

		$kinds += array(
			'archive' => __( 'Archives', 'remove-wp-meta-tags' ),
			'search'  => __( 'Search results', 'remove-wp-meta-tags' ),
			'404'     => __( 'Page not found (404)', 'remove-wp-meta-tags' ),
		);

		if ( class_exists( 'WooCommerce' ) ) {
			$kinds += array(
				'shop'     => __( 'Shop', 'remove-wp-meta-tags' ),
				'cart'     => __( 'Cart', 'remove-wp-meta-tags' ),
				'checkout' => __( 'Checkout', 'remove-wp-meta-tags' ),
				'thankyou' => __( 'Order received', 'remove-wp-meta-tags' ),
				'account'  => __( 'My account', 'remove-wp-meta-tags' ),
			);
		}

		foreach ( $selected as $kind ) {
			$kinds += array( $kind => $kind );
		}

		return $kinds;
	}

	/**
	 * What the list says about a snippet, as in "Header · Only on: Home page".
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	public static function summary( array $snippet ): string {
		$parts = array( self::places()[ $snippet['place'] ] );
		if ( Snippets::SHORTCODE === $snippet['place'] ) {
			$parts = array( self::shortcode( $snippet['id'] ) );
		} elseif ( Snippets::IN_CONTENT === $snippet['place'] ) {
			/* translators: %d: number of a paragraph. */
			$parts = array( sprintf( __( 'After paragraph %d', 'remove-wp-meta-tags' ), $snippet['paragraph'] ) );
		}

		if ( Snippets::EVERYWHERE === $snippet['where'] ) {
			$parts[] = self::wheres()[ Snippets::EVERYWHERE ];
		} else {
			$pages = array_merge(
				array_values( array_intersect_key( self::kinds( $snippet['kinds'] ), array_flip( $snippet['kinds'] ) ) ),
				array_map( static fn( int $id ): string => '#' . $id, $snippet['ids'] ),
				$snippet['terms'],
				$snippet['paths']
			);
			if ( array() === $pages ) {
				$parts[] = Snippets::ONLY === $snippet['where'] ? __( 'No pages chosen, so it does not show', 'remove-wp-meta-tags' ) : self::wheres()[ Snippets::EVERYWHERE ];
			} else {
				$parts[] = sprintf(
					/* translators: %s: list of pages. */
					Snippets::ONLY === $snippet['where'] ? __( 'Only on: %s', 'remove-wp-meta-tags' ) : __( 'Not on: %s', 'remove-wp-meta-tags' ),
					implode( ', ', $pages )
				);
			}
		}

		if ( 'all' !== $snippet['visitors'] ) {
			$parts[] = self::visitors()[ $snippet['visitors'] ];
		}
		if ( 'all' !== $snippet['device'] ) {
			$parts[] = self::devices()[ $snippet['device'] ];
		}

		return implode( ' · ', $parts );
	}

	/**
	 * The shortcode of a snippet.
	 *
	 * @param string $id Snippet ID.
	 */
	public static function shortcode( string $id ): string {
		return '[' . SnippetPrinter::SHORTCODE . ' id="' . $id . '"]';
	}

	/**
	 * Name of a snippet for the screen.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	public static function name( array $snippet ): string {
		return '' !== $snippet['name'] ? $snippet['name'] : __( 'Snippet without a name', 'remove-wp-meta-tags' );
	}

	/**
	 * The snippet ID that was sent.
	 */
	private function sent_id(): string {
		return isset( $_POST['id'] ) ? sanitize_key( $_POST['id'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked by the callers.
	}

	/**
	 * Stop the request unless it has a valid nonce and the user may add code.
	 *
	 * @param string $action Nonce action.
	 */
	private function check( string $action ): void {
		check_admin_referer( $action );
		if ( ! self::can_edit() ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'remove-wp-meta-tags' ), '', array( 'response' => 403 ) );
		}
	}

	/**
	 * Go back to the list.
	 *
	 * @param string $notice Notice key, see Notices::result().
	 * @return never
	 */
	private function finish( string $notice ): void {
		wp_safe_redirect( self::url( '', $notice ) );
		exit;
	}
}
