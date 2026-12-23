# The Tools tab

> [!TIP]
> **In short:** turn your code off when the site breaks, check which posts have their own code, copy your settings to
> another site, or start again.

Go to **Settings → Easy Header Footer** and open the **Tools** tab.

## Safe Mode

Is your site broken? Click **Turn On Safe Mode**. Then your site gets none of:

- your header, body, footer, AMP and post code, and your snippets
- the content security policy
- the **Minify** and **Scripts & Styles** settings, and **Remove Viewport Tag**

Nothing is deleted, and the other settings stay on. If the site works now, correct your code and click **Turn Off Safe Mode**. Clear the cache of your site after each step.

### Rescue Link

This link turns safe mode on without a login. Copy it before you need it, and keep it somewhere safe outside your site, such as a password manager.

1. Open the link.
2. Click **Turn On Safe Mode**.
3. Log in and correct your code.

Anyone who has the link can turn your code off, but nothing else. If others may have seen it, click **Make a New Link**: the old one stops working.

The link needs a WordPress that still starts. If it does not open, add this line to `wp-config.php`:

```php
define( 'EHF_SAFE_MODE', true );
```

## Posts with Their Own Code

Lists the 50 posts changed last that have code in their **Easy Header Footer** box, with the author and the place of the code.

Before version 4.0, authors could add code to their posts. Check that you know all of the code in this list. The **PHP** column shows whether PHP in the code runs:

| Value | Meaning |
| --- | --- |
| **None** | The code has no PHP. |
| **Approved** | An administrator saved or approved the PHP. |
| **Not approved** | The PHP does not run. See [PHP code](../features/php-code.md#approve-php-in-an-older-post). |

## Export Settings

- **Export Settings** downloads a `.json` file.
- **Copy** puts the same text on your clipboard.

> [!WARNING]
> The export holds your snippets and your header, body and footer code. If that code has keys in it, treat the file as private.

The code of single posts is not part of the export.

## Import Settings

1. Choose the `.json` file, or paste the copied settings.
2. Click **Import Settings**.

All current settings and snippets are replaced. A file from before version 4.0 has no snippets; yours stay then. Settings missing from the file go back to their default. The file can be up to 1 MB.

> [!CAUTION]
> Import only files you trust. They can add code to every page of your site.

## Reset Settings

**Reset All Settings** deletes every setting, with your snippets and site-wide code. The plugin asks before it does this. The code of single posts stays. Export your settings first if you may need them.

---

**Related:** [Settings overview](overview.md) · [Data reference](../developers/data-reference.md)
