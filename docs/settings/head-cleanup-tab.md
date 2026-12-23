# The Head Cleanup tab

> [!TIP]
> **In short:** remove tags WordPress adds to the top of every page and most sites
> do not need.

Go to **Settings → Easy Header Footer** and open the **Head Cleanup** tab. Click **Save Changes** when you are done.

## Tags in the Page Head

Remove tags most sites do not need. Your visitors will not see a difference.

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove Generator Tags** | They show the version of WordPress and of plugins such as WooCommerce, WPBakery, WPML and LayerSlider. | Off |
| **Remove RSD Link** | Used by old blogging apps to find XML-RPC. | Off |
| **Remove Windows Live Writer Link** | For an editor that no longer exists. WordPress 6.3 and later do not add it. | Off |
| **Remove Shortlink** | The `?p=123` address of each post, in the page and in its headers. | Off |
| **Remove Feed Links** | Readers no longer find your feeds by themselves, but the feeds still work. To turn them off, use the Features tab. | Off |
| **Remove DNS Prefetch Hints** | They connect the browser to other sites early. Only the ones WordPress adds are removed. | Off |
| **Remove Previous and Next Links** | Links to the posts before and after the current one. WordPress 5.6 and later do not add them, but some themes do. | Off |

## Viewport Tag

This tag makes your site fit the screen of a phone. Leave it, unless your theme prints it twice.

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove Viewport Tag** | Not recommended: phones then show the desktop layout. Add your own tag as Header Code. | Off |

## See what is removed

The box at the top of the tab shows the head of an example page. Lines you remove are crossed out as you turn settings on. The change reaches your site when you click **Save Changes**.

## Common questions

<details>
<summary>Does this make my site faster?</summary>

Only a little: the page gets a few lines shorter. The main effect is a cleaner page that tells less about your site.

</details>

<details>
<summary>I still see a generator tag.</summary>

The plugin removes the tags of WordPress, WooCommerce, WPBakery, WPML and LayerSlider. Other plugins can add their own. Clear your cache first, then ask the author of that plugin.

</details>

---

**Related:** [Features tab](features-tab.md) · [Scripts & Styles tab](scripts-styles-tab.md)
