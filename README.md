![Easy Header Footer](https://ps.w.org/remove-wp-meta-tags/assets/banner-1544x500.png "Easy Header Footer")

# Easy Header Footer

A WordPress plugin to insert **header, body and footer code** such as Google
Analytics, Google Tag Manager or Meta Pixel, without editing the theme. It also
cleans up the page head, adds security headers, minifies HTML and defers
JavaScript.

[![WordPress plugin version](https://img.shields.io/wordpress/plugin/v/remove-wp-meta-tags?label=wordpress.org)](https://wordpress.org/plugins/remove-wp-meta-tags/)
[![Active installs](https://img.shields.io/wordpress/plugin/installs/remove-wp-meta-tags)](https://wordpress.org/plugins/remove-wp-meta-tags/)
[![Rating](https://img.shields.io/wordpress/plugin/stars/remove-wp-meta-tags)](https://wordpress.org/support/plugin/remove-wp-meta-tags/reviews/)
![WordPress](https://img.shields.io/badge/WordPress-5.6%2B-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
[![License: GPL v3](https://img.shields.io/badge/license-GPLv3-green)](license.txt)

**[📖 Documentation](docs/README.md)** ·
[Download on wordpress.org](https://wordpress.org/plugins/remove-wp-meta-tags/) ·
[Support forum](https://wordpress.org/support/plugin/remove-wp-meta-tags/) ·
[Changelog](CHANGELOG.md)

> [!IMPORTANT]
> Coming from version 3? Read
> [Update from version 3](docs/getting-started/update-from-3.md). PHP in single
> posts must be approved by an administrator.

## Features

**Add code**

- Header, body and footer code [for the whole site](docs/features/add-code.md)
  or [for one post](docs/features/single-post-code.md).
- [Snippets](docs/features/snippets.md) with a switch and rules for the
  pages, also inside the content or as a shortcode.
- [Safe mode](docs/settings/tools-tab.md#safe-mode) with a rescue link for when
  code breaks the site.
- Code for [AMP pages](docs/features/amp.md),
  [share links](docs/features/share-links.md) and, for developers,
  [PHP](docs/features/php-code.md).

**Clean up**

- [Remove tags](docs/settings/head-cleanup-tab.md) such as generator, RSD and
  shortlink, with a live preview.
- [Scripts and stylesheets](docs/settings/scripts-styles-tab.md): defer or
  async, no jQuery Migrate, no version in the address.
- [Minify HTML](docs/settings/minify-tab.md) with the CSS and JavaScript inside
  the page.

**Protect**

- [Security headers](docs/settings/security-tab.md): No-Sniff, frame protection,
  HSTS, referrer and permissions policy, and your own content security policy. Hide usernames from visitors.
- [Turn off](docs/settings/features-tab.md) XML-RPC, feeds and the REST API for
  visitors.

Everything is off until you turn it on.

## Requirements

- WordPress 5.6 or later.
- PHP 7.4 or later.

## Quick start

1. Go to **Plugins → Add New**, search for "Easy Header Footer", install and
   activate it.
2. Go to **Settings → Easy Header Footer**.
3. Paste your code in **Header Code** and click **Save Changes**.

More in the [quick start guide](docs/getting-started/quick-start.md).

## For developers

- [Hooks](docs/developers/hooks.md),
  [data reference](docs/developers/data-reference.md) and
  [security model](docs/developers/security.md).
- [AGENTS.md](AGENTS.md): project layout, rules and release steps.

```bash
npm ci && npm run build   # admin.min.css and admin.min.js
composer tools            # phpcs, phpcbf and PHPStan, once
composer check            # phpcs and PHPStan
composer fix              # phpcbf
npm run zip               # dist/remove-wp-meta-tags.zip
```

## Contributing

Bug reports and pull requests are welcome in the
[issues](https://github.com/iamsayan/remove-wp-meta-tags/issues). For code,
follow [AGENTS.md](AGENTS.md). Report security problems
[in private](docs/developers/security.md#report-a-security-problem).
