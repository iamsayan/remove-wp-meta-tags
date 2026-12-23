# Troubleshooting

> [!TIP]
> **In short:** clear your cache first. Most "it does not work" cases end
> there.

## A change does not show

1. Clear the cache of your caching plugin, your host and your CDN.
2. Open the page in a private window.
3. View the page source and search for the code or tag.

## A menu, slider or form stopped working

Turn these off one at a time, save, clear the cache and test:

1. On the **Scripts & Styles** tab, set **Load Scripts** to **Normal**.
2. Turn off **Remove jQuery Migrate**.
3. On the **Minify** tab, turn off **Minify Inline JavaScript**.
4. On the **Features** tab, turn off **Disable REST API for Visitors** (when forms or carts do not send).

When you know which one it is, skip only the file that needs it. See the [Scripts & Styles tab](../settings/scripts-styles-tab.md#which-scripts-can-wait).

## Visitors see an old design after an update

**Remove Version from Stylesheets** lets browsers keep old files. Turn it off, or add your theme's `style.css` to **Files to Skip**.

## PHP in my code does not run

See [When PHP does not run](../features/php-code.md#when-php-does-not-run). After an update from version 3, PHP in single posts [needs approval](../features/php-code.md#approve-php-in-an-older-post).

## The code fields are gray

Your account may not add unfiltered HTML. See [Add code to your site](../features/add-code.md#common-questions).

## My site cannot be shown in a frame

Turn off **Frame Protection** on the **Security** tab, or choose **My site and the sites below** and add the address of the other site.

## My site does not open over HTTP any more

**HSTS Header** tells browsers to use HTTPS only. Fix HTTPS on your site; turning the setting off does not help browsers that already remember it.

## My code broke the admin or the site

Your code is not printed in the admin, so you can always open the settings and remove it. If PHP code causes the problem and you cannot log in, add this line to `wp-config.php`:

```php
define( 'EHF_DISABLE_PHP', true );
```

## Still stuck?

Ask in the [support forum](https://wordpress.org/support/plugin/remove-wp-meta-tags/). Tell us your WordPress, PHP and plugin versions, the setting, and what you expected. Do not post keys or passwords.

---

**Related:** [FAQ](faq.md) · [Settings overview](../settings/overview.md)
