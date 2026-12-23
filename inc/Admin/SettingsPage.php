<?php
/**
 * The settings screen.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Settings\Sanitizer;
use Ehf\Settings\Schema;
use Ehf\Support\Permissions;
use Ehf\Support\PhpRunner;

defined( 'ABSPATH' ) || exit;

/**
 * Adds the page under Settings, loads its assets and saves the settings.
 */
final class SettingsPage implements Service {

	public const SLUG  = 'easy-header-footer';
	public const GROUP = 'ehf_plugin_section';
	public const NONCE = 'ehf_admin';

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
	 * Address of the settings screen.
	 */
	public static function url(): string {
		return admin_url( 'options-general.php?page=' . self::SLUG );
	}

	/**
	 * Add the hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_init', array( $this, 'register_setting' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_ajax_ehf_save_settings', array( $this, 'save' ) );
	}

	/**
	 * Add the page.
	 */
	public function add_page(): void {
		add_options_page(
			__( 'Easy Header Footer', 'remove-wp-meta-tags' ),
			__( 'Easy Header Footer', 'remove-wp-meta-tags' ),
			'manage_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Register the option, so the form also works without JavaScript.
	 */
	public function register_setting(): void {
		register_setting(
			self::GROUP,
			Schema::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
			)
		);
	}

	/**
	 * Sanitize submitted or imported settings.
	 *
	 * @param mixed $input Settings.
	 * @return array<string, mixed>
	 */
	public function sanitize( $input ): array {
		return ( new Sanitizer( Permissions::edit_code(), Permissions::run_php() ) )->sanitize( $input, $this->options->all() );
	}

	/**
	 * Save the settings form (AJAX).
	 */
	public function save(): void {
		check_ajax_referer( self::NONCE, 'security' );
		if ( ! Permissions::manage() ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'remove-wp-meta-tags' ) ), 403 );
		}

		// Sanitized by Sanitizer, by the type of each field.
		$input = isset( $_POST[ Schema::OPTION ] ) ? wp_unslash( $_POST[ Schema::OPTION ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$clean = $this->sanitize( $input );
		update_option( Schema::OPTION, $clean );

		$message = __( 'Changes saved.', 'remove-wp-meta-tags' );
		$ignored = false;
		foreach ( Schema::code_keys() as $key ) {
			$sent    = is_array( $input ) ? ( $input[ $key ] ?? null ) : null;
			$ignored = $ignored || ( is_string( $sent ) && PhpRunner::contains_php( $sent ) && ! PhpRunner::is_same( $clean[ $key ] ?? '', $sent ) );
		}
		if ( $ignored ) {
			$message = __( 'Saved, but some code was not changed: you are not allowed to add PHP.', 'remove-wp-meta-tags' );
		}

		// Values that can differ from what was typed, so the screen shows what is saved.
		$values = array();
		foreach ( Schema::fields() as $key => $field ) {
			if ( in_array( $field['type'], array( Schema::PRIORITY, Schema::ORIGINS, Schema::FILES, Schema::POLICY ), true ) ) {
				$values[ Fields::id( $key ) ] = $clean[ $key ] ?? '';
			}
		}

		wp_send_json_success(
			array(
				'message' => $message,
				'values'  => $values,
			)
		);
	}

	/**
	 * Load the assets of the settings screen.
	 *
	 * @param string $hook Current admin page.
	 */
	public function enqueue( $hook = '' ): void {
		if ( 'settings_page_' . self::SLUG !== $hook ) {
			return;
		}

		$html = wp_enqueue_code_editor( array( 'type' => 'text/html' ) );
		$css  = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );

		wp_enqueue_style( 'ehf-admin', EHF_PLUGIN_URL . 'assets/css/admin.min.css', array( 'dashicons' ), EHF_PLUGIN_VERSION );
		wp_enqueue_script( 'ehf-admin', EHF_PLUGIN_URL . 'assets/js/admin.min.js', $html && $css ? array( 'code-editor' ) : array(), EHF_PLUGIN_VERSION, true );
		wp_localize_script(
			'ehf-admin',
			'ehfAdmin',
			array(
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'security' => wp_create_nonce( self::NONCE ),
				// False when the user turned syntax highlighting off.
				'editors'  => $html && $css ? array(
					'html' => $html,
					'css'  => $css,
				) : false,
				'text'     => array(
					'saving'     => __( 'Saving…', 'remove-wp-meta-tags' ),
					'unsaved'    => __( 'You have unsaved changes.', 'remove-wp-meta-tags' ),
					'failed'     => __( 'That did not work. Reload the page and try again.', 'remove-wp-meta-tags' ),
					'copied'     => __( 'Copied.', 'remove-wp-meta-tags' ),
					'copyFailed' => __( 'Your browser blocked the clipboard. Use Export Settings instead.', 'remove-wp-meta-tags' ),
				),
			)
		);
	}

	/**
	 * Print the page.
	 */
	public function render(): void {
		if ( ! Permissions::manage() ) {
			return;
		}

		$ehf = array(
			'tabs'    => Layout::tabs(),
			'fields'  => new Fields( $this->options ),
			'options' => $this->options,
			'review'  => Tools::posts_with_code(),
		);
		require EHF_PLUGIN_PATH . 'templates/settings.php';
	}
}
