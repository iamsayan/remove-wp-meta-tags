# Update from version 3

> [!TIP]
> **In short:** your settings and codes are kept. Check two things after the
> update: PHP in single posts, and who may add code.

Version 4.0 is a complete rewrite. It fixes security problems, so some code runs only after you approve it.

## Before you update

- Check that your site has WordPress 5.6 and PHP 7.4 or later.
- Make a backup, as before every large update.

## After you update

1. Go to **Settings → Easy Header Footer → Tools**.
2. Look through **Posts with Their Own Code**. Before 4.0, authors could add code there. Remove what you do not know.
3. If a post shows **Not approved**, its PHP does not run. [Approve it](../features/php-code.md#approve-php-in-an-older-post) if you need it.
4. Clear your cache and look at your site.

## What works differently

| Before | Now |
| --- | --- |
| Authors saw the **Easy Header Footer** box in the editor. | Only users who can add unfiltered HTML see it: administrators and editors, and on multisite super admins. |
| PHP of a post ran, whoever saved it. | It runs only after an administrator approves it. |
| On multisite, the administrator of each site could add code and PHP. | Only super admins can. PHP saved before must be approved. |
| PHP was printed in the page when PHP was off. | It is removed. |
| `X-Frame-Options: ALLOW-FROM` | `Content-Security-Policy: frame-ancestors` |
| Uninstall always deleted the settings. | It keeps them, unless you turn on **Delete Data on Uninstall**. |
| Setting for multibyte encoding in the minifier | Gone. Every character is safe now. |

Some settings [moved to another tab](../settings/overview.md#settings-that-moved-in-version-40).

---

**Related:** [Changelog](../help/changelog.md) · [Security model](../developers/security.md)
