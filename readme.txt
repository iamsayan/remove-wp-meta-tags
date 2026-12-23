=== Easy Header Footer - Header and Footer Code, Security Headers & Minify ===
Contributors: infosatech
Tags: header footer, tracking code, google analytics, security headers, minify
Requires at least: 5.6
Tested up to: 7.2
Stable tag: 4.0.0
Requires PHP: 7.4
Donate link: https://www.paypal.me/iamsayan/
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Insert header, body and footer code such as Google Analytics or Meta Pixel. Clean up the head, add security headers, minify HTML and defer scripts.

== Description ==

**Easy Header Footer** lets you insert code in the header, body and footer of your WordPress site without editing theme files. Add Google Analytics, Google Tag Manager, Meta Pixel (Facebook Pixel), a site verification tag, a chat widget or your own CSS and JavaScript. Your code stays when you update or change the theme.

The same plugin removes tags you do not need from the page head, adds HTTP security headers, minifies HTML and defers JavaScript. Everything is off until you turn it on.

= Insert header and footer code =

* Add **header code** before `</head>`, **body code** after `<body>` and **footer code** before `</body>`, on every page.
* Create **code snippets**, each with its own name and on/off switch.
* **Conditional display**: show a snippet only on chosen pages, post types, categories, tags or addresses, on the WooCommerce checkout or order received page, to logged-in or logged-out visitors, or on mobile or desktop.
* Insert **ads or HTML in the post content**: before or after it, after a paragraph you choose, or with a **shortcode**.
* **Safe mode** with a rescue link turns all code off when something breaks, even if you cannot log in.
* Add scripts to **a single post or page**, in place of the site-wide code or together with it.
* Set the **priority** to print your code earlier or later.
* Write in a **code editor** with syntax highlighting.
* Add code to **AMP pages** of the official AMP plugin.
* Run **PHP** in your code, for developers. Off by default, and only for administrators.
* Use placeholders for your own **share buttons**.

= What you can add =

* Google Analytics 4 (GA4), Google Tag Manager and Google Ads tags
* Meta Pixel, TikTok, Pinterest and LinkedIn tracking codes
* Verification meta tags for Google Search Console, Bing and Pinterest
* Google AdSense code, live chat and heatmap scripts
* Custom CSS, JavaScript, fonts and meta tags

= Clean up the WordPress head =

* Remove the **WordPress version** (generator tag), also of WooCommerce, WPBakery, WPML and LayerSlider.
* Remove the RSD link, shortlink, feed links, Windows Live Writer link and DNS prefetch hints. A live preview shows what goes.
* Remove **jQuery Migrate**.
* Remove **version query strings** (`?ver=`) from scripts and stylesheets.

= Speed up your pages =

* **Minify HTML**, and the CSS and JavaScript inside the page.
* **Defer or async JavaScript**, with exceptions. Scripts that must load at once are left alone.
* Remove HTML comments.

= Add security headers =

* **HSTS** (Strict-Transport-Security), **X-Frame-Options** or Content-Security-Policy `frame-ancestors`, and **X-Content-Type-Options**. A live preview shows what your site sends.
* **Referrer-Policy**, **Permissions-Policy** for camera, microphone, location and payments, and your own **Content-Security-Policy (CSP)** with a test mode.
* **Hide usernames**: stop user enumeration with `?author=1`, the REST API and the user sitemap.
* **Disable XML-RPC**, RSS feeds, and the REST API for visitors.
* Remove the X-Powered-By header.

= Move your settings =

* **Export**, copy, **import** and reset the settings and snippets, for a backup or another site.

= Documentation and support =

