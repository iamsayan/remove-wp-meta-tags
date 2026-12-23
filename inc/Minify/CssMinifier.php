<?php
/**
 * Minifies inline CSS.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Minify;

defined( 'ABSPATH' ) || exit;

/**
 * Removes comments and needless spaces from CSS. Strings and url() stay as they are.
 */
final class CssMinifier {

	/**
	 * Minify CSS.
	 *
	 * @param string $css      CSS.
	 * @param bool   $comments Whether to remove comments.
	 */
	public static function minify( string $css, bool $comments ): string {
		$parts = preg_split( '~(\\\\.|"(?:[^"\\\\]|\\\\.)*+"|\'(?:[^\'\\\\]|\\\\.)*+\'|url\(\s*[^"\')\s][^)]*\)|/\*.*?\*/)~is', $css, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( false === $parts ) {
			return $css;
		}

		$output = '';
		foreach ( $parts as $index => $part ) {
			if ( 1 === $index % 2 ) {
				if ( $comments && 0 === strpos( $part, '/*' ) && 0 !== strpos( $part, '/*!' ) ) {
					// Between two words, a comment keeps them apart.
					$part = preg_match( '~[^\s{};,:()]$~', $output ) && ! preg_match( '~^[\s{};,:()]~', $parts[ $index + 1 ] ?? '' ) ? '/**/' : '';
				}
				$output .= $part;
				continue;
			}

			// Not before ":" (a :hover is not a:hover) or around + and - (calc()). The
			// space of an empty variable stays: "--name: ;".
			$text = preg_replace(
				array( '~[ \t\r\n\f]+~', '~(?<!:) (?=[{};,])~', '~([{};,]) ~', '~: (?![;}])~', '~\( ~', '~ \)~', '~;}~' ),
				array( ' ', '', '$1', ':', '(', ')', '}' ),
				$part
			) ?? $part;

			// The last ";" of a rule, when a comment was between it and the "}".
			$output  = '' !== $text && '}' === $text[0] ? (string) preg_replace( '~;$~D', '', $output ) : $output;
			$output .= $text;
		}

		return trim( $output );
	}
}
