# Hooks

> [!TIP]
> **In short:** change what the plugin prints or saves from your own plugin or
> theme. New hooks start with `ehf/`.

Add this code to a small plugin or the `functions.php` of a child theme.

## Actions

### ehf/loaded

Runs when the plugin is ready. No parameters.

## Filters

### ehf/code

The code printed in one place, after PHP ran and the share links were replaced. Runs once for the site-wide and post code together, and once for each snippet that shows.

| Parameter | Type | |
| --- | --- | --- |
| `$code` | string | Code of the site and the post. |
| `$place` | string | `header`, `body_open` or `footer`. For snippets also `before_content`, `after_content`, `paragraph` or `shortcode`. |
| `$post_id` | int | Current post, or 0. |

```php
// No tracking for administrators.
add_filter( 'ehf/code', function ( $code, $place ) {
	return 'header' === $place && current_user_can( 'manage_options' ) ? '' : $code;
}, 10, 2 );
```

### ehf/show_snippet

Whether a [snippet](../features/snippets.md) shows on the current page. Parameters: `$show` (bool, from its rules), `$snippet` (array, with `id`, `name`, `place` and its rules).

```php
// Never show snippets to administrators.
add_filter( 'ehf/show_snippet', function ( $show ) {
	return $show && ! current_user_can( 'manage_options' );
} );
```

### ehf/security_headers

The headers to send, as `name => value`.

```php
add_filter( 'ehf/security_headers', function ( $headers ) {
	$headers['Cross-Origin-Opener-Policy'] = 'same-origin-allow-popups';
	return $headers;
} );
```

### ehf/minify

Whether the current page is minified (bool).

```php
// Leave the checkout alone.
add_filter( 'ehf/minify', function ( $minify ) {
	return function_exists( 'is_checkout' ) && is_checkout() ? false : $minify;
} );
```

### ehf/keep_html_comment

Whether an HTML comment stays. Parameters: `$keep` (bool), `$comment` (string, with `<!--` and `-->`).

```php
add_filter( 'ehf/keep_html_comment', function ( $keep, $comment ) {
	return $keep || false !== strpos( $comment, 'my-marker' );
}, 10, 2 );
```

### ehf/meta_box_post_types

Post types with the **Easy Header Footer** box (string[]). Default: all public post types. Return an empty array for none.

```php
add_filter( 'ehf/meta_box_post_types', function () {
	return array( 'page' );
} );
```

### ehf/sanitize_settings

The settings before they are saved. Parameters: `$settings` (array), `$input` (what was sent; do not trust it).

> [!WARNING]
> Values you add here are saved as they are. Sanitize them.

### ehf_disable_wp_rest_api_error

The message visitors get while **Disable REST API for Visitors** is on (string).

### ehf_plugin_show_sticky_notice

Return `true` to hide the request for a review. (The name says "show", but it has always hidden the notice.)

### ehf_plugin_show_sticky_donate_notice

Return `true` to hide the request for a donation.

---

**Related:** [Data reference](data-reference.md) · [Security model](security.md)
