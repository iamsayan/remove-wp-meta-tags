# The Tools tab

> [!TIP]
> **In short:** check which posts have their own code, copy your settings to
> another site, or start again.

Go to **Settings → Easy Header Footer** and open the **Tools** tab.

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
