# PHP code

> [!TIP]
> **In short:** developers can use PHP in the code, for example to print
> something only on the front page. It is off by default.

> [!CAUTION]
> PHP code can do anything on your site, and a mistake can break pages. For larger work, write a small plugin or use a child theme.

## Turn it on

1. Go to **Settings → Easy Header Footer** and open the **Advanced** tab.
2. Turn on **Run PHP Code**.
3. Click **Save Changes**.

## Example

Write PHP between tags, as in a theme file:

```php
<?php if ( is_front_page() ) : ?>
	<meta name="example-verification" content="…">
<?php endif; ?>
```

## When PHP does not run

- **Run PHP Code** is off.
- The code is not approved (see below).
- `wp-config.php` has `define( 'EHF_DISABLE_PHP', true );`.
- The server forbids `eval()` with the Suhosin extension. The **Advanced** tab then says so. `disable_functions` in `php.ini` does not affect it: `eval` is a part of the PHP language, not a function.

PHP that does not run is removed. Visitors never see it; the HTML around it is still printed.

If your code has an error, the rest of the page still loads. A few errors cannot be caught, such as adding a function that already exists or using all memory. They stop the page; turn on [safe mode](../settings/tools-tab.md#safe-mode) then. With `WP_DEBUG` on, the error is in the PHP error log.

## Who can add PHP

Administrators who can add unfiltered HTML, when file editing is not turned off with `DISALLOW_FILE_EDIT` or `DISALLOW_FILE_MODS`. PHP saved before file editing was turned off keeps running.

## Approve PHP in an older post

Before version 4.0, authors could add PHP to a post. That code does not run until an administrator approves it.

1. Open **Settings → Easy Header Footer → Tools** and find posts with **Not approved**.
2. Open the post and **read the code** in the **Easy Header Footer** box.
3. If you trust it, check **I have read the code. Let its PHP run.**
4. Update the post.

Updating the post without the check mark does not approve the code. PHP that an administrator writes or changes is approved when they save it.

### On multisite

PHP in the site-wide code of a site needs approval too. A super admin reads the code, turns **Run PHP Code** off and saves, then turns it on and saves again.

---

**Related:** [Advanced tab](../settings/advanced-tab.md) · [Security model](../developers/security.md)
