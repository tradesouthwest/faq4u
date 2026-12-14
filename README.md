<img src="images/banner-1544x500-FAQ4u.jpeg" alt="FAQ4u" />

# FAQ4u

FAQ page builder built for ClassicPress 2.0–2.8+ with zero Gutenberg dependencies and pure HTML5/vanilla JS.

# Features

Native Custom Post Type (faq4u_item) + Custom Taxonomy (faq4u_category):

    Gives you a dedicated FAQ4u menu in your ClassicPress dashboard where you add questions using the standard Classic Editor (supporting links, bold text, inline LaTeX/units, or even your [degradation_meta] shortcodes inside answers)
    .

    Pre-seeds your core categories on activation (Regional, Terminology, Resources, and Methodology & Data) so you can start adding questions immediately.

Native HTML5 <details> & <summary> Accordions (Zero jQuery/JS Bloat):

    Following ClassicPress 2.5–2.8's modern, accessible HTML5 architecture, using native <details> elements gives you smooth, accessible, keyboard-friendly accordions out of the box—enhanced with a tiny vanilla JS script for optional "Expand All / Collapse All" buttons, live keyword filtering, and deep-linking (#faq-permian-basin automatically opens that exact question when shared).

<img src="images/icon-512x512-faq4u.jpeg" width="150" alt="FAQ4u"/>

 Flexible Shortcode System:

    [faq4u] — Renders the full FAQ hub grouped into distinct category sections with a quick-jump category pill bar and instant search filter at the top.

    [faq4u category="terminology"] — Renders a single category section anywhere on the site (e.g., embedding Methodology & Data FAQs at the bottom of your About page, or Regional FAQs below your main index table).

Automatic FAQPage JSON-LD Schema (Huge E-E-A-T & SEO Boost):

    Automatically injects valid schema.org/FAQPage structured data into the page <head> whenever [faq4u] renders, helping search engines and AI systems surface direct answers from your website.       

## File Structure Install

Create a folder named faq4u with the files below, compress it into faq4u.zip, and install it via Plugins → Add New → Upload Plugin in your ClassicPress dashboard:

```
faq4u/
├── faq4u.php
├── includes/
│   ├── post-types.php
│   ├── seed-data.php
│   └── render-faq.php
└── assets/
    ├── css/
    │   └── faq4u.css
    └── js/
        └── faq4u.js
```
Shortcode Usage Reference

    Full Categorized FAQ Hub (Best for a dedicated /faq/ page):
    Plaintext

    [faq4u]

    Single Category Section (e.g., embedding Methodology FAQs at the bottom of /about/):
    Plaintext

    [faq4u category="methodology"]

    Multiple Specific Categories Without Search Toolbar:
    Plaintext

    [faq4u category="regional,terminology" search="false"]

Once you activate FAQ4u, all 4 categories and 12 starter questions will appear immediately under FAQ4u → All Questions in your dashboard where you can edit, reorder, or add new items anytime.