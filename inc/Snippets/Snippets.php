<?php
/**
 * Saves and reads the snippets.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Snippets;

use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;

defined( 'ABSPATH' ) || exit;

/**
 * Snippets: pieces of code with a name, a switch and rules for where they show.
 *
 * This class is the only way they are saved. Callers check first that the user
 * may add code.
 *
 * @phpstan-type Snippet array{id: string, name: string, code: string, place: string, paragraph: int, priority: int, active: bool, where: string, kinds: string[], ids: int[], terms: string[], paths: string[], visitors: string, device: string, php_approved: string}
 */
final class Snippets {

	/**
	 * Name of the option that holds all snippets.
	 */
	public const OPTION = 'ehf_snippets';

	/**
	 * Places next to those of PostCode.
	 */
	public const BEFORE_CONTENT = 'before_content';
	public const AFTER_CONTENT  = 'after_content';
	public const IN_CONTENT     = 'paragraph';
	public const SHORTCODE      = 'shortcode';

	public const EVERYWHERE = 'everywhere';
	public const ONLY       = 'only';
	public const EXCEPT     = 'except';

	/**
	 * Kinds of pages a rule can name, next to "type:" and a post type.
	 */
	public const KINDS = array( 'front', 'blog', 'archive', 'search', '404', 'shop', 'cart', 'checkout', 'thankyou', 'account' );

	/**
	 * A new snippet.
	 *
	 * @return Snippet
	 */
	public static function blank(): array {
		return array(
			'id'           => '',
			'name'         => '',
			'code'         => '',
			'place'        => PostCode::HEADER,
			'paragraph'    => 2,
			'priority'     => 10,
			'active'       => true,
			'where'        => self::EVERYWHERE,
			'kinds'        => array(),
			'ids'          => array(),
			'terms'        => array(),
			'paths'        => array(),
			'visitors'     => 'all',
			'device'       => 'all',
			'php_approved' => '',
		);
	}

	/**
	 * The places a snippet can go.
	 *
	 * @return string[]
	 */
	public static function places(): array {
		return array_merge( PostCode::places(), array( self::BEFORE_CONTENT, self::AFTER_CONTENT, self::IN_CONTENT, self::SHORTCODE ) );
	}

	/**
	 * All snippets by ID, in the order they were added.
	 *
	 * @return array<string, Snippet>
	 */
	public static function all(): array {
		$saved    = get_option( self::OPTION, array() );
		$snippets = array();
		foreach ( is_array( $saved ) ? $saved : array() as $snippet ) {
			if ( is_array( $snippet ) && self::is_id( $snippet['id'] ?? null ) ) {
				$approved = $snippet['php_approved'] ?? '';
				$clean    = self::sanitize( $snippet );

				$clean['id']              = $snippet['id'];
				$clean['php_approved']    = is_string( $approved ) ? $approved : '';
				$snippets[ $clean['id'] ] = $clean;
			}
		}

		return $snippets;
	}

	/**
	 * One snippet.
	 *
	 * @param string $id Snippet ID.
	 * @return Snippet|null
	 */
	public static function get( string $id ): ?array {
		return self::all()[ $id ] ?? null;
	}

	/**
	 * Save a snippet from a form.
	 *
	 * @param string $id      Snippet ID, or '' for a new one.
	 * @param mixed  $input   Values, without added slashes.
	 * @param bool   $can_php Whether the user may add PHP.
	 * @param bool   $approve Whether the user approved PHP that was already saved.
	 * @return bool False when PHP was left out because the user may not add it.
	 */
	public static function save( string $id, $input, bool $can_php, bool $approve = false ): bool {
		$all  = self::all();
		$id   = isset( $all[ $id ] ) ? $id : self::new_id();
		$sent = self::sanitize( $input );

		$all[ $id ] = self::with_approval( $sent, $all[ $id ] ?? self::blank(), $can_php, $approve );

		$all[ $id ]['id'] = $id;
		self::store( $all );

		return $all[ $id ]['code'] === $sent['code'];
	}

	/**
	 * Replace all snippets with imported ones.
	 *
	 * @param mixed $input   Snippets from an export.
	 * @param bool  $can_php Whether the user may add PHP.
	 * @return bool False when PHP was left out because the user may not add it.
	 */
	public static function import( $input, bool $can_php ): bool {
		$saved    = self::all();
		$new      = array();
		$complete = true;
		foreach ( is_array( $input ) ? $input : array() as $snippet ) {
			if ( ! is_array( $snippet ) ) {
				continue;
			}
			$sent     = self::sanitize( $snippet );
			$id       = self::is_id( $snippet['id'] ?? null ) && ! isset( $new[ $snippet['id'] ] ) ? $snippet['id'] : self::new_id();
			$clean    = self::with_approval( $sent, $saved[ $id ] ?? self::blank(), $can_php, false );
			$complete = $complete && $clean['code'] === $sent['code'];

			$clean['id'] = $id;
			$new[ $id ]  = $clean;
		}
		self::store( $new );

		return $complete;
	}

	/**
	 * The snippets for an export: without the approval of PHP, which is only
	 * valid on this site.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function export(): array {
		return array_map( static fn( array $snippet ): array => array_diff_key( $snippet, array( 'php_approved' => '' ) ), array_values( self::all() ) );
	}

	/**
	 * Turn a snippet on or off.
	 *
	 * @param string $id     Snippet ID.
	 * @param bool   $active Whether to turn it on.
	 */
	public static function set_active( string $id, bool $active ): void {
		$all = self::all();
		if ( isset( $all[ $id ] ) ) {
			$all[ $id ]['active'] = $active;
			self::store( $all );
		}
	}

