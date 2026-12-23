<?php
/**
 * Security headers of the pages.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Settings\Sanitizer;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

/**
 * Sends and removes response headers.
 */
final class SecurityHeaders implements Service {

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
		add_action( 'send_headers', array( $this, 'send' ) );
	}

	/**
	 * Send the headers that are turned on.
	 */
	public function send(): void {
		if ( headers_sent() ) {
			return;
		}

		if ( $this->options->enabled( 'rm_disable_powered_by_cb' ) ) {
			header_remove( 'X-Powered-By' );
			header_remove( 'X-Server-Powered-By' );
		}

		foreach ( $this->headers( $this->is_https() ) as $name => $value ) {
			// A site can have several content policies; do not replace another one.
			header( $name . ': ' . $value, 'Content-Security-Policy' !== $name );
		}
	}

	/**
	 * The headers to send.
	 *
	 * @param bool $https Whether the page is loaded over HTTPS.
	 * @return array<string, string>
	 */
	public function headers( bool $https ): array {
		$headers = array();

		if ( $this->options->enabled( 'rm_enable_no_sniff_cb' ) ) {
			$headers['X-Content-Type-Options'] = 'nosniff';
		}

		if ( $this->options->enabled( 'rm_enable_xss_cb' ) ) {
			$headers['X-XSS-Protection'] = '1; mode=block';
		}

		if ( $this->options->enabled( 'rm_enable_xframe_cb' ) ) {
			$headers += $this->frame_headers();
		}

		if ( 'none' !== $this->options->get( 'rm_referrer_policy' ) ) {
			$headers['Referrer-Policy'] = $this->options->get( 'rm_referrer_policy' );
		}

		$blocked = array_merge(
			$this->options->enabled( 'rm_block_camera_cb' ) ? array( 'camera=()', 'microphone=()' ) : array(),
			$this->options->enabled( 'rm_block_location_cb' ) ? array( 'geolocation=()' ) : array(),
			$this->options->enabled( 'rm_block_payment_cb' ) ? array( 'payment=()', 'usb=()' ) : array()
		);
		if ( array() !== $blocked ) {
			$headers['Permissions-Policy'] = implode( ', ', $blocked );
		}

		// A policy can block scripts: safe mode and the Customizer go without it.
		$policy = $this->options->get( 'rm_csp_policy' );
		$mode   = $this->options->get( 'rm_csp_mode' );
		if ( '' !== $policy && 'none' !== $mode && ! SafeMode::is_on() && ! is_customize_preview() ) {
			if ( 'report' === $mode ) {
				$headers['Content-Security-Policy-Report-Only'] = $policy;
			} else {
				// A comma separates policies; the browser applies each of them.
				$headers['Content-Security-Policy'] = isset( $headers['Content-Security-Policy'] ) ? $headers['Content-Security-Policy'] . ', ' . $policy : $policy;
			}
		}

		// Browsers ignore this header over plain HTTP.
		if ( $https && $this->options->enabled( 'rm_enable_hsts_cb' ) ) {
			$directive = $this->options->get( 'rm_enable_hsts_directive' );
			$value     = 'max-age=' . $this->options->get( 'rm_hsts_expire_time' );
			if ( false !== strpos( $directive, 'subdomains' ) ) {
				$value .= '; includeSubDomains';
			}
			if ( false !== strpos( $directive, 'preload' ) ) {
				$value .= '; preload';
			}
			$headers['Strict-Transport-Security'] = $value;
		}

		/**
		 * Filters the security headers of the pages.
		 *
		 * @since 4.0.0
		 * @param array<string, string> $headers Header values by name.
		 */
		return (array) apply_filters( 'ehf/security_headers', $headers );
	}

	/**
	 * The header that decides who can show the site in a frame.
	 *
	 * @return array<string, string>
	 */
	private function frame_headers(): array {
		$mode = $this->options->get( 'rm_enable_iframe_protec' );
		if ( 'ALLOW-FROM' !== $mode ) {
			return array( 'X-Frame-Options' => $mode );
		}

		// Browsers dropped "X-Frame-Options: ALLOW-FROM"; frame-ancestors replaces it.
		$origins = Sanitizer::origins( $this->options->get( 'rm_enable_iframe_protec_allow' ) );

		return array( 'Content-Security-Policy' => trim( "frame-ancestors 'self' " . implode( ' ', $origins ) ) );
	}

	/**
	 * Whether the visitor uses HTTPS, also behind a proxy.
	 */
	private function is_https(): bool {
		$forwarded = isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) : '';

		return is_ssl() || 'https' === strtolower( $forwarded );
	}
}
