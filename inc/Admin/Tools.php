<?php
/**
 * The Tools tab: export, import, reset and the list of posts with code.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Settings\Sanitizer;
use Ehf\Settings\Schema;
use Ehf\Snippets\Snippets;
use Ehf\Support\Permissions;
use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Actions of the Tools tab. Each one checks a nonce and the user's permission.
 */
final class Tools implements Service {

	/**
	 * Largest settings file that is read, in bytes.
	 */
	private const MAX_IMPORT = 1048576;

	/**
	 * Number of posts in the list of posts with code.
	 */
	public const REVIEW_LIMIT = 50;

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Set the settings to read.
	 *
	 * @param Options $options Saved settings.
	 */
	public function __construct( Options $options ) {
		$this->options = $options;
	}

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_post_ehf_export', array( $this, 'export' ) );
		add_action( 'admin_post_ehf_import', array( $this, 'import' ) );
		add_action( 'admin_post_ehf_reset', array( $this, 'reset' ) );
		add_action( 'wp_ajax_ehf_copy_settings', array( $this, 'copy' ) );
	}

	/**
	 * Download the settings as a .json file.
	 */
	public function export(): void {
		$this->check( 'ehf_export' );

		$site = sanitize_file_name( str_replace( array( '/', ':' ), '-', (string) preg_replace( '~^https?://~', '', home_url() ) ) );

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $site . '-ehf-export-' . gmdate( 'Y-m-d' ) . '.json"' );
		echo $this->json(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A JSON download.
		exit;
	}

	/**
	 * The settings as text for the Copy button (AJAX).
	 */
	public function copy(): void {
		check_ajax_referer( SettingsPage::NONCE, 'security' );
		if ( ! Permissions::manage() ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'remove-wp-meta-tags' ) ), 403 );
		}

		wp_send_json_success( array( 'settings' => $this->json() ) );
	}

	/**
	 * Replace the settings with an uploaded file or pasted text.
	 */
	public function import(): void {
		$this->check( 'ehf_import' );

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Checked above.
		$json = isset( $_POST['settings'] ) && is_string( $_POST['settings'] ) ? trim( wp_unslash( $_POST['settings'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON; each value is sanitized below.
		$file = isset( $_FILES['import_file']['tmp_name'] ) && is_string( $_FILES['import_file']['tmp_name'] ) ? $_FILES['import_file']['tmp_name'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- A path set by PHP, checked with is_uploaded_file().
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		if ( '' !== $file && is_uploaded_file( $file ) && filesize( $file ) <= self::MAX_IMPORT ) {
			$json = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A local file.
		}

		// Some editors on Windows add a byte order mark, which is not valid JSON.
		$json     = (string) preg_replace( '/^\xEF\xBB\xBF/', '', $json );
		$settings = strlen( $json ) <= self::MAX_IMPORT ? json_decode( $json, true ) : null;
		$settings = is_array( $settings ) ? $settings : array();
		$snippets = $settings[ Snippets::OPTION ] ?? null;
		$settings = array_intersect_key( $settings, Schema::fields() );
		if ( array() === $settings && ! is_array( $snippets ) ) {
			$this->finish( 'import-failed' );
		}

		// Settings missing from the file go back to their default.
		$settings = array_merge( Schema::defaults(), $settings );
		$clean    = ( new Sanitizer( Permissions::edit_code(), Permissions::run_php() ) )->sanitize( $settings, $this->options->all() );
		update_option( Schema::OPTION, $clean );

		// Files of older versions have no snippets: the ones here stay then.
		$complete = true;
		if ( is_array( $snippets ) ) {
			$complete = Permissions::edit_code() && Snippets::import( $snippets, Permissions::run_php() );
		}

		$refused = array_filter( Schema::code_keys(), static fn( string $key ): bool => is_string( $settings[ $key ] ) && $settings[ $key ] !== $clean[ $key ] );
		$this->finish( array() === $refused && $complete ? 'imported' : 'imported-part' );
	}

	/**
	 * Delete the settings and the snippets. The code of single posts stays.
	 */
	public function reset(): void {
		$this->check( 'ehf_reset' );
		delete_option( Schema::OPTION );
		update_option( Snippets::OPTION, array() );
		$this->finish( 'reset' );
	}

	/**
	 * The posts that have their own code, newest first.
	 *
	 * @return array<int, array{id: int, title: string, author: string, places: string[], php: string}>
	 */
	public static function posts_with_code(): array {
		$keys = array_map( array( PostCode::class, 'code_key' ), PostCode::places() );
		$ids  = get_posts(
			array(
				// Every type: the box can be added to others with a filter.
				'post_type'        => array_values( array_diff( get_post_types(), array( 'revision' ) ) ),
				'post_status'      => 'any',
				'fields'           => 'ids',
				'posts_per_page'   => self::REVIEW_LIMIT,
				'orderby'          => 'modified',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Only on the settings screen.
					array(
						'key'     => $keys,
						'compare' => 'EXISTS',
					),
				),
			)
		);

		$rows   = array();
		$labels = array(
			PostCode::HEADER => __( 'Header', 'remove-wp-meta-tags' ),
			PostCode::BODY   => __( 'Body', 'remove-wp-meta-tags' ),
			PostCode::FOOTER => __( 'Footer', 'remove-wp-meta-tags' ),
		);
		foreach ( $ids as $id ) {
			$id     = (int) $id;
			$hashes = PostCode::hashes( $id );
			$places = array();
			$php    = '';
			foreach ( PostCode::places() as $place ) {
				$code = PostCode::code( $id, $place );
				if ( '' === $code ) {
					continue;
				}
				$places[] = $labels[ $place ];
				if ( PhpRunner::contains_php( $code ) && 'blocked' !== $php ) {
					$php = in_array( PhpRunner::hash( $code ), $hashes, true ) ? 'approved' : 'blocked';
				}
			}

			$rows[] = array(
				'id'     => $id,
				'title'  => get_the_title( $id ),
				'author' => (string) get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) ),
				'places' => $places,
				'php'    => $php,
			);
		}

		return $rows;
	}

	/**
	 * The settings as JSON.
	 */
	private function json(): string {
		$data = array_intersect_key( $this->options->all(), Schema::fields() );

		$data[ Snippets::OPTION ] = Snippets::export();

		return (string) wp_json_encode( $data, JSON_PRETTY_PRINT );
	}

	/**
	 * Stop the request unless it has a valid nonce and the user may change settings.
	 *
	 * @param string $action Nonce action.
	 */
	private function check( string $action ): void {
		check_admin_referer( $action );
		if ( ! Permissions::manage() ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'remove-wp-meta-tags' ), '', array( 'response' => 403 ) );
		}
	}

	/**
	 * Go back to the Tools tab with a notice.
	 *
	 * @param string $notice Notice key, see Notices::result().
	 * @return never
	 */
	private function finish( string $notice ): void {
		wp_safe_redirect( add_query_arg( 'ehf-notice', $notice, SettingsPage::url() ) . '#tools' );
		exit;
	}
}
