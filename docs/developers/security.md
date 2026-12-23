# Security model

> [!TIP]
> **In short:** this plugin prints code on purpose, so it is strict about who
> may add that code.

## Who can do what

| Action | Needs |
| --- | --- |
| Open and save the settings, export, import, reset | `manage_options` |
| Turn safe mode on or off, make a new rescue link | `manage_options` |
| Turn safe mode on with the rescue link | The key in the link |
| Change site-wide code and snippets | `manage_options` and `unfiltered_html` |
| Change the code of a post | `edit_post` for that post and `unfiltered_html` |
| Turn on PHP, add or approve PHP | `manage_options` and `unfiltered_html`; file editing not turned off; no `EHF_DISABLE_PHP` |

`unfiltered_html` is what WordPress itself asks before someone may add JavaScript. Administrators and editors have it; on multisite only super admins. Authors never have it.

When a user may not change a value, the saved value stays and the rest of the form is saved.

## Why eval()

PHP inside your code runs with `eval()`, as in other plugins for code snippets. The alternative, writing the code to a file and loading it, is not safer: the web server would need to write PHP files. What matters is who can add the code, so:

- It is off until an administrator turns on **Run PHP Code**.
- Only users who could also edit plugin files may add PHP.
- Code that is not approved never runs.
- Nothing from a visitor or a request is ever put into the code.
- `EHF_DISABLE_PHP` in `wp-config.php` turns it off for good.

## PHP approval

PHP runs only when its SHA-256 hash is approved. The hash is saved when someone who may add PHP writes or changes the code, or approves it. If the code changes in any other way, such as directly in the database, the hash no longer matches and the PHP is removed from the page.

Site-wide code on a single site needs no hash: only administrators could ever save it. On multisite it does. Snippets always need it.

## Requests

- Every form and AJAX request checks a nonce and the capability.
- Only the rescue link is open to visitors. It needs a random key of 40 characters, asks before it does anything, and can only turn safe mode on.
- The shortcode prints only snippets with the place **Shortcode**. Anyone who can write posts can use it.
- An import goes through the same checks as the settings form and accepts only known keys. The limit is 1 MB.
- The plugin makes no requests to other servers.

## Report a security problem

Do not open a public issue. Use the [contact form of the author](https://www.sayandatta.co.in/contact/).

---

**Related:** [PHP code](../features/php-code.md) · [Data reference](data-reference.md)
