# Snippets

> [!TIP]
> **In short:** keep each code apart, with its own name and switch, and choose
> the pages it shows on.

Go to **Settings → Easy Header Footer** and open the **Snippets** tab.

## Add a snippet

1. Click **Add Snippet**.
2. Give it a **Name**, for example "Google Analytics".
3. Paste the **Code** with its tags.
4. Choose the [**Place**](#choose-the-place).
5. Under **Show On**, choose the pages.
6. Click **Save Snippet**.

The switch in the list turns a snippet on or off at once. The code stays when it is off.

## Choose the place

| Place | Where the code goes |
| --- | --- |
| **Header**, **Body**, **Footer** | Before `</head>`, after `<body>` or before `</body>`. |
| **Before the content**, **After the content** | Around the text of a single post or page. |
| **In the content, after a paragraph** | After the paragraph with the number you enter. Paragraphs in quotes, lists and tables do not count. Posts with fewer paragraphs do not show the snippet. |
| **Where I put its shortcode** | Wherever you paste the shortcode, such as `[ehf_snippet id="s1a2b3c4d"]`. Save the snippet first; the list then shows its shortcode. |

Snippets in the content do not show in lists of posts, excerpts, feeds, the REST API or posts that ask for a password. The shortcode works only for snippets with the place **Where I put its shortcode**, so authors cannot print your other snippets.

## Choose the pages

**Show On** has three choices: **Every page**, **Only the pages below** and **Every page except those below**. The last two show these fields:

| Field | What you enter |
| --- | --- |
| **Kinds of Pages** | Check the home page, blog page, single posts of each type, archives, search results or the "not found" page. With WooCommerce also the shop, cart, checkout, order received and account pages. |
| **Post IDs** | IDs of posts or pages, separated by commas. The ID is in the address of the edit screen: `post=123`. |
| **Categories and Tags** | Slugs, separated by commas. Covers their archives and all posts in them. |
| **Addresses** | One per line, without the domain. A `*` stands for any text: `/shop/*` is every page under `/shop/`. |

A page only has to match one of them. With **Only the pages below** and nothing filled in, the snippet does not show.

## Choose the visitors

| Field | Choices |
| --- | --- |
| **Show To** | **Everyone**, **Logged-out visitors**, **Logged-in users** |
| **Devices** | **All devices**, **Computers**, **Phones and tablets** |

> [!WARNING]
> A page cache saves one version of a page for everyone. Choose a device only when your cache keeps separate pages for phones.

## Examples

| You want | Settings |
| --- | --- |
| Analytics without your own visits | Every page, **Logged-out visitors** |
| A purchase pixel | Only: **Order received** |
| A chat on the contact page | Only: address `/contact/` |
| Ads everywhere but on pages | Except: **Single: Pages** |
| An ad inside each post | Place: after paragraph 3. Only: **Single: Posts** |

## Snippets or Header Code?

Both print code the same way. Use the **Header & Footer** tab for one code on every page, and snippets when you have several codes or need rules. **Priority** decides the order; with the same number, the code of the **Header & Footer** tab comes first.

A post that leaves out the site-wide code in its [Easy Header Footer box](single-post-code.md) leaves out the snippets of that place too. Snippets in the content stay.

## Who can change snippets

Administrators who can add unfiltered HTML. On multisite, only super admins. PHP follows the [same rules](php-code.md) as in other code.

---

**Related:** [Add code to your site](add-code.md) · [Hooks](../developers/hooks.md#ehfshow_snippet)
