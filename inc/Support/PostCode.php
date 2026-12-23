<?php
/**
 * The code of a single post.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Reads and saves the code of a post. The meta keys are those of version 3.x.
 */
final class PostCode {

	public const HEADER = 'header';
	public const BODY   = 'body_open';
	public const FOOTER = 'footer';

	/**
	 * Post meta with the hashes of approved PHP code.
	 */
	public const HASHES_META = '_rm_php_approved';

	/**
	 * The places where code can go.
	 *
	 * @return string[]
	 */
	public static function places(): array {
		return array( self::HEADER, self::BODY, self::FOOTER );
	}

	/**
	 * Meta key of the code of a place.
	 *
	 * @param string $place One of places().
	 */
	public static function code_key( string $place ): string {
		return '_rm_' . $place . '_code';
	}

	/**
	 * Meta key that turns the site-wide code of a place off on the post.
	 *
	 * @param string $place One of places().
	 */
	public static function disable_key( string $place ): string {
		return '_rm_' . $place . '_disable';
	}

	/**
	 * Every meta key the plugin saves.
	 *
	 * @return string[]
	 */
	public static function meta_keys(): array {
		return array_merge(
			array_map( array( self::class, 'code_key' ), self::places() ),
			array_map( array( self::class, 'disable_key' ), self::places() ),
			array( self::HASHES_META )
		);
	}

	/**
	 * The code of a post.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $place   One of places().
	 */
	public static function code( int $post_id, string $place ): string {
		$code = get_post_meta( $post_id, self::code_key( $place ), true );

		return is_string( $code ) ? $code : '';
	}

	/**
	 * Whether the post turns the site-wide code of a place off.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $place   One of places().
	 */
	public static function overrides( int $post_id, string $place ): bool {
		return 'yes' === get_post_meta( $post_id, self::disable_key( $place ), true );
	}

	/**
	 * Whether the post has PHP that is not approved, so it does not run.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function needs_approval( int $post_id ): bool {
		$hashes = self::hashes( $post_id );
		foreach ( self::places() as $place ) {
			$code = self::code( $post_id, $place );
			if ( PhpRunner::contains_php( $code ) && ! in_array( PhpRunner::hash( $code ), $hashes, true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * The hashes of the post's code that may run PHP.
	 *
	 * @param int $post_id Post ID.
	 * @return string[]
	 */
	public static function hashes( int $post_id ): array {
		$hashes = get_post_meta( $post_id, self::HASHES_META, true );

		return is_array( $hashes ) ? array_values( array_filter( $hashes, 'is_string' ) ) : array();
	}

	/**
	 * Save the code of a post. The caller checks that the user may do this.
	 *
	 * @param int                   $post_id  Post ID.
	 * @param array<string, string> $codes    Code by place, without added slashes.
	 * @param array<string, bool>   $disabled Whether the site-wide code is off, by place.
	 * @param bool                  $can_php  Whether the user may add PHP.
	 * @param bool                  $approve Whether the user approved PHP that was already saved.
	 */
	public static function save( int $post_id, array $codes, array $disabled, bool $can_php, bool $approve = false ): void {
		if ( $post_id < 1 ) {
			return;
		}

		$approved = self::hashes( $post_id );
		$hashes   = array();

		foreach ( self::places() as $place ) {
			$saved = self::code( $post_id, $place );
			$code  = $codes[ $place ] ?? $saved;

			// New PHP from someone who may not add it: keep what was there.
			if ( PhpRunner::is_same( $code, $saved ) || ( ! $can_php && PhpRunner::contains_php( $code ) ) ) {
				$code = $saved;
			}

			self::store( $post_id, self::code_key( $place ), $code );
			self::store( $post_id, self::disable_key( $place ), empty( $disabled[ $place ] ) ? '' : 'yes' );

			// Old code is not approved because an administrator changed something
			// else in the post: they may not have seen it.
			$hash = PhpRunner::hash( $code );
			if ( PhpRunner::contains_php( $code ) && ( in_array( $hash, $approved, true ) || ( $can_php && ( $approve || $code !== $saved ) ) ) ) {
				$hashes[] = $hash;
			}
		}

		if ( array() === $hashes ) {
			delete_post_meta( $post_id, self::HASHES_META );
		} else {
			update_post_meta( $post_id, self::HASHES_META, array_values( array_unique( $hashes ) ) );
		}
	}

	/**
	 * Save a text, or delete the meta when it is empty.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @param string $value   Value, without added slashes.
	 * @phpstan-param positive-int $post_id
	 */
	private static function store( int $post_id, string $key, string $value ): void {
		if ( '' === trim( $value ) ) {
			delete_post_meta( $post_id, $key );
			return;
		}

		update_post_meta( $post_id, $key, wp_slash( $value ) );
	}
}
