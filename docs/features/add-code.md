# Add code to your site

> [!TIP]
> **In short:** paste code from another service, such as analytics or a chat
> window, and it is added to every page.

## Add the code

1. Go to **Settings → Easy Header Footer**. The **Header & Footer** tab opens.
2. Paste the code in the field for its place.
3. Click **Save Changes** and clear your cache.

## Which place to use

| Field | Printed | Use it for |
| --- | --- | --- |
| **Header Code** | Before `</head>` | Analytics, verification tags, fonts, CSS |
| **Body Code** | Right after `<body>` | The `<noscript>` part of Google Tag Manager |
| **Footer Code** | Before `</body>` | Chat windows and scripts that can wait |

Paste the code as you got it, with its tags. CSS needs a `<style>` tag:

```html
<style>
.site-title { text-transform: uppercase; }
</style>
```

## Change the order

**Header Code Priority** and **Footer Code Priority** decide where the code goes among the code of WordPress and other plugins. The default is 10. A lower number prints it earlier, a higher number later. If your CSS is overridden by the theme, try 999.

## Common questions

<details>
<summary>The body code does not show.</summary>

Your theme does not call `wp_body_open()`, which WordPress has since version 5.2. Ask its author to add it, or use **Footer Code**.

</details>

<details>
<summary>Is the code also added to the admin?</summary>

No. It is not added to the admin, the login screen or feeds.

</details>

<details>
<summary>Why can I not change the code?</summary>

Your account may not add unfiltered HTML. On a multisite network only super admins can. Some security plugins and `DISALLOW_UNFILTERED_HTML` in `wp-config.php` turn it off too.

</details>

---

**Related:** [Snippets](snippets.md) · [Code for single posts](single-post-code.md) · [Header & Footer tab](../settings/header-footer-tab.md)
