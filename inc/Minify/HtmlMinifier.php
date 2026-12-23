<?php
/**
 * Minifies an HTML page.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Minify;

defined( 'ABSPATH' ) || exit;

/**
 * A careful HTML minifier: it splits the page into scripts, styles, comments,
 * tags and text, and changes each part by its own rules. The contents of <pre>
 * and <textarea>, attribute values and data scripts such as JSON-LD stay as
 * they are.
 */
final class HtmlMinifier {

	private const TAG = '<[a-z/!](?:"[^"]*"|\'[^\']*\'|[^\'">])*+>';

	private const VOID_TAGS = 'area|base|br|col|embed|hr|img|input|link|meta|source|track|wbr';

	/**
	 * What to do.
	 *
	 * @var array<string, bool>
	 */
	private array $rules;

	/**
	 * Address of the site without scheme and path, as in "example.com:8080".
	 *
	 * @var string
	 */
	private string $host;

	/**
	 * Set the rules.
	 *
	 * @param array<string, bool> $rules Rules that are on: whitespace, inline, comments, inline_comments, void_slash, relative_urls, protocol_urls.
	 * @param string              $home  Address of the site.
	 */
	public function __construct( array $rules, string $home ) {
		$this->rules = array_filter( $rules );
		$this->host  = (string) preg_replace( '~^https?://([^/]+).*$~i', '$1', $home );
	}

	/**
	 * Minify a page.
	 *
	 * @param string $html Page.
	 * @return string Empty when the page could not be read.
	 */
	public function minify( string $html ): string {
		if ( array() === $this->rules ) {
			return $html;
		}

		$parts = preg_split(
			'~(<script\b[^>]*>.*?</script\s*>|<style\b[^>]*>.*?</style\s*>|<pre\b[^>]*>.*?</pre\s*>|<textarea\b[^>]*>.*?</textarea\s*>|<!--.*?-->)~is',
			$html,
			-1,
			PREG_SPLIT_DELIM_CAPTURE
		);
		if ( false === $parts ) {
			return '';
		}

		$html5  = 1 === preg_match( '~^\s*<!doctype html>~i', $html );
		$output = '';
		foreach ( $parts as $index => $part ) {
			$output .= 0 === $index % 2 ? $this->markup( $part, $html5 ) : $this->protected_part( $part, $html5 );
		}

		return $output;
	}

	/**
	 * A script, style, pre, textarea or comment.
	 *
	 * @param string $part  Part of the page.
	 * @param bool   $html5 Whether the page is HTML5.
	 */
	private function protected_part( string $part, bool $html5 ): string {
		if ( 0 === strpos( $part, '<!--' ) ) {
			return $this->is_on( 'comments' ) && ! $this->is_kept_comment( $part ) ? '' : $part;
		}

		if ( ! preg_match( '~^(' . self::TAG . ')(.*)(</[a-z]+\s*>)$~is', $part, $match ) ) {
			return $part;
		}

		list( , $open, $content, $close ) = $match;
		$name                             = strtolower( substr( $close, 2, 5 ) );
		$comment                          = $this->is_on( 'inline_comments' );

		if ( 'scrip' === $name && $this->is_on( 'inline' ) && $this->is_javascript( $open ) ) {
			$content = JsMinifier::minify( $content, $comment );
		} elseif ( 'style' === $name && $this->is_on( 'whitespace' ) && false === stripos( $open, 'amp-boilerplate' ) ) {
			$content = CssMinifier::minify( $content, $comment );
		}

		return $this->tag( $open, $html5 ) . $content . $close;
	}

	/**
	 * Tags and the text between them.
	 *
	 * @param string $markup Part of the page.
	 * @param bool   $html5  Whether the page is HTML5.
	 */
	private function markup( string $markup, bool $html5 ): string {
		$parts = preg_split( '~(' . self::TAG . ')~i', $markup, -1, PREG_SPLIT_DELIM_CAPTURE );
		if ( false === $parts ) {
			return $markup;
		}

		foreach ( $parts as $index => $part ) {
			if ( 1 === $index % 2 ) {
				$parts[ $index ] = $this->tag( $part, $html5 );
			} elseif ( $this->is_on( 'whitespace' ) ) {
				// One space stays: between inline elements it is visible.
				$parts[ $index ] = preg_replace( array( '~[ \t\r\f]*\n[ \t\r\n\f]*~', '~[ \t\f]{2,}~' ), array( "\n", ' ' ), $part ) ?? $part;
			}
		}

		return implode( '', $parts );
	}

