# Code for single posts

> [!TIP]
> **In short:** add code to one post or page, for example a conversion pixel
> on your "Thank you" page.

## Add code to a post

1. Edit the post or page.
2. Find the **Easy Header Footer** box below the content. In the block editor, open **Meta Boxes** at the bottom.
3. Paste the code in **Header Code**, **Body Code** or **Footer Code**.
4. Update the post.

The code is printed only on this page, after the site-wide code.

## Leave out the site-wide code

Check **Do not print the site-wide header code here** (or the one for the body or footer). The [snippets](snippets.md) of that place are left out too. The code of the post itself is still printed.

Example: your landing page uses another analytics account. Put that code in the box and leave out the site-wide header code.

## Who sees the box

Users who can add unfiltered HTML: administrators and editors. On multisite, only super admins. Authors do not see it, and code of others stays when an author edits the post.

## Technical details

The box shows on all public post types. Change that with the [`ehf/meta_box_post_types`](../developers/hooks.md#ehfmeta_box_post_types) filter.

---

**Related:** [Snippets](snippets.md) · [Add code to your site](add-code.md) · [PHP code](php-code.md)
