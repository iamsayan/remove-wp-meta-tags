# AGENTS.md

Guide for AI coding agents (and humans) working on **Easy Header Footer**, a WordPress plugin that adds code to the header, body and footer, cleans up the page head, sends security headers and minifies HTML.

- Slug / text domain: `remove-wp-meta-tags`
- PHP namespace: `Ehf\` (PSR-4, mapped to `inc/`)
- Hook prefix: `ehf/`
- Requirements: WordPress 5.6+, PHP 7.4+
- Released to wordpress.org by `.github/workflows/deploy.yml` when a GitHub release (not a pre-release) is published.

## Project layout

```
remove-wp-meta-tags.php   Bootstrap: constants, requirement check, autoloader, Plugin
uninstall.php             Keeps the settings unless "Delete Data on Uninstall" is on
inc/
  Plugin.php              Creates the services a request needs; each has register()
  Lifecycle.php           Activation, deactivation, update steps
  Settings/Schema.php     Every setting: type, default, allowed values
  Settings/Options.php    Reads settings
  Settings/Sanitizer.php  The only way settings are saved (form, AJAX, import)
  Snippets/               Snippets (saves them), Rules (on which pages they show)
  Support/                Permissions, SafeMode, PhpRunner (runs or removes PHP), PostCode (post meta), Docs (links)
  Frontend/               What visitors get: code, cleanup, headers, assets, output buffer
  Minify/                 HTML, CSS and JavaScript minifiers; no WordPress hooks except one filter
  Admin/Layout.php        Tabs, sections, labels and help texts of the settings screen
  Admin/                  Settings page, fields, tools, meta box, notices
templates/                Markup of the settings screen; snippets.php is its Snippets tab
assets/                   admin.sass and admin.js, with the committed .min files that are loaded
docs/                     User documentation, also a Docsify site; not shipped
vendor/                   Committed Composer autoloader, no packages
tools/                    phpcs, phpcbf and PHPStan with their own composer.json; not shipped
```

## Build and check

```bash
npm ci && npm run build       # after editing admin.sass or admin.js; commit the .min files
composer dump-autoload        # after adding or renaming a class
composer tools                # once: install the linters
composer check                # phpcs and PHPStan level 8; both must be clean, there is no baseline
composer fix                  # phpcbf
composer pot                  # after changing a text
python3 .github/scripts/check-docs-links.py
```

There is no automated test suite. Test by hand on a local site, as administrator, editor and author.

## Rules

- **Who may add code:** ask `Permissions::edit_code()` for HTML and JavaScript and `Permissions::run_php()` for PHP. Never `manage_options` alone: on multisite, site administrators have it.
- **PHP runs only through `PhpRunner`.** It needs an approved hash for posts, and for all code on multisite. Approval is a choice of the user, never a side effect of another save. PHP that may not run is removed, never printed.
- **Settings are saved only through `Sanitizer`.** A value the user may not change keeps its saved value. Snippets are saved only through `Snippets`.
- **Option keys, saved values, post meta keys and hooks are public.** Never rename them. Moving a field in `Layout` is safe.
- **Backslashes:** settings are stored unslashed; `PostCode::store()` slashes post meta because WordPress removes one level. Do not add `stripslashes()`.
- **Hook callbacks** take untyped parameters with defaults after the first: other plugins run core hooks with fewer arguments.
- **Safe mode** must turn off everything that can break a page. Check `SafeMode::is_on()` when you add such a feature.
- **Output buffer:** there is one, in `OutputBuffer`. It must return the original page when anything fails.
- **Minifiers:** when in doubt, leave the text as it is. A larger page is better than a broken one.
- **Admin script:** no jQuery, no libraries. The form must also save without JavaScript.
- **PHP 7.4 syntax:** no union types, `match`, nullsafe, named arguments or enums.

## Keep everything in sync

Do this in the same change as the code.

| When you change… | Also update |
| --- | --- |
| Anything users can notice | The changelog in `CHANGELOG.md`, `readme.txt` and `docs/help/changelog.md` |
| A setting (label, help, default, choices) | Its page in `docs/settings/`, and `docs/developers/data-reference.md` |
| A setting's tab | The same, and `docs/settings/overview.md` |
| Who may do what | `docs/developers/security.md` and the FAQ in `readme.txt` |
| A hook | `docs/developers/hooks.md` |
| A docs page (new, moved) | `docs/_sidebar.md` and `docs/README.md` |

## Release

1. Set the version in the plugin header, `EHF_PLUGIN_VERSION`, `package.json`, **Stable tag** in `readme.txt` and `docs/README.md`.
2. Replace "Unreleased" with the date in the three changelogs. Move older entries of `readme.txt` to `changelog.txt`.
3. Run `bash .github/scripts/check-version.sh`, all checks above and `npm run zip`, and test the zip.
4. Merge to `master` and publish a GitHub release with the version as its tag. The workflow deploys it.

## Images on wordpress.org

`.wordpress-org/` holds every image of the plugin page: banners, icons and `screenshot-1.png` to `screenshot-7.png`. The numbers match the captions under **Screenshots** in `readme.txt`.

- The folder is copied to wordpress.org as it is. **A file removed here is deleted there.**
- `.github/workflows/assets.yml` publishes changed images from `master` without a release, and `deploy.yml` with each release. The first one runs when changed images are pushed to `master` and updates the live plugin page; it stops when plugin files differ from the released version, and the images then go out with the next release.
- Retake a screenshot when its screen changes. Use a test site without real data.
