<?php
/**
 * Minifies inline JavaScript.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Minify;

defined( 'ABSPATH' ) || exit;

/**
 * Removes comments, indentation and empty lines from JavaScript.
 *
 * It reads the code piece by piece, so text in strings, template literals and
 * regular expressions is never taken for a comment. Line breaks stay: code
 * without semicolons needs them.
 */
final class JsMinifier {

	private const TOKENS = '~
		(?<comment>//(?:(?!\xE2\x80[\xA8\xA9])[^\n\r])*|/\*.*?\*/|<!--[^\n\r]*)
		|(?<string>"(?:[^"\\\\\n]|\\\\.)*+"|\'(?:[^\'\\\\\n]|\\\\.)*+\')
		|(?<tick>`)
		|(?<space>[ \t\r\n\f\v]+)
		|(?<word>[a-zA-Z0-9_$\x80-\xff]+)
		|(?<slash>/)
		|(?<step>\+\+|--)
		|(?<other>.)
	~xsA';

	/**
	 * Keywords after which "/" starts a regular expression.
	 */
	private const BEFORE_REGEX = array( 'return', 'typeof', 'case', 'in', 'of', 'delete', 'void', 'throw', 'new', 'do', 'else', 'instanceof', 'yield', 'await' );

	/**
	 * Minify JavaScript.
	 *
	 * @param string $js       JavaScript.
	 * @param bool   $comments Whether to remove comments.
	 * @return string The same code when it could not be read with certainty.
	 */
	public static function minify( string $js, bool $comments ): string {
		$length   = strlen( $js );
		$offset   = 0;
		$output   = '';
		$previous = '';

		while ( $offset < $length ) {
			if ( ! preg_match( self::TOKENS, $js, $match, PREG_UNMATCHED_AS_NULL, $offset ) ) {
				return $js;
			}
			$token = $match[0];

			if ( null !== $match['tick'] ) {
				// Template literals can hold code with more literals. Simple ones are
				// copied; code with nested ones is left alone.
				if ( ! preg_match( '~`(?:[^`\\\\$]|\\\\.|\$(?!\{)|\$\{[^`{}]*\})*+`~sA', $js, $literal, 0, $offset ) ) {
					return $js;
				}
				$token    = $literal[0];
				$previous = '`';
			} elseif ( null !== $match['slash'] && '}' === $previous ) {
				// After a block it starts a regular expression, after an object it divides.
				return $js;
			} elseif ( null !== $match['slash'] && self::starts_regex( $previous, substr( $js, $offset, 500 ) ) ) {
				if ( ! preg_match( '~/(?:[^/\\\\\[\n]|\\\\.|\[(?:[^\]\\\\\n]|\\\\.)*+\])++/[a-z]*~iA', $js, $regex, 0, $offset ) ) {
					return $js;
				}
				$token    = $regex[0];
				$previous = '/regex/';
			} elseif ( null === $match['comment'] && null === $match['space'] ) {
				$previous = $token;
			}

			$offset += strlen( $token );

			if ( null !== $match['comment'] ) {
				if ( $comments && 0 !== strpos( $token, '/*!' ) && 0 !== strpos( $token, '/*@' ) && 0 !== strpos( $token, '//#' ) ) {
					// A comment separates words, and one with a line break ends a statement.
					$token = false !== strpos( $token, "\n" ) ? "\n" : ( 0 === strpos( $token, '/*' ) ? ' ' : '' );
				}
				$output = '' === trim( $token ) ? self::add_space( $output, $token ) : $output . $token;
			} elseif ( null !== $match['space'] ) {
				$output = self::add_space( $output, $token );
			} else {
				$output .= $token;
			}
		}

		return rtrim( $output );
	}

	/**
	 * Add one space or line break, and no second one after another.
	 *
	 * @param string $output Code so far.
	 * @param string $space  Spaces to add.
	 */
	private static function add_space( string $output, string $space ): string {
		$last = substr( $output, -1 );
		if ( '' === $space || '' === $output || "\n" === $last ) {
			return $output;
		}

		if ( false === strpbrk( $space, "\n\r" ) ) {
			return ' ' === $last ? $output : $output . ' ';
		}

		return rtrim( $output, ' ' ) . "\n";
	}

	/**
	 * Whether a "/" after a token starts a regular expression.
	 *
	 * @param string $previous Last token that is not a space or comment.
	 * @param string $rest     Code from the "/" on.
	 */
	private static function starts_regex( string $previous, string $rest ): bool {
		// After ")", it is a division, except in: if ( a ) /b/.test( c ).
		if ( ')' === $previous ) {
			return 1 === preg_match( '~^/[^/\n]+/[a-z]*\s*\.\s*(?:test|exec)\b~i', $rest );
		}

		if ( '' === $previous || in_array( $previous, self::BEFORE_REGEX, true ) ) {
			return true;
		}

		return 1 === preg_match( '~^[(,=:\[!&|?{;+\-*%<>\~^]$~', $previous );
	}
}
