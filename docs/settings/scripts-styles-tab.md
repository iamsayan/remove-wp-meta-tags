# The Scripts & Styles tab

> [!TIP]
> **In short:** control how the script files and stylesheets of your site are
> loaded.

Go to **Settings → Easy Header Footer** and open the **Scripts & Styles** tab. Click **Save Changes** when you are done.

## File Versions

WordPress adds `?ver=` to the address of scripts and stylesheets. Without it, visitors may keep an old file after an update until their browser cache ends.

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove Version from Stylesheets** | Removes `?ver=` from stylesheets. | Off |
| **Remove Version from Scripts** | Removes `?ver=` from script files, also script modules. | Off |
| **Files to Skip** | File names separated by commas, for example style.css, main.js. Their version stays. | Empty |

**Files to Skip** shows when one of the two settings above is on.

## Script Loading

Let the page appear before scripts are loaded.

| Setting | What it does | Default |
| --- | --- | --- |
| **Load Scripts** | Defer keeps the order of scripts and is the safer choice. Async does not, and can break scripts that need jQuery. Choices: **Normal**, **Defer**, **Async**, **Async and defer**. | **Normal** |
| **Scripts to Skip** | File names or script handles separated by commas, for example jquery.min.js. They load as usual. | Empty |

**Scripts to Skip** shows when **Load Scripts** is not **Normal**.

## jQuery Migrate

WordPress loads this script for themes and plugins made for old versions of jQuery.

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove jQuery Migrate** | If a slider, menu or form stops working, turn this off. | Off |

## Stylesheet Tags

The `<link>` tags WordPress prints for stylesheets.

| Setting | What it does | Default |
| --- | --- | --- |
| **Clean Up Stylesheet Tags** | Removes attributes browsers do not need. Only `media="all"` is removed; other media values change the design. Choices: **Keep all attributes**, **Remove id**, **Remove media**, **Remove id and media**. | **Keep all attributes** |

## Which scripts can wait

**Defer** and **Async** change only script files that WordPress loads. Scripts written inside the page and script modules stay as they are.

A script also loads as usual when WordPress prints code right after it, because that code runs at once and needs the script. The same goes for **Scripts to Skip**, and for every script these need, such as jQuery.

If something breaks:

1. Open the page and open the **Console** in the developer tools of your browser.
2. Note the file named in the error, for example `jquery.min.js`.
3. Add it to **Scripts to Skip** and save.

These settings do not change the WordPress admin or the login screen.

---

**Related:** [Minify tab](minify-tab.md) · [Troubleshooting](../help/troubleshooting.md)
