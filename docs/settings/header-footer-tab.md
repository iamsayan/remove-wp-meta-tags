# The Header & Footer tab

> [!TIP]
> **In short:** add analytics, pixels, meta tags or CSS to every page of your site
> without editing your theme.

Go to **Settings → Easy Header Footer** and open the **Header & Footer** tab. Click **Save Changes** when you are done.

## Site-wide Code

Printed on every page of your site. Use it for analytics, tracking pixels, fonts, meta tags and custom CSS. To use PHP, see the Advanced tab.

| Setting | What it does | Default |
| --- | --- | --- |
| **Header Code** | Printed before `</head>`. Add tags such as `<script>`, `<style>` or `<meta>`. | Empty |
| **Header Code Priority** | A lower number prints the code earlier in the header. Default: 10. | 10 |
| **Body Code** | Printed right after `<body>`. Your theme must support it, as most current themes do. | Empty |
| **Footer Code** | Printed before `</body>`. | Empty |
| **Footer Code Priority** | A higher number prints the code later in the footer. Default: 10. | 10 |

## AMP Code

Printed on the pages of the AMP plugin in its Reader mode.

| Setting | What it does | Default |
| --- | --- | --- |
| **AMP Header Code** | Printed before `</head>` on AMP pages. | Empty |
| **AMP Footer Code** | Printed before `</body>` on AMP pages. | Empty |
| **AMP CSS** | CSS rules only, without a `<style>` tag. | Empty |

This section shows only when the [AMP plugin](https://wordpress.org/plugins/amp/) is active. See [AMP pages](../features/amp.md).

## Share link placeholders

The code can contain these placeholders. They become a link that shares the current post:
`[facebook_share_url]`, `[twitter_share_url]`, `[pinterest_share_url]` and `[linkedin_share_url]`.
See [Share links](../features/share-links.md).

---

**Related:** [Add code to your site](../features/add-code.md) · [Code for single posts](../features/single-post-code.md) · [AMP pages](../features/amp.md)
