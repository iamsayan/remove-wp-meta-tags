# The Advanced tab

> [!TIP]
> **In short:** let your code contain PHP, and choose what happens to your data when
> you delete the plugin.

Go to **Settings → Easy Header Footer** and open the **Advanced** tab. Click **Save Changes** when you are done.

## PHP in Code

For developers. Lets the code of the Header & Footer tab, and of single posts, contain PHP.

| Setting | What it does | Default |
| --- | --- | --- |
| **Run PHP Code** | PHP between `<?php and ?>` runs on every page view. Only code saved by an administrator runs. While this is off, PHP is removed from the page. | Off |

## Plugin Data

What happens to your data when you delete this plugin.

| Setting | What it does | Default |
| --- | --- | --- |
| **Delete Data on Uninstall** | Deletes all settings and the code of single posts when you delete the plugin. Leave it off to keep them. | Off |

## Who can turn on PHP

Only administrators who can also add unfiltered HTML, and only when file editing is not turned off in `wp-config.php` (`DISALLOW_FILE_EDIT` or `DISALLOW_FILE_MODS`). See [PHP code](../features/php-code.md).

---

**Related:** [PHP code](../features/php-code.md) · [Data reference](../developers/data-reference.md)
