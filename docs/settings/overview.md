# Settings overview

> [!TIP]
> **In short:** all settings are under **Settings → Easy Header Footer**.
> Nothing changes on your site until you turn something on.

Only administrators can open the settings.

## The tabs

| Tab | What you do there |
| --- | --- |
| [Header & Footer](header-footer-tab.md) | Add code to every page. |
| [Snippets](../features/snippets.md) | Add separate codes and choose their pages. |
| [Head Cleanup](head-cleanup-tab.md) | Remove tags from the page head. |
| [Features](features-tab.md) | Turn off feeds, XML-RPC and the REST API for visitors. |
| [Security](security-tab.md) | Hide usernames and send security headers. |
| [Scripts & Styles](scripts-styles-tab.md) | File versions, defer and async, jQuery Migrate. |
| [Minify](minify-tab.md) | Minify HTML and remove comments. |
| [Advanced](advanced-tab.md) | Run PHP in your code; delete data on uninstall. |
| [Tools](tools-tab.md) | Safe mode, review post code, export, import, reset. |
| **Help** | Short answers to common questions. |

## Save your changes

Click **Save Changes** in the bar at the bottom, or press **Ctrl+S** (**⌘S** on a Mac). One save covers all tabs, except **Snippets**: each snippet is saved by itself. The bar says when you have unsaved changes.

If you use a caching plugin, clear its cache after you save.

## Settings that moved in version 4.0

| Setting | Before | Now |
| --- | --- | --- |
| Remove jQuery Migrate | WP Meta | **Scripts & Styles** |
| Remove HTML Comments | WP Meta | **Minify** |
| DNS prefetch | Disable | **Head Cleanup** |
| PHP execution | Header Footer | **Advanced** |

Your saved values are kept.

---

**Related:** [Quick start](../getting-started/quick-start.md) · [Update from version 3](../getting-started/update-from-3.md)
