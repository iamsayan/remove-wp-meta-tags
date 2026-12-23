# FAQ

> [!TIP]
> **In short:** quick answers. If something does not work, see
> [Troubleshooting](troubleshooting.md).

## Code

<details>
<summary>How do I add Google Analytics or a tracking pixel?</summary>

Paste the whole code in **Header Code** on the **Header & Footer** tab and save. See [Add code to your site](../features/add-code.md).

</details>

<details>
<summary>How do I add code to one page only?</summary>

Use the **Easy Header Footer** box when you edit the page. See [Code for single posts](../features/single-post-code.md).

</details>

<details>
<summary>Who can add code?</summary>

Administrators can add site-wide code. Administrators and editors can add code to single posts. On multisite, only super admins can add code.

</details>

<details>
<summary>Is my code lost when I change the theme?</summary>

No. It is saved in your settings, not in the theme.

</details>

## Features

<details>
<summary>Does it work with caching plugins?</summary>

Yes. Clear the cache after you change a setting. If your caching plugin minifies HTML, use only one of the two.

</details>

<details>
<summary>Will removing tags hurt my SEO?</summary>

The tags on the **Head Cleanup** tab are not used for ranking. Leave the viewport tag: without it your site does not fit phones, and that does matter.

</details>

<details>
<summary>Does "Hide Usernames from Visitors" hide author pages?</summary>

No. Author archives and their links stay. It stops lists of users: `?author=1` addresses, the REST API, the user sitemap, and the author name other sites get when they embed a post.

</details>

## Data

<details>
<summary>Does it delete my data when I remove it?</summary>

Only if you turn on **Delete Data on Uninstall** on the **Advanced** tab before you delete the plugin.

</details>

<details>
<summary>Does the plugin send data anywhere?</summary>

No. It makes no requests to other servers. Code you add can, so check the privacy terms of those services.

</details>

---

**Related:** [Troubleshooting](troubleshooting.md) · [Settings overview](../settings/overview.md)
