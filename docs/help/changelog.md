# Changelog

> [!TIP]
> **In short:** what changed in each version, newest first. The version you
> have is next to the plugin name on the settings screen.

## 4.0.0
Release Date: December 23, 2026

A complete rewrite. Your settings and codes are kept. Read [Update from version 3](../getting-started/update-from-3.md) before you update a site that uses PHP in its codes.

**Important changes**

* Changed: Requires WordPress 5.6 and PHP 7.4 or later.
* Changed: PHP in the code of single posts runs only after an administrator approves it. The new **Posts with Their Own Code** list on the **Tools** tab shows posts to check.
* Changed: The **Easy Header Footer** box in the editor is only for users who can add unfiltered HTML. Authors no longer see it.
* Changed: Deleting the plugin keeps your settings, unless you turn on the new **Delete Data on Uninstall**.
* Changed: **Shorten Internal Links** in the minifier is off for new installs.

**Security**

* Security: Authors could add JavaScript to their posts, and PHP when PHP execution was on. Code now needs the `unfiltered_html` capability, and PHP needs an administrator.
* Security: On multisite, the administrator of any site could add code and run PHP. Only super admins can now, and PHP saved before must be approved.
* Security: PHP cannot be added when `DISALLOW_FILE_EDIT` is set, and `EHF_DISABLE_PHP` in `wp-config.php` turns it off.
* Security: PHP was printed as text in the page when PHP execution was off. It is now removed.
* Security: Anyone logged in could make the site rebuild its permalinks through an unprotected request. The request is gone.
* Security: Imported settings were saved without checks. They now go through the same checks as the settings form.
* Security: **Hide Usernames from Visitors** could be bypassed, and did not cover the REST API, the user sitemap and embeds.
* Security: **Disable XML-RPC** left pingbacks and other methods on that need no login.
* Security: **Disable Feeds** could be bypassed with addresses such as `/?feed=rss2`.
* Security: Allowing other sites to frame yours sent a header browsers ignore. It is now `Content-Security-Policy: frame-ancestors`, with checked addresses.

**New**

* Added: **Snippets**: separate codes, each with a name, a switch and a place. Choose the pages by kind, ID, category, tag or address, and show them only to logged-in or logged-out visitors, computers or phones.
* Added: **Snippets** can also go before or after the content, after a paragraph of your choice, or where you put a shortcode.
* Added: **Safe Mode** turns off all your code at once when the site breaks. A rescue link does it without a login, and `EHF_SAFE_MODE` in `wp-config.php` too.
* Added: Security headers **Referrer-Policy**, **Permissions-Policy** and **Content-Security-Policy**, which you can test before it blocks anything.
* Added: A new settings screen in the style of WordPress, with live previews of the page head and of the headers you send, code editors, and saving with Ctrl+S.
* Added: **Export**, **Copy**, **Import** and **Reset** work without extra plugins and also from pasted text.
* Added: **Remove Version from Scripts** also covers script modules.
* Added: Filters `ehf/code`, `ehf/security_headers`, `ehf/minify`, `ehf/keep_html_comment`, `ehf/meta_box_post_types` and `ehf/sanitize_settings`, and the action `ehf/loaded`.
* Added: Documentation for every setting.

**Improvements**

* Improved: Settings are grouped by what they change: jQuery Migrate is on **Scripts & Styles**, HTML comments on **Minify**, DNS prefetch on **Head Cleanup**, and PHP on the new **Advanced** tab.
* Improved: An error in your PHP code no longer breaks the page.
* Improved: Nothing of the plugin is loaded on your site except the code you add.

**Bug fixes**

* Fixed: Backslashes were removed from your codes.
* Fixed: The AMP header code was never printed, and the AMP CSS was printed twice.
* Fixed: Removing `media` from stylesheets broke mobile and print styles. Only `media="all"` is removed now.
* Fixed: The viewport tag you add as Header Code was removed too when **Remove Viewport Tag** was on.
* Fixed: Defer and async were added to scripts inside the page, and broke scripts that have code right after them. Those scripts, and the ones they need, now load as usual.
* Fixed: Removing versions also removed all but one font family from Google Fonts addresses.
* Fixed: The DNS prefetch setting removed the wrong hints.
* Fixed: Footer code could use the settings of another post, after a list of posts.
* Fixed: The code of a post could be copied to other posts saved at the same time.
* Fixed: The minifier joined words, changed canonical and social media addresses, and broke scripts with `//` in a text.
* Fixed: The minifier no longer changes `https:` addresses.
* Fixed: AMP and HSTS settings were lost when you saved while they were hidden.
* Removed: The setting for multibyte encoding. Every character is safe now.

## 3.2.2
Release Date: June 20, 2019

