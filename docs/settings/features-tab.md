# The Features tab

> [!TIP]
> **In short:** turn off parts of WordPress your site does not use.

Go to **Settings → Easy Header Footer** and open the **Features** tab. Click **Save Changes** when you are done.

## WordPress Features

Turn off what your site does not use.

| Setting | What it does | Default |
| --- | --- | --- |
| **Disable Feeds** | All RSS and Atom addresses answer "404 Not Found". Podcasts and newsletter tools need feeds. | Off |
| **Disable XML-RPC** | Stops remote logins and pingbacks through `xmlrpc.php`. Jetpack and old mobile apps need it. | Off |
| **Disable REST API for Visitors** | Only logged-in users can use it. Contact forms, shop carts and Jetpack often need it for visitors, so test your site after you turn this on. | Off |

## What each setting changes

- **Disable Feeds** also removes the feed links from the page head. Every feed address answers with "404 Not Found", also `/?feed=rss2`.
- **Disable XML-RPC** removes every XML-RPC method. This also stops pingbacks, which attackers use against other sites.
- **Disable REST API for Visitors** answers visitors with an error (status 401). Logged-in users, the block editor and the admin keep working.

> [!WARNING]
> Many plugins need the REST API for visitors: contact forms, shop carts, comments and search. Test your forms and checkout in a private window after you turn this on.

---

**Related:** [Security tab](security-tab.md) · [Troubleshooting](../help/troubleshooting.md)
