<?php
/**
 * Placeholders for share links in the code.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Replaces [facebook_share_url] and similar placeholders.
 */
final class ShareLinks {

	/**
	 * Replace the placeholders with links that share the current post.
	 *
	 * @param string $code    Code.
	 * @param int    $post_id Post of the page, or 0 for the current one.
	 */
	public static function replace( string $code, int $post_id = 0 ): string {
		$post = get_post( $post_id );
		if ( false === strpos( $code, '_share_url]' ) || ! $post instanceof \WP_Post ) {
			return $code;
		}

		$link  = rawurlencode( (string) get_permalink( $post ) );
		$title = rawurlencode( wp_strip_all_tags( $post->post_title ) );
		$site  = rawurlencode( (string) get_option( 'blogname' ) );
		$image = get_the_post_thumbnail_url( $post, 'full' );
		$media = $image ? '&media=' . rawurlencode( $image ) : '';

		return str_replace(
			array( '[facebook_share_url]', '[twitter_share_url]', '[pinterest_share_url]', '[linkedin_share_url]' ),
			array(
				'https://www.facebook.com/sharer/sharer.php?u=' . $link,
				'https://twitter.com/intent/tweet?text=' . $title . '&url=' . $link,
				'https://www.pinterest.com/pin/create/button/?url=' . $link . $media . '&description=' . $title,
				'https://www.linkedin.com/shareArticle?mini=true&url=' . $link . '&title=' . $title . '&source=' . $site,
			),
			$code
		);
	}
}