* Added: An option to remove css id and media property from style tags.
* Added: An option to add code after <body> tag using `wp_body_open()` which is introduced in WordPress Version 5.2.0. It will works if your theme supports `wp_body_open()`.
* Added: Ability to execute conditional PHP codes in header footer codes.
* Added: Options to add Custom header, footer and css code to the AMP pages generated by Official AMP Plugin.
* Improved: the hook that minified the entire code of the webisite and it will now only works on fronted.
* From now this plugin will keep plugin settings after uninstalltion. But you can remove it from Tools > Reset Settings.
* Added new icons.

## 3.2.1
Release Date: April 28, 2019

* Added: An option in WP Meta tabs to remove HTML comments.
* Fixed: The Rest API disable mechanism for WP Version 4.7+.
* Fixed: Twitter share link.
* Improved: From now, plugin will automatically regenrate permalinks, if you enable or disable feed from Disable Tab.
* Removed: Some unused codes.
* Compatibility upto WordPress 5.2.

## 3.2.0
Release Date: April 24, 2019

* Added: An option in WP Meta tabs to remove HTML comments.
* Added: An option to Load Javascript files Asyncrhronously.
* Improved: The header footer code output mechanism. From now it will show the codes directly from the individual post meta, even if no codes exist on plugin settings.
* Improved: The Disable User Enumeration process.
* Improved: The feed disable mechanism.
* Improved: HSTS option wiil be visible in plugin settings, if SSL is active on your site.
* Improved: Admin UI.
* Fixed: Duplicate HTML Tag error in Browser Console.
* Fixed: Some Error Notice.
* Fixed: Some untranslated strings.
* Compatibility upto WordPress 5.1.

## 3.1.3
Release Date: December 17, 2018

* Improved: Minification Mechanism.
* Tweak: Header Footer meta box now shows on every public posts types automatically.
* Fixed: Incorrectly translated strings.
* Admin UI improved.
* Compatibility upto WordPress 5.0.

## 3.1.2
Release Date: September 14, 2018

* Improved: Made uninstall cleanup optional through a plugin setting and improved uninstall mechanism.
* Tweak: Version removal of css/js files now works only on frontend.
* Fixed: Incorrectly translated strings.
* Admin UI improved.
* Stability improved.

## 3.1.1
Release Date: September 4, 2018

* Fixed: a bug where No-sniff header does not save.
* Admin UI improved.
* Stability improved.

## 3.1.0
Release Date: August 7, 2018

* Rename plugin to Easy Header Footer.
* Added: I18n support.
* Fixed: Meta box permission.
* Fixed: PHP 5.3 compatibility.
* Typo fix.

## 3.0.7
Release Date: June 29, 2018

* Added: Now it is possible to show custom meta box on post edit screen of any post types.
* Added: It is now possible to set allow from domain in X-Frame-Options header.
* UI Improvemnet.
* Bug Fix.

## 3.0.6
Release Date: June 22, 2018

* Added: Now it is now possible to add/remove custom header and footer code to posts/pages individually.
* Added: Tools Tab - Import/Export/Reset Plugin Settings.
* UI Improvemnet.

## 3.0.5

* Added: Option to remove viewport meta tag.
* Bug Fix.

## 3.0.4

* Added: Option to remove jQuery Migrate Meta and HTML comments.
* Added: Support to remove meta generator tag of LayerSlider, Visual Composer.
* Added: Option to unset "X-Powered-by" header.
* Added: Option to set priority for custom header and footer code.
* Added: Code Minification.
* Improvement: Now this plugin indicates the active tab.
* Improvement: Settings saving mechanism with ajax loading.
* Tweak: Disable Yoast SEO Schema output option shows if yoast seo plguin is active.

## 3.0.3
* Guide Improved.
* Bug Fixed.

## 3.0.2
* Added: HSTS header support.
* Added: Option to disable Yoast SEO Schema output.
* Disable Settings is noe renamed to Meta Options.
* UI Improvement.
* Bug Fixed.

## 3.0.1
* Bug Fixed.

## 3.0.0
* Compatibility with WordPress 4.9.
* Complete redesign.
* Code rewrite.
* Security headers added.
* Added a field to add any custom code to wp head or footer.
* Bug Fixed.

## 2.0.5
* Compatibility with WordPress 4.8.
* Improved hook filtering.
* Bug Fixed.

## 2.0.0
* Added option for Disable WP Json and Rest API.
* Bug Fixed.

## 1.0.6
* Added option to remove previous and next article links.
* Change activation redirect hook to rwmt_plugin_activate()

## 1.0.5
* Added option to remove all feed links.
* Added option to disable wp feed functionality.
* Added option to disable XML-RPC functionality.
* Added option to remove RSD links.
* Added option to remove short links.

## 1.0.3
* Screenshot Added

## 1.0.2
* Minor Tweeks

## 1.0.1
* Initial release

---

**Related:** [Update from version 3](../getting-started/update-from-3.md) · [FAQ](faq.md)
