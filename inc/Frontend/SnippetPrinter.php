<?php
/**
 * Prints the snippets.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

use Ehf\Service;
use Ehf\Settings\Options;
use Ehf\Snippets\Rules;
use Ehf\Snippets\Snippets;
use Ehf\Support\PhpRunner;
use Ehf\Support\PostCode;
use Ehf\Support\SafeMode;

defined( 'ABSPATH' ) || exit;

/**
 * Adds each snippet that is on to the pages its rules allow.
 *
 * @phpstan-import-type Snippet from Snippets
 */
final class SnippetPrinter implements Service {

	/**
	 * Name of the shortcode.
	 */
	public const SHORTCODE = 'ehf_snippet';

	/**
	 * The hook of each place outside the content.
	 */
	private const HOOKS = array(
		PostCode::HEADER => 'wp_head',
		PostCode::BODY   => 'wp_body_open',
		PostCode::FOOTER => 'wp_footer',
	);

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Runs or removes PHP in the code.
	 *
	 * @var PhpRunner
	 */
	private PhpRunner $runner;

	/**
	 * Set the settings and the PHP runner.
	 *
	 * @param Options   $options Saved settings.
	 * @param PhpRunner $runner  Runs or removes PHP in the code.
	 */
	public function __construct( Options $options, PhpRunner $runner ) {
		$this->options = $options;
		$this->runner  = $runner;
	}

