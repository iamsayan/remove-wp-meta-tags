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
		$parts = preg_split( '~("(?:[^"\\\\]|\\\\.)*+"|\'(?:[^\'\\\\]|\\\\.)*+\'|url\(\s*[^"\')\s][^)]*\)|/\*.*?\*/)~is', $css, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( false === $parts ) {
			return $css;
		}

		$output = '';
		foreach ( $parts as $index => $part ) {
			if ( 1 === $index % 2 ) {
				$is_comment = 0 === strpos( $part, '/*' );
				$output    .= $is_comment && $comments && 0 !== strpos( $part, '/*!' ) ? '' : $part;
				continue;
			}

			// Not before ":" (a :hover is not a:hover) or around + and - (calc()).
			$output .= preg_replace(
				array( '~[ \t\r\n\f]+~', '~ ?([{};,]) ?~', '~: ~', '~\( ~', '~ \)~', '~;}~' ),
				array( ' ', '$1', ':', '(', ')', '}' ),
				$part
			);
		}

		return trim( $output );
	}
}
