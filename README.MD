# MSR Tent Mart — Website

Static website for MSR Tent Mart, a supplier of event decoration materials.

Plain HTML, CSS, and JavaScript, with no application framework or runtime package dependencies. Generated HTML is checked in so the catalogue is readable without JavaScript.

## Regenerate the site

Run from the repository root (Node.js, no npm install needed):

```bash
node tools/prerender.mjs
```

Run this after changing shared facts, catalogue data, shared layouts, or page metadata, and include the generated HTML, robots.txt, sitemap.xml and llms.txt with the source changes. The command does not commit or publish anything.

- `assets/js/site-config.js` is the source of truth for the final site URL, business name, WhatsApp number, social links and shared business facts. The browser and generator read the same file.
- `assets/json/product_list.json` owns the 77 product records, seven categories, product codes and image paths. Preserve verified product names, codes and image mappings; do not invent specifications. Changes to verified records require the owner's instructions.
- `tools/prerender.mjs` owns page titles/descriptions, schema and crawler files. Add new pages to its page list. Generated blocks have marker comments; edit their sources and rebuild rather than editing generated cards.
- `assets/js/app.js` supplies the same card, image, enquiry and toolbar renderers to the build and browser. Initial cards are retained; search and filters replace the grid without duplicating cards.
- `layout/header.html` and `layout/footer.html` supply static navigation on every normal page, including Home. Their social/contact blocks are generated from shared configuration.
- `SITE_URL` points to the final domain. Canonicals, social URLs, structured data, sitemap and llms.txt therefore point there while this copy is still hosted on GitHub Pages. Relative site navigation continues to work on the current host.
- `BUILD_DATE=YYYY-MM-DD` may be supplied as an environment variable for reproducible sitemap dates. Otherwise the build uses the current date in India; unchanged pages retain their previous dates.

Privacy, Terms, About and Contact retain their existing `noindex` directives. The original 404 page had no robots directive; the build preserves that state and excludes it from the sitemap. Privacy and Terms body wording is preserved.

Before publishing, check raw HTML card counts (Products 77; Sofa 23, Mate 16, Screen 6, Flower 16, Bouquet 4, Mums 7, Carnation 5), valid JSON-LD, local links, search/reset, mobile navigation, and both themes. ItemList uses an identifier labelled `sku`, without Product rich-result markup, offers or numeric prices. Group reference photos remain group references.

---

## Folder Layout

```
bff-demo-site-01.github.io/
├── index.html                  ← Home page (only page at root)
├── products/index.html         ← All products page
├── categories/                 ← One page per product category
│   ├── bouquet.html
│   ├── carnation.html
│   ├── flower.html
│   ├── mate.html
│   ├── mums.html
│   ├── screen.html
│   └── sofa.html
├── about/index.html            ← Business overview (noindex)
├── contact/index.html          ← WhatsApp contact and social links (noindex)
├── 404.html                    ← Custom 404 error page
│
├── assets/
│   ├── css/
│   │   ├── variables-theme.css ← All CSS variables (colors, fonts, radii, shadows)
│   │   ├── globals.css         ← Shared utility and layout styles
│   │   ├── index.css           ← Home page styles
│   │   ├── catalogue.css       ← Product card and modal styles
│   │   └── template-page.css   ← Pattern for new content page CSS
│   ├── js/
│   │   ├── site-config.js      ← Shared business facts and final site URL
│   │   └── app.js              ← All site logic and product rendering
│   ├── json/
│   │   └── product_list.json   ← Product catalogue data (77 products — do not edit manually)
│   ├── images/
│   │   ├── icons/              ← Favicon files and web app icons
│   │   ├── gallery/            ← Home page images
│   │   └── products/           ← Product images, grouped by category
│   └── templates/
│       └── page-template.html  ← Copy this to start a new content page
│
├── layout/
│   ├── header.html             ← Shared header, embedded by the generator
│   └── footer.html             ← Shared footer, embedded by the generator
│
├── robots.txt
├── sitemap.xml
├── llms.txt                    ← Short factual summary and page links
├── tools/prerender.mjs         ← Dependency-free static HTML generator
├── .htaccess                   ← Apache config for future host (does nothing on GitHub Pages)
├── assets/site.webmanifest     ← Web app manifest for browser icons
└── README.MD                   ← This file
```

---

## Run Locally

```bash
python -m http.server 8080
```

Then open **http://127.0.0.1:8080/**

> Use a proper local server (not `file://`) because the site uses `fetch()` to load the shared header and footer.

---

## Notes

- **`.htaccess`** is for the **future Apache/cPanel host only**. It does nothing on GitHub Pages.
  Read the comments inside it before enabling any redirects.
- **`assets/json/product_list.json`** is the product data source. Do not edit it by hand.
  All 77 product codes must stay exactly as they are.
- **`about/`** and **`contact/`** contain business/contact content and remain noindex.
- Shared headers and footers are embedded at build time. `loadComponents()` only fetches them for pages that do not yet have prerendered components.

---

## How to Add a New Page

1. Copy `assets/templates/page-template.html` to the new location, e.g. `privacy/index.html`.
2. Update the `<title>`, `<meta name="description">`, and `<link rel="canonical">` in the `<head>`.
3. Update the Open Graph tags (`og:title`, `og:description`, `og:url`).
4. Write your page content inside the `<main>` section.
5. Register the page and its metadata in `tools/prerender.mjs`, check path handling in `getBasePath()`, and regenerate. Only indexable pages belong in the sitemap.
6. Add a link in `layout/footer.html` if needed.
7. Create a page-specific CSS file in `assets/css/` only if needed. Use only variables from `variables-theme.css`.

---

## Rename Note

The file is currently named `README.MD`. You can rename it to `README.md` (lowercase) with:

```bash
git mv README.MD README.md
git commit -m "chore: rename README to lowercase"
```
