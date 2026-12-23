<?php
/**
 * Reads the saved settings.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Read access to the settings. A setting that was never saved has its default.
 */
final class Options {

	/**
	 * The option as saved.
	 *
	 * @return array<string, mixed>
	 */
	public function all(): array {
		$saved = get_option( Schema::OPTION, array() );

		return is_array( $saved ) ? $saved : array();
	}

	/**
	 * One setting.
	 *
	 * @param string $key Option key from Schema.
	 */
	public function get( string $key ): string {
		$field = Schema::fields()[ $key ] ?? null;
		if ( null === $field ) {
			return '';
		}

		$value = $this->all()[ $key ] ?? null;
		if ( ! is_scalar( $value ) ) {
			return $field['default'];
		}

		$value = (string) $value;
		if ( isset( $field['choices'] ) && ! in_array( $value, $field['choices'], true ) ) {
			return $field['default'];
		}

		return $value;
	}

	/**
	 * Whether a toggle is on.
	 *
	 * @param string $key Option key from Schema.
	 */
	public function enabled( string $key ): bool {
		$field = Schema::fields()[ $key ] ?? array();

		return isset( $field['on'] ) && $this->get( $key ) === $field['on'];
	}

	/**
	 * The priority of a hook, from a priority field.
	 *
	 * @param string $key Option key from Schema.
	 */
	public function priority( string $key ): int {
		$value = $this->get( $key );

		return is_numeric( $value ) ? (int) $value : 10;
	}

	/**
	 * A comma-separated setting as a list.
	 *
	 * @param string $key Option key from Schema.
	 * @return string[]
	 */
	public function items( string $key ): array {
		return array_values( array_filter( array_map( 'trim', explode( ',', $this->get( $key ) ) ), static fn( string $item ): bool => '' !== $item ) );
	}

	/**
	 * Hashes of the site-wide code that may run PHP.
	 *
	 * @return string[]
	 */
	public function php_hashes(): array {
		$hashes = $this->all()[ Schema::PHP_HASHES ] ?? array();

		return is_array( $hashes ) ? array_values( array_filter( $hashes, 'is_string' ) ) : array();
	}
}
