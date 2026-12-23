# Data reference

> [!TIP]
> **In short:** every option and post meta key the plugin saves, and what
> uninstall deletes.

## Options

All settings are in one option, `rm_plugin_global_settings` (array). The keys are the same as in version 3.

| Key | Setting | Value when on, or choices | Default |
| --- | --- | --- | --- |
| `rm_custom_header_ta` | Header & Footer → Header Code | Text | Empty |
| `rm_header_code_priority` | Header & Footer → Header Code Priority | Text | `10` |
| `rm_custom_body_open_code` | Header & Footer → Body Code | Text | Empty |
| `rm_custom_footer_ta` | Header & Footer → Footer Code | Text | Empty |
| `rm_footer_code_priority` | Header & Footer → Footer Code Priority | Text | `10` |
| `rm_amp_header_code` | Header & Footer → AMP Header Code | Text | Empty |
| `rm_amp_footer_code` | Header & Footer → AMP Footer Code | Text | Empty |
| `rm_amp_css_code` | Header & Footer → AMP CSS | Text | Empty |
| `rm_meta_generator_cb` | Head Cleanup → Remove Generator Tags | `1` | Empty |
| `rm_meta_rsd_cb` | Head Cleanup → Remove RSD Link | `1` | Empty |
| `rm_meta_wpmanifest_cb` | Head Cleanup → Remove Windows Live Writer Link | `1` | Empty |
| `rm_meta_short_links_cb` | Head Cleanup → Remove Shortlink | `1` | Empty |
| `rm_meta_feed_cb` | Head Cleanup → Remove Feed Links | `1` | Empty |
| `rm_disable_auto_dns_cb` | Head Cleanup → Remove DNS Prefetch Hints | `1` | Empty |
| `rm_posts_rel_link_wp_head_cb` | Head Cleanup → Remove Previous and Next Links | `1` | Empty |
| `rm_meta_viewport_cb` | Head Cleanup → Remove Viewport Tag | `1` | Empty |
| `rm_meta_feed_disable_cb` | Features → Disable Feeds | `1` | Empty |
| `rm_meta_xml_rpc_cb` | Features → Disable XML-RPC | `1` | Empty |
| `rm_disable_wpjson_restapi_cb` | Features → Disable REST API for Visitors | `1` | Empty |
| `rm_disable_user_enu_cb` | Security → Hide Usernames from Visitors | `1` | Empty |
| `rm_enable_no_sniff_cb` | Security → No-Sniff Header | `1` | Empty |
| `rm_enable_xframe_cb` | Security → Frame Protection | `1` | Empty |
| `rm_enable_iframe_protec` | Security → Who Can Frame Your Site | `SAMEORIGIN`, `DENY`, `ALLOW-FROM` | `SAMEORIGIN` |
| `rm_enable_iframe_protec_allow` | Security → Allowed Sites | Text | Empty |
| `rm_disable_powered_by_cb` | Security → Remove X-Powered-By | `1` | Empty |
| `rm_enable_xss_cb` | Security → XSS Protection Header | `1` | Empty |
| `rm_enable_hsts_cb` | Security → HSTS Header | `1` | Empty |
| `rm_hsts_expire_time` | Security → Period | `2592000`, `5184000`, `7776000`, `10368000`, `12960000`, `15552000`, `31536000` | `15552000` |
| `rm_enable_hsts_directive` | Security → Options | `default`, `default_preload`, `default_subdomains`, `default_subdomains_preload` | `default` |
| `rm_referrer_policy` | Security → Referrer Policy | `none`, `strict-origin-when-cross-origin`, `strict-origin`, `same-origin`, `no-referrer` | `none` |
| `rm_block_camera_cb` | Security → Block Camera and Microphone | `1` | Empty |
| `rm_block_location_cb` | Security → Block Location | `1` | Empty |
| `rm_block_payment_cb` | Security → Block Payment Requests and USB | `1` | Empty |
| `rm_csp_mode` | Security → Policy | `none`, `report`, `enforce` | `none` |
| `rm_csp_policy` | Security → Rules | Text | Empty |
| `rm_ver_remove_style_cb` | Scripts & Styles → Remove Version from Stylesheets | `1` | Empty |
| `rm_ver_remove_script_cb` | Scripts & Styles → Remove Version from Scripts | `1` | Empty |
| `rm_ver_remove_script_exclude_css` | Scripts & Styles → Files to Skip | Text | Empty |
| `rm_add_defer_script_cb` | Scripts & Styles → Load Scripts | `none`, `defer`, `async`, `both` | `none` |
| `rm_add_defer_script_exclude` | Scripts & Styles → Scripts to Skip | Text | Empty |
| `rm_jquery_migrate_cb` | Scripts & Styles → Remove jQuery Migrate | `1` | Empty |
| `rm_disable_css_link` | Scripts & Styles → Clean Up Stylesheet Tags | `none`, `css_link`, `css_media`, `both` | `none` |
| `rm_enable_html_minify` | Minify → Minify HTML | `enable` | `disable` |
| `rm_enable_minify_liu` | Minify → Minify for Logged-in Users | `enable` | `disable` |
| `rm_enable_js_minify` | Minify → Minify Inline JavaScript | `yes` | `yes` |
| `rm_remove_html_js_css_comment` | Minify → Remove Comments | `yes` | `yes` |
| `rm_remove_xhtml_void` | Minify → Remove Closing Slashes | `yes` | `yes` |
| `rm_remove_relative_domain_url` | Minify → Shorten Internal Links | `yes` | `no` |
| `rm_remove_protocol_domain_url` | Minify → Load http:// Files over HTTPS | `yes` | `no` |
| `rm_remove_html_comments_cb` | Minify → Remove HTML Comments | `1` | Empty |
| `rm_allow_php_exec` | Advanced → Run PHP Code | `1` | Empty |
| `rm_delete_data` | Advanced → Delete Data on Uninstall | `1` | Empty |

