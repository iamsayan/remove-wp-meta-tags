# The Minify tab

> [!TIP]
> **In short:** make your pages smaller by removing spaces and comments browsers do
> not need.

Go to **Settings → Easy Header Footer** and open the **Minify** tab. Click **Save Changes** when you are done.

## HTML Minification

Makes pages smaller by removing spaces and comments. If you use a caching plugin that minifies HTML, use only one of the two.

| Setting | What it does | Default |
| --- | --- | --- |
| **Minify HTML** | Also minifies the CSS inside the page. | Off |
| **Minify for Logged-in Users** | Also minifies the pages logged-in users see. | Off |
| **Minify Inline JavaScript** | Scripts inside the page. Script files do not change. | On |
| **Remove Comments** | From the HTML and from the CSS and JavaScript inside the page. Conditional comments and license comments (`/*!`) stay. | On |
| **Remove Closing Slashes** | Writes `<br />` as `<br>`. | On |

All settings after **Minify HTML**, and the next section, show when it is on.

## Addresses in the Page

Changes to the links and files of the minified page.

| Setting | What it does | Default |
| --- | --- | --- |
| **Shorten Internal Links** | Writes `https://your-site.com/page/` as /page/. Canonical and social media tags keep the full address. | Off |
| **Load http:// Files over HTTPS** | Removes "http:" from images, scripts and stylesheets, which fixes mixed content warnings. Links do not change. | Off |

## HTML Comments

For sites that do not minify HTML. When Minify HTML is on, Remove Comments above does the same and more.

| Setting | What it does | Default |
| --- | --- | --- |
| **Remove HTML Comments** | Removes the comments plugins and themes add to the page. Conditional comments stay. | Off |

## What stays untouched

- Text in `<pre>` and `<textarea>`.
- Data scripts such as JSON-LD, import maps and templates.
- Conditional comments, and comments that start with `<!--!`, `noindex`, `noptimize`, `googleoff`, `googleon` or `esi`.
- Feeds, the admin and pages that are not HTML.

Script and stylesheet **files** do not change. Use a caching or optimization plugin for those.

## Common questions

<details>
<summary>My page is not minified.</summary>

You are probably logged in. Open the page in a private window, or turn on **Minify for Logged-in Users**.

</details>

<details>
<summary>What is the difference between the two comment settings?</summary>

**Remove Comments** works only while **Minify HTML** is on, and also cleans the CSS and JavaScript inside the page. **Remove HTML Comments** removes only HTML comments and works without minification.

</details>

---

**Related:** [Scripts & Styles tab](scripts-styles-tab.md) · [FAQ](../help/faq.md)
