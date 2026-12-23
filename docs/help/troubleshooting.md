# Troubleshooting

> [!TIP]
> **In short:** clear your cache first. Most "it does not work" cases end
> there.

## A change does not show

1. Clear the cache of your caching plugin, your host and your CDN.
2. Open the page in a private window.
3. View the page source and search for the code or tag.

## My site is broken

1. Open the **Tools** tab and click **Turn On Safe Mode**. If you cannot log in, open your [rescue link](../settings/tools-tab.md#rescue-link).
2. Clear the cache and look at your site.
3. If it works now, one of your codes or settings is the cause. Correct it and turn safe mode off. If it does not, another plugin or the theme is the cause.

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

## The browser console says "Content Security Policy"

The policy on the **Security** tab does not list a site your page needs. Set **Policy** to **Test only** and [add the site](../settings/security-tab.md#content-security-policy).

## My site does not open over HTTP any more

**HSTS Header** tells browsers to use HTTPS only. Fix HTTPS on your site; turning the setting off does not help browsers that already remember it.

## My code broke the admin or the site

Your code is not printed in the admin, so you can always open the settings and remove it. If you cannot log in, use the [rescue link](../settings/tools-tab.md#rescue-link), or add one of these lines to `wp-config.php`. The first turns off all code, the second only PHP:

```php
define( 'EHF_SAFE_MODE', true );
define( 'EHF_DISABLE_PHP', true );
```

## Still stuck?

Ask in the [support forum](https://wordpress.org/support/plugin/remove-wp-meta-tags/). Tell us your WordPress, PHP and plugin versions, the setting, and what you expected. Do not post keys or passwords.

---

**Related:** [FAQ](faq.md) · [Settings overview](../settings/overview.md)