	/**
	 * Add the hooks the snippets need.
	 */
	public function register(): void {
		add_shortcode( self::SHORTCODE, array( $this, 'shortcode' ) );

		if ( is_admin() || SafeMode::is_on() ) {
			return;
		}

		$in_content = false;
		foreach ( Snippets::all() as $snippet ) {
			if ( ! self::is_ready( $snippet ) ) {
				continue;
			}

			$hook = self::HOOKS[ $snippet['place'] ] ?? '';
			if ( '' !== $hook ) {
				add_action(
					$hook,
					function () use ( $snippet ): void {
						echo $this->code( $snippet ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML and JavaScript of users with "unfiltered_html"; see Admin\SnippetsTab.
					},
					$snippet['priority']
				);
			} elseif ( Snippets::SHORTCODE !== $snippet['place'] ) {
				$in_content = true;
			}
		}

		if ( $in_content ) {
			// After WordPress made the paragraphs and ran the shortcodes.
			add_filter( 'the_content', array( $this, 'content' ), 20 );
		}
	}

	/**
	 * The [ehf_snippet id="…"] shortcode. Only snippets with the place
	 * "Shortcode": who writes a post cannot print others.
	 *
	 * @param mixed $attributes Attributes.
	 */
	public function shortcode( $attributes ): string {
		$id      = is_array( $attributes ) && isset( $attributes['id'] ) ? (string) $attributes['id'] : '';
		$snippet = is_admin() || SafeMode::is_on() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ? null : Snippets::get( $id );

		return null !== $snippet && Snippets::SHORTCODE === $snippet['place'] && self::is_ready( $snippet ) ? $this->code( $snippet ) : '';
	}

	/**
	 * Add snippets to the content of a single post or page.
	 *
	 * @param mixed $content Content.
	 * @return mixed
	 */
	public function content( $content ) {
		// Only the post of the page: not other posts listed on it, and not the
		// text WordPress or an SEO plugin takes for an excerpt.
		if ( ! is_string( $content ) || ! is_singular() || ! in_the_loop() || ! is_main_query() || get_the_ID() !== get_queried_object_id() || doing_filter( 'get_the_excerpt' ) || post_password_required() ) {
			return $content;
		}

		$snippets = array_filter( Snippets::all(), static fn( array $snippet ): bool => self::is_ready( $snippet ) && ! isset( self::HOOKS[ $snippet['place'] ] ) && Snippets::SHORTCODE !== $snippet['place'] );
		$order    = array_flip( array_keys( $snippets ) );
		uasort( $snippets, static fn( array $a, array $b ): int => array( $a['priority'], $order[ $a['id'] ] ) <=> array( $b['priority'], $order[ $b['id'] ] ) );

		$before = '';
		$after  = '';
		$inside = array();
		foreach ( $snippets as $snippet ) {
			$code = $this->code( $snippet );
			if ( Snippets::BEFORE_CONTENT === $snippet['place'] ) {
				$before .= $code;
			} elseif ( Snippets::AFTER_CONTENT === $snippet['place'] ) {
				$after .= $code;
			} else {
				$inside[ $snippet['paragraph'] ] = ( $inside[ $snippet['paragraph'] ] ?? '' ) . $code;
			}
		}

		return $before . self::after_paragraphs( $content, array_filter( $inside ) ) . $after;
	}

	/**
	 * Add code after paragraphs. Paragraphs in quotes, lists, tables and the like
	 * do not count. Content with fewer paragraphs stays as it is.
	 *
	 * @param string             $content Content.
	 * @param array<int, string> $codes   Code by number of the paragraph.
	 */
	public static function after_paragraphs( string $content, array $codes ): string {
		if ( array() === $codes ) {
			return $content;
		}

		$containers = 'blockquote|table|ul|ol|dl|figure|aside|details|button';
		$found      = preg_match_all( '~<!--.*?-->|<(script|style|pre|textarea|template|svg)\b.*?</\1\s*>|<(/?)(p|' . $containers . ')(?=[\s/>])[^>]*>~is', $content, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
		if ( ! $found ) {
			return $content;
		}

		$output = '';
		$start  = 0;
		$depth  = 0;
		$number = 0;
		foreach ( $tags as $tag ) {
			if ( ! isset( $tag[3] ) ) {
				continue;
			}

			$closes = '/' === ( $tag[2][0] ?? '' );
			if ( 'p' !== strtolower( $tag[3][0] ) ) {
				$depth = max( 0, $depth + ( $closes ? -1 : 1 ) );
			} elseif ( $closes && 0 === $depth ) {
				++$number;
				if ( isset( $codes[ $number ] ) ) {
					$end     = $tag[0][1] + strlen( $tag[0][0] );
					$output .= substr( $content, $start, $end - $start ) . "\n" . $codes[ $number ];
					$start   = $end;
				}
			}
		}

		return $output . substr( $content, $start );
	}

	/**
	 * Whether a snippet is on and has code.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	private static function is_ready( array $snippet ): bool {
		return $snippet['active'] && '' !== trim( $snippet['code'] );
	}

	/**
	 * The code of a snippet for this page, or '' when its rules do not allow it.
	 *
	 * @param array $snippet Snippet.
	 * @phpstan-param Snippet $snippet
	 */
	private function code( array $snippet ): string {
		if ( is_feed() || is_robots() || is_trackback() ) {
			return '';
		}

		// A post can leave out all code that is not its own.
		$post_id = is_singular() ? get_queried_object_id() : 0;
		$show    = Rules::matches( $snippet ) && ( ! $post_id || ! isset( self::HOOKS[ $snippet['place'] ] ) || ! PostCode::overrides( $post_id, $snippet['place'] ) );

		/**
		 * Filters whether a snippet shows on the current page.
		 *
		 * @since 4.0.0
		 * @param bool  $show    Whether to print it, from its rules.
		 * @param array $snippet The snippet.
		 */
		if ( ! apply_filters( 'ehf/show_snippet', $show, $snippet ) ) {
			return '';
		}

		$code = ShareLinks::replace( $this->runner->post_code( $snippet['code'], array( $snippet['php_approved'] ) ), $post_id );

		/** This filter is documented in inc/Frontend/CodeInjector.php */
		$code = (string) apply_filters( 'ehf/code', $code, $snippet['place'], $post_id );

		if ( OutputBuffer::is_active() && $this->options->enabled( 'rm_meta_viewport_cb' ) ) {
			$code = OutputBuffer::keep_viewport( $code );
		}

		return '' === trim( $code ) ? '' : $code . "\n";
	}
}