	/**
	 * One tag.
	 *
	 * @param string $tag   Tag.
	 * @param bool   $html5 Whether the page is HTML5.
	 */
	private function tag( string $tag, bool $html5 ): string {
		if ( $html5 && $this->is_on( 'void_slash' ) && preg_match( '~^<(?:' . self::VOID_TAGS . ')\b~i', $tag ) ) {
			$tag = preg_replace( '~(?:\s+|(?<=["\'])|(?<=^<br)|(?<=^<hr)|(?<=^<wbr))/>$~i', '>', $tag ) ?? $tag;
		}

		if ( ! $this->is_on( 'relative_urls' ) && ! $this->is_on( 'protocol_urls' ) ) {
			return $tag;
		}

		if ( ! preg_match( '~^<(a|area|audio|embed|form|iframe|img|link|script|source|track|video)\b~i', $tag, $match ) ) {
			return $tag;
		}

		// Canonical, alternate and similar links must keep the full address.
		$name = strtolower( $match[1] );
		if ( 'link' === $name && ! preg_match( '~\srel=(["\']?)[^"\'>]*\b(?:stylesheet|preload|modulepreload|prefetch|icon|manifest)\b~i', $tag ) ) {
			return $tag;
		}

		return preg_replace_callback(
			'~(\s(href|src|srcset|imagesrcset|action|poster)=)(["\'])(.*?)\3~is',
			fn( array $attr ): string => $attr[1] . $attr[3] . $this->urls( $attr[4], in_array( $name, array( 'a', 'area', 'form' ), true ), false !== stripos( $attr[2], 'srcset' ) ) . $attr[3],
			$tag
		) ?? $tag;
	}

	/**
	 * Shorten the addresses in an attribute: one address, or a srcset list.
	 *
	 * @param string $value   Attribute value.
	 * @param bool   $is_link Whether the attribute is a link to follow, not a file to load.
	 * @param bool   $is_list Whether the attribute is a list of addresses.
	 */
	private function urls( string $value, bool $is_link, bool $is_list ): string {
		// An address can have commas in it. In a list, one that separates follows a
		// size ("2x,") or has a space after it.
		$start = $is_list ? '(^|,(?=\s)|\s[\d.]+[wxh],)' : '(^)';

		if ( $this->is_on( 'relative_urls' ) && '' !== $this->host ) {
			$value = preg_replace( '~' . $start . '(\s*)(?:https?:)?//' . preg_quote( $this->host, '~' ) . '/(?!/)~i', '$1$2/', $value ) ?? $value;
		}

		// Only http: goes. Without https:, a page opened over HTTP would load the
		// file unencrypted; and links to other sites may not have HTTPS.
		if ( $this->is_on( 'protocol_urls' ) && ! $is_link ) {
			$value = preg_replace( '~' . $start . '(\s*)http://~i', '$1$2//', $value ) ?? $value;
		}

		return $value;
	}

	/**
	 * Whether a comment has a meaning for browsers or other tools.
	 *
	 * @param string $comment Comment.
	 */
	private function is_kept_comment( string $comment ): bool {
		$keep = 1 === preg_match( '~^<!--(?:\[if\b|<!|!|\s*/?noptimize|\s*/?noindex|\s*/?googleo|\s*/?ko\b|\s*/?(?:mfunc|mclude|dynamic-cached-content)\b|/?\$|esi\b|#)~i', $comment )
			|| false !== strpos( $comment, '<![endif]' );

		/**
		 * Filters whether an HTML comment stays in the page.
		 *
		 * @since 4.0.0
		 * @param bool   $keep    Whether to keep it.
		 * @param string $comment The comment, with <!-- and -->.
		 */
		return (bool) apply_filters( 'ehf/keep_html_comment', $keep, $comment );
	}

	/**
	 * Whether a script tag holds JavaScript, not data or a template.
	 *
	 * @param string $open Opening tag.
	 */
	private function is_javascript( string $open ): bool {
		if ( ! preg_match( '~\stype=(["\']?)([^"\'\s>]*)\1~i', $open, $match ) ) {
			return true;
		}

		return 1 === preg_match( '~^(?:|module|(?:text|application)/(?:x-)?(?:java|ecma)script)$~i', $match[2] );
	}

	/**
	 * Whether a rule is on.
	 *
	 * @param string $rule Rule.
	 */
	private function is_on( string $rule ): bool {
		return isset( $this->rules[ $rule ] );
	}
}
