<?php
/**
 * Cleans submitted and imported settings.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Settings;

use Ehf\Support\PhpRunner;

defined( 'ABSPATH' ) || exit;

/**
 * Turns any input into valid settings.
 *
 * The result holds every setting except toggles that are off and have no "off"
 * value, so sanitizing it again changes nothing (WordPress may do that).
 */
final class Sanitizer {

	/**
	 * Whether the user may change the code printed on the site.
	 *
	 * @var bool
	 */
	private bool $can_edit_code;

	/**
	 * Whether the user may add PHP code and turn PHP on.
	 *
	 * @var bool
	 */
	private bool $can_run_php;

	/**
	 * Set what the user may change.
	 *
	 * @param bool $can_edit_code Whether the user may change the code printed on the site.
	 * @param bool $can_run_php   Whether the user may add PHP code and turn PHP on.
	 */
	public function __construct( bool $can_edit_code, bool $can_run_php ) {
		$this->can_edit_code = $can_edit_code;
		$this->can_run_php   = $can_run_php;
	}

	/**
	 * Sanitize settings.
	 *
	 * @param mixed                $input   Submitted settings, without added slashes.
	 * @param array<string, mixed> $current Saved settings: kept for fields that are not sent or not allowed.
	 * @return array<string, mixed>
	 */
	public function sanitize( $input, array $current ): array {
		$input  = is_array( $input ) ? $input : array();
		$output = array();

		foreach ( Schema::fields() as $key => $field ) {
			$sent  = isset( $input[ $key ] ) && is_scalar( $input[ $key ] );
			$saved = isset( $current[ $key ] ) && is_scalar( $current[ $key ] ) ? (string) $current[ $key ] : $field['default'];

			if ( ! $sent && Schema::TOGGLE === $field['type'] && '' === ( $field['off'] ?? '' ) ) {
				// An unchecked box is not sent.
				$value = '';
			} elseif ( $sent ) {
				$value = $this->value( $field, (string) $input[ $key ] );
			} else {
				$value = $saved;
			}

			// Only other line breaks: the saved code stays, with its approval.
			$is_code = Schema::CODE === $field['type'] || Schema::CSS === $field['type'];
			if ( ( $is_code && PhpRunner::is_same( $value, $saved ) ) || ! $this->may_change( $key, $field['type'], $value, $saved ) ) {
				$value = $saved;
			}

			if ( Schema::TOGGLE !== $field['type'] || '' !== $value ) {
				$output[ $key ] = $value;
			}
		}

		$output[ Schema::PHP_HASHES ] = $this->php_hashes( $output, $current );

		/**
		 * Filters the settings before they are saved.
		 *
		 * @since 4.0.0
		 * @param array $output Sanitized settings.
		 * @param array $input  Submitted settings.
		 */
		return (array) apply_filters( 'ehf/sanitize_settings', $output, $input );
	}

	/**
	 * Sanitize one value.
	 *
	 * @param array  $field Field from Schema.
	 * @param string $value Submitted value.
	 * @phpstan-param array{type: string, default: string, on?: string, off?: string, choices?: string[]} $field
	 */
	private function value( array $field, string $value ): string {
		switch ( $field['type'] ) {
			case Schema::TOGGLE:
				$on = $field['on'] ?? '1';
				return $value === $on ? $on : ( $field['off'] ?? '' );

			case Schema::SELECT:
				return in_array( $value, $field['choices'] ?? array(), true ) ? $value : $field['default'];

			case Schema::PRIORITY:
				return is_numeric( $value ) ? (string) min( 99999, max( 0, (int) $value ) ) : $field['default'];

			case Schema::ORIGINS:
				return implode( ' ', self::origins( $value ) );

			case Schema::POLICY:
				return self::policy( $value );

			case Schema::CSS:
				// Printed inside <style>, so it must not be able to close it.
				// Repeated: removing one can form another.
				$value = wp_check_invalid_utf8( $value );
				do {
					$value = (string) preg_replace( '~</\s*style~i', '', $value, -1, $count );
				} while ( $count > 0 );
				return $value;

			case Schema::CODE:
				// HTML and JavaScript on purpose; may_change() decides who can save it.
				return wp_check_invalid_utf8( $value );

			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Whether the user may replace the saved value of a field.
	 *
	 * @param string $key   Option key.
	 * @param string $type  Field type.
	 * @param string $value New value.
	 * @param string $saved Saved value.
	 */
	private function may_change( string $key, string $type, string $value, string $saved ): bool {
		if ( $value === $saved ) {
			return true;
		}

		if ( 'rm_allow_php_exec' === $key ) {
			// Everyone who can open the settings may turn it off.
			return '' === $value || $this->can_run_php;
		}

		if ( Schema::CODE === $type || Schema::CSS === $type ) {
			return $this->can_edit_code && ( $this->can_run_php || ! PhpRunner::contains_php( $value ) );
		}

		return true;
	}

	/**
	 * The hashes of the code that may run PHP: code saved by a user who may add
	 * PHP, and code that was approved before.
	 *
	 * @param array<string, mixed> $output  New settings.
	 * @param array<string, mixed> $current Saved settings.
	 * @return string[]
	 */
	private function php_hashes( array $output, array $current ): array {
		$approved = $current[ Schema::PHP_HASHES ] ?? array();
		$approved = is_array( $approved ) ? $approved : array();
		$hashes   = array();

		$turned_on = ! empty( $output['rm_allow_php_exec'] ) && empty( $current['rm_allow_php_exec'] );

		foreach ( Schema::code_keys() as $key ) {
			$code = (string) ( $output[ $key ] ?? '' );
			if ( ! PhpRunner::contains_php( $code ) ) {
				continue;
			}
			$hash = PhpRunner::hash( $code );
			// On multisite, old code of a site administrator must not be approved
			// because a super admin saved another setting. Turning PHP on approves it.
			$changed = ( $current[ $key ] ?? '' ) !== $code;
			if ( in_array( $hash, $approved, true ) || ( $this->can_run_php && ( $changed || $turned_on ) ) ) {
				$hashes[] = $hash;
			}
		}

		return array_values( array_unique( $hashes ) );
	}

	/**
	 * A content policy on one line, with only characters a header may have.
	 *
	 * @param string $value Policy, also with the name of the header in front.
	 */
	private static function policy( string $value ): string {
		$value = (string) preg_replace( array( '/[^\x20-\x7E\s]/', '/\s+/' ), array( '', ' ' ), $value );

		return trim( (string) preg_replace( '/^\s*content-security-policy(?:-report-only)?\s*:/i', '', $value ) );
	}

	/**
	 * The valid site addresses in a text, as scheme://host[:port].
	 *
	 * @param string $value Addresses separated by spaces or commas.
	 * @return string[]
	 */
	public static function origins( string $value ): array {
		$origins = array();
		foreach ( (array) preg_split( '/[\s,]+/', $value, -1, PREG_SPLIT_NO_EMPTY ) as $url ) {
			if ( preg_match( '~^(https?)://([a-z0-9](?:[a-z0-9.-]*[a-z0-9])?)(:\d{1,5})?(?:[/?#].*)?$~i', (string) $url, $match ) ) {
				$origins[] = strtolower( $match[1] . '://' . $match[2] ) . ( $match[3] ?? '' );
			}
		}

		return array_values( array_unique( $origins ) );
	}
}
