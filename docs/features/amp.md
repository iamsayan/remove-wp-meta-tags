# AMP pages

> [!TIP]
> **In short:** AMP pages do not use your normal header and footer code. Give
> them their own code here.

You need the [AMP plugin](https://wordpress.org/plugins/amp/) in **Reader** mode with its own (legacy) theme.

1. Go to **Settings → Easy Header Footer**. The **AMP Code** section is on the **Header & Footer** tab while the AMP plugin is active.
2. Fill in **AMP Header Code**, **AMP Footer Code** or **AMP CSS**.
3. Click **Save Changes**.

AMP allows only its own components. Use `<amp-analytics>`, for example, not the normal analytics script. **AMP CSS** takes rules without a `<style>` tag.

If you turn the AMP plugin off, your AMP code is kept.

---

**Related:** [Header & Footer tab](../settings/header-footer-tab.md) · [Add code to your site](add-code.md)
