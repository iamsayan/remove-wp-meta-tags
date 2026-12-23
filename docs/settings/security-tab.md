# The Security tab

> [!TIP]
> **In short:** hide usernames and send headers that tell browsers to protect your
> visitors.

Go to **Settings → Easy Header Footer** and open the **Security** tab. Click **Save Changes** when you are done.

## Usernames

Attackers collect usernames before they guess passwords.

| Setting | What it does | Default |
| --- | --- | --- |
| **Hide Usernames from Visitors** | Blocks `?author=1` addresses, the user list of the REST API and the user sitemap. | Off |

The author name and link are also left out of the data other sites get when they embed one of your posts.

## Security Headers

Instructions your site sends to browsers with each page. Caching plugins may need their cache cleared before you see a change.

| Setting | What it does | Default |
| --- | --- | --- |
| **No-Sniff Header** | Stops browsers from guessing the type of a file. Safe for every site. | Off |
| **Frame Protection** | Decides which sites can show your pages in a frame. Stops clickjacking. | Off |
| **Who Can Frame Your Site** | Choices: **Only my own site**, **Nobody**, **My site and the sites below**. | **Only my own site** |
| **Allowed Sites** | Addresses separated by spaces, for example `https://example.com`. Your own site is always allowed. | Empty |
| **Remove X-Powered-By** | This header shows your PHP version. | Off |
| **XSS Protection Header** | Obsolete: current browsers ignore it. Turn it on only when a security scan asks for it. | Off |

## HTTPS Only (HSTS)

Tells browsers to open your site only over HTTPS. If HTTPS stops working later, visitors are locked out until the period ends.

| Setting | What it does | Default |
| --- | --- | --- |
| **HSTS Header** | Sent only on HTTPS pages. Turn it on when HTTPS works on your whole site. | Off |
| **Period** | How long browsers remember it. Start with one month. Choices: **1 month**, **2 months**, **3 months**, **4 months**, **5 months**, **6 months**, **12 months**. | **6 months** |
| **Options** | Preload lists need subdomains, preload and a period of 12 months. Choices: **This domain only**, **This domain, with preload**, **Include subdomains**, **Include subdomains, with preload**. | **This domain only** |

## Privacy and Permissions

What other sites learn from links on yours, and what pages and embeds may ask your visitors for.

| Setting | What it does | Default |
| --- | --- | --- |
| **Referrer Policy** | How much of the address of your page a browser sends to the sites you link to. Choices: **Do not send this header**, **Only the domain to other sites**, **Only the domain, also on your own site**, **Nothing to other sites**, **Nothing at all**. | **Do not send this header** |
| **Block Camera and Microphone** | Not for sites with video calls or voice recording. | Off |
| **Block Location** | Not for sites with a store finder that asks where the visitor is. | Off |
| **Block Payment Requests and USB** | Not for shops: Apple Pay and Google Pay need payment requests. | Off |

**Only the domain to other sites** is what current browsers do by themselves. Affiliate programs may need to see your domain: do not choose the last two when you use one.

## Content Security Policy

A list of the places your pages may load scripts, styles and other files from. For advanced users: a wrong list breaks the site.

| Setting | What it does | Default |
| --- | --- | --- |
| **Policy** | Start with a test: the browser console then lists what the policy would block, and nothing is blocked. Choices: **Off**, **Test only**, **Block what is not in the rules**. | **Off** |
| **Rules** | The policy itself, on one or more lines. | Empty |

1. Enter the rules and choose **Test only**.
2. Open the pages of your site with the browser console open. Look at forms, videos and the checkout, too.
3. Add the sites the console lists, and test again.
4. When nothing is listed any more, choose **Block what is not in the rules**.

A start that allows everything over HTTPS, but no plugins such as Flash:

```text
default-src 'self' https: data:; script-src 'self' 'unsafe-inline' https:; style-src 'self' 'unsafe-inline' https:; object-src 'none'
```

WordPress and most plugins need `'unsafe-inline'`. The policy is not sent in the admin, in the Customizer or in [safe mode](tools-tab.md#safe-mode). **Frame Protection** with other sites sends a policy of its own; browsers apply both.

## See the headers

The box at the top of the tab lists the headers your settings send. To check your site, open it in your browser, open the developer tools, choose **Network**, click the first request and read **Response Headers**.

## Before you turn on HSTS

> [!CAUTION]
> Browsers remember this header for the whole period. If HTTPS stops working, visitors cannot open your site until the period ends. You cannot take it back for browsers that saw it.

1. Check that every page of your site opens over HTTPS.
2. Turn on **HSTS Header** and choose **1 month**.
3. If all is well after a month, choose a longer period.
4. Include subdomains only when all of them have HTTPS too.

## Common questions

<details>
<summary>The headers do not show.</summary>

A caching plugin or CDN can answer before WordPress runs. Clear its cache. Some keep the headers of the first visit, others need the headers set in their own settings or on the server.

</details>

<details>
<summary>What happened to "ALLOW-FROM"?</summary>

Browsers stopped reading it. **My site and the sites below** now sends `Content-Security-Policy: frame-ancestors`, which current browsers support. Addresses you saved before are kept; anything that is not a valid `http://` or `https://` address is left out.

</details>

---

**Related:** [Security model](../developers/security.md) · [Features tab](features-tab.md)
