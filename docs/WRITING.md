# Writing guide for the Easy Header Footer docs

Read this before you write or edit a page in `docs/`. The pages are plain
GitHub Markdown; there is no build step.

## Accuracy

1. **Every statement must come from the code.** Labels, help texts and tabs are
   in `inc/Admin/Layout.php`; types, defaults and choices in
   `inc/Settings/Schema.php`. If you cannot confirm something, leave it out.
2. **Use the exact UI wording**, in **bold**: "Open the **Security** tab."
3. Never write keys, passwords, real e-mail addresses or customer data. Use
   `editor@example.com`, `https://example.com` and similar.

## Audience and tone

Write for a site owner who is not technical. Pages in `developers/` may be
technical.

- Start every page with an "In short" box right after the title.
- Tasks first, details later. Internals go in **Technical details** or in
  `developers/`.
- One idea per sentence. Short paragraphs. Lists for three or more parts.
- Say where to click. Say what is safe: use `> [!CAUTION]` before anything
  that can break a site or delete data.
- US English, "you", present tense. No hype, no "simply" or "just".
- Titles and headings in sentence case, except names of tabs and sections.

## Page format

```md
# Title

> [!TIP]
> **In short:** …

## Do the thing

1. …

## Common questions

<details>
<summary>Question?</summary>

Answer.

</details>

---

**Related:** [Page](page.md) · [Page](page.md)
```

- One `#` heading per page. Links are relative and end in `.md`.
- Settings pages have one table per section: Setting, What it does, Default.
- A new page also goes in `docs/_sidebar.md` (links start with `/`) and
  `docs/README.md`.
- Check the links: `python3 .github/scripts/check-docs-links.py`.