A toggle whose default is empty is left out of the array while it is off.

| Option | Purpose |
| --- | --- |
| `rm_plugin_global_settings['rm_php_approved']` | SHA-256 hashes of approved PHP code. Never read from a form or an import. |
| `ehf_snippets` | List of snippets: `id`, `name`, `code`, `place` (`header`, `body_open`, `footer`, `before_content`, `after_content`, `paragraph` or `shortcode`), `paragraph`, `priority`, `active`, `where`, `kinds`, `ids`, `terms`, `paths`, `visitors`, `device` and `php_approved` (hash of approved PHP). |
| `ehf_safe_mode` | `1` while safe mode is on. |
| `ehf_safe_mode_key` | Key of the rescue link. Not exported. |
| `ehf_plugin_version` | Version that last ran its update step. |
| `ehf_plugin_installed_time`, `ehf_plugin_dismiss*` | When to ask for a review or a donation. Deleted on deactivation. |

## Post meta

| Key | Value |
| --- | --- |
| `_rm_header_code`, `_rm_body_open_code`, `_rm_footer_code` | Code of the post. |
| `_rm_header_disable`, `_rm_body_open_disable`, `_rm_footer_disable` | `yes` when the site-wide code is left out. |
| `_rm_php_approved` | Hashes of approved PHP code of the post. |

## Constants

| Constant | Effect |
| --- | --- |
| `EHF_DISABLE_PHP` | `true` in `wp-config.php`: PHP in codes never runs. |
| `EHF_SAFE_MODE` | `true` in `wp-config.php`: [safe mode](../settings/tools-tab.md#safe-mode) is on. |

## Shortcode

`[ehf_snippet id="…"]` prints a [snippet](../features/snippets.md) with the place `shortcode`.

## Uninstall

Deleting the plugin removes its version and notice options. The settings, the snippets, the safe mode options and the post meta above are deleted only when `rm_delete_data` is on. On multisite this happens for each site, by its own setting.

---

**Related:** [Hooks](hooks.md) · [Advanced tab](../settings/advanced-tab.md)