* [Documentation](https://github.com/iamsayan/remove-wp-meta-tags/blob/master/docs/README.md): every feature and setting.
* [Support forum](https://wordpress.org/support/plugin/remove-wp-meta-tags/).
* [Source code on GitHub](https://github.com/iamsayan/remove-wp-meta-tags/).

Do you like Easy Header Footer? Please leave a [5-star review](https://wordpress.org/support/plugin/remove-wp-meta-tags/reviews/?rate=5#new-post).

== Installation ==

1. Go to **Plugins → Add New** and search for "Easy Header Footer".
2. Click **Install Now**, then **Activate**.
3. Go to **Settings → Easy Header Footer**, turn on what you need and click **Save Changes**.

== Frequently Asked Questions ==

= How do I add Google Analytics or a tracking pixel? =

Paste the whole code, with its `<script>` tags, in **Header Code** on the **Header & Footer** tab and save. If the service gave you a `<noscript>` part, put it in **Body Code**.

= How do I add Google Tag Manager to WordPress? =

Google gives you two pieces of code. Paste the `<script>` part in **Header Code** and the `<noscript>` part in **Body Code**, then save.

= How do I verify my site with Google Search Console? =

Choose the "HTML tag" method in Search Console, paste the `<meta>` tag in **Header Code** and save. Then click **Verify** in Search Console. Bing and Pinterest work the same way.

= How do I add code to one page only? =

Edit the page and use the **Easy Header Footer** box below the content. There you can also leave out the site-wide code. For several pages, add a snippet and choose the pages under **Show On**.

= How do I add a conversion pixel to the WooCommerce thank you page? =

Open the **Snippets** tab, click **Add Snippet** and paste the code. Set **Show On** to **Only the pages below** and check **Order received**.

= Will I lose my code when I change or update the theme? =

No. The code is saved in the database, not in the theme.

= How do I remove the WordPress version from my site? =

Turn on **Remove Generator Tags** on the **Head Cleanup** tab. To remove it from the addresses of scripts and stylesheets too, turn on **Remove Version from Stylesheets** and **Remove Version from Scripts** on the **Scripts & Styles** tab.

= Does it work with caching plugins? =

Yes. Clear the cache after you change a setting. If your caching plugin also minifies HTML or defers JavaScript, turn that on in only one of the two plugins.

= I saved a setting but my site did not change. =

Clear the cache of your caching plugin, host or CDN. Then open the page in a private window and view its source.

= The Body Code does not show. =

Your theme does not call `wp_body_open()`. Ask its author to add it, or use **Footer Code**.

= Who can add code? =

Administrators can add site-wide code. Administrators and editors can add code to single posts. On multisite, only super admins can add code.

= The PHP in a post stopped working after the update to 4.0. =

Before 4.0, authors could add PHP to their posts, so that code now needs the approval of an administrator. Find the post under **Settings → Easy Header Footer → Tools**, open it, read the code, check the box below it and update the post.

= My site broke after I added code. How do I get in? =

Turn on **Safe Mode** on the **Tools** tab. If you cannot log in, open the rescue link you copied from there, or add `define( 'EHF_SAFE_MODE', true );` to `wp-config.php`. Your code is kept, but not printed.

= How do I insert an ad in the middle of a post? =

Add a snippet and set **Place** to **In the content, after a paragraph**.

= A menu, slider or form stopped working. =

Set **Load Scripts** to **Normal** and turn off **Remove jQuery Migrate** on the **Scripts & Styles** tab. If a form does not send, turn off **Disable REST API for Visitors** on the **Features** tab.

= Does it delete my data when I remove it? =

Only if you turn on **Delete Data on Uninstall** on the **Advanced** tab first.

== Screenshots ==

1. Insert header, body and footer code on every page.
2. Code snippets with a switch and the pages they show on.
3. Clean up the WordPress head, with a preview of the tags that are removed.
4. Minify HTML and the CSS and JavaScript inside the page.
5. Add security headers and hide usernames, with a preview of the headers your site sends.
6. Defer JavaScript, and remove versions and jQuery Migrate.
7. Add code to a single post or page in the block editor.

== Changelog ==

If you like Easy Header Footer, please take a moment to [give a 5-star rating](https://wordpress.org/support/plugin/remove-wp-meta-tags/reviews/?rate=5#new-post). It helps to keep development and support going strong. Thank you!

= 4.0.0 =
Release Date: Unreleased

A complete rewrite. Your settings and codes are kept. Read [Update from version 3](https://github.com/iamsayan/remove-wp-meta-tags/blob/master/docs/getting-started/update-from-3.md) before you update a site that uses PHP in its codes.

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

= 3.2.2 =
Release Date: June 20, 2019

* Added: An option to remove css id and media property from style tags.
* Added: An option to add code after <body> tag using `wp_body_open()` which is introduced in WordPress Version 5.2.0. It will works if your theme supports `wp_body_open()`.
* Added: Ability to execute conditional PHP codes in header footer codes.
* Added: Options to add Custom header, footer and css code to the AMP pages generated by Official AMP Plugin.
* Improved: the hook that minified the entire code of the webisite and it will now only works on fronted.
* From now this plugin will keep plugin settings after uninstalltion. But you can remove it from Tools > Reset Settings.
* Added new icons.

= Other Versions =

* View the [changelog](https://plugins.svn.wordpress.org/remove-wp-meta-tags/trunk/changelog.txt) of older versions.

== Upgrade Notice ==

= 4.0.0 =
Security release and complete rewrite. Needs PHP 7.4 and WordPress 5.6. Settings are kept. PHP in single posts must be approved by an administrator: see the Tools tab.