	/**
	 * Delete a snippet.
	 *
	 * @param string $id Snippet ID.
	 */
	public static function delete( string $id ): void {
		$all = self::all();
		unset( $all[ $id ] );
		self::store( $all );
	}

	/**
	 * Whether the snippet has PHP that is not approved, so it does not run.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	public static function needs_approval( array $snippet ): bool {
		return PhpRunner::contains_php( $snippet['code'] ) && PhpRunner::hash( $snippet['code'] ) !== $snippet['php_approved'];
	}

	/**
	 * Decide about the PHP in new code: refuse it, approve it, or keep the
	 * approval it had.
	 *
	 * @param array $snippet New values.
	 * @param array $saved   Saved values.
	 * @param bool  $can_php Whether the user may add PHP.
	 * @param bool  $approve Whether the user approved PHP that was already saved.
	 * @phpstan-param Snippet $snippet
	 * @phpstan-param Snippet $saved
	 * @return Snippet
	 */
	private static function with_approval( array $snippet, array $saved, bool $can_php, bool $approve ): array {
		$changed = $snippet['code'] !== $saved['code'];
		if ( $changed && ! $can_php && PhpRunner::contains_php( $snippet['code'] ) ) {
			$snippet['code'] = $saved['code'];
			$changed         = false;
		}

		$snippet['php_approved'] = $changed ? '' : $saved['php_approved'];
		if ( $can_php && ( $changed || $approve ) && PhpRunner::contains_php( $snippet['code'] ) ) {
			$snippet['php_approved'] = PhpRunner::hash( $snippet['code'] );
		}

		return $snippet;
	}

	/**
	 * Turn any input into a valid snippet, without ID and approval.
	 *
	 * @param mixed $input Values.
	 * @return Snippet
	 */
	private static function sanitize( $input ): array {
		$input   = is_array( $input ) ? $input : array();
		$snippet = self::blank();
		$text    = static fn( string $key ): string => isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';
		$choice  = static fn( string $key, array $choices ): string => in_array( $text( $key ), $choices, true ) ? $text( $key ) : $choices[0];

		$snippet['name']      = sanitize_text_field( $text( 'name' ) );
		$snippet['code']      = str_replace( "\r\n", "\n", wp_check_invalid_utf8( $text( 'code' ) ) );
		$snippet['place']     = $choice( 'place', self::places() );
		$snippet['priority']  = is_numeric( $text( 'priority' ) ) ? min( 99999, max( 0, (int) $text( 'priority' ) ) ) : 10;
		$snippet['paragraph'] = is_numeric( $text( 'paragraph' ) ) ? min( 999, max( 1, (int) $text( 'paragraph' ) ) ) : 2;
		$snippet['active']    = ! empty( $input['active'] );
		$snippet['where']     = $choice( 'where', array( self::EVERYWHERE, self::ONLY, self::EXCEPT ) );
		$snippet['visitors']  = $choice( 'visitors', array( 'all', 'in', 'out' ) );
		$snippet['device']    = $choice( 'device', array( 'all', 'desktop', 'mobile' ) );

		$snippet['kinds'] = array_values(
			array_filter(
				self::items( $input['kinds'] ?? array(), '/,/' ),
				static fn( string $kind ): bool => in_array( $kind, self::KINDS, true ) || 1 === preg_match( '/^type:[a-z0-9_-]+$/', $kind )
			)
		);
		$snippet['ids']   = array_values( array_filter( array_map( 'absint', self::items( $input['ids'] ?? array(), '/[\s,]+/' ) ) ) );
		$snippet['terms'] = array_values( array_filter( array_map( 'sanitize_title', self::items( $input['terms'] ?? array(), '/[\r\n,]+/' ) ) ) );
		$snippet['paths'] = array_values( array_unique( array_filter( array_map( array( Rules::class, 'clean_path' ), self::items( $input['paths'] ?? array(), '/[\r\n]+/' ) ) ) ) );

		return $snippet;
	}

	/**
	 * A list, from an array or a text.
	 *
	 * @param mixed  $value     Array or text.
	 * @param string $separator Regular expression that splits a text.
	 * @return string[]
	 */
	private static function items( $value, string $separator ): array {
		$items = is_array( $value ) ? array_filter( $value, 'is_scalar' ) : (array) preg_split( $separator, is_scalar( $value ) ? (string) $value : '' );
		$items = array_map( static fn( $item ): string => trim( (string) $item ), $items );

		return array_values( array_unique( array_filter( $items, static fn( string $item ): bool => '' !== $item ) ) );
	}

	/**
	 * Whether a value is a snippet ID.
	 *
	 * @param mixed $id Value.
	 * @phpstan-assert-if-true string $id
	 */
	private static function is_id( $id ): bool {
		return is_string( $id ) && 1 === preg_match( '/^s[a-f0-9]{8}$/D', $id );
	}

	/**
	 * An ID for a new snippet. The letter keeps PHP from reading it as a number.
	 */
	private static function new_id(): string {
		return 's' . substr( md5( wp_generate_uuid4() ), 0, 8 );
	}

	/**
	 * Save all snippets.
	 *
	 * @param array<string, Snippet> $snippets Snippets.
	 */
	private static function store( array $snippets ): void {
		update_option( self::OPTION, array_values( $snippets ) );
	}
}
