# MSR Tent Mart website

This is the PHP website for MSR Tent Mart & Decorations. PHP renders every page and reads shared business and catalogue data directly. There is no build step.

## Folder layout

- `config.php` — site name, domain, contact details, and shared settings.
- `includes/` — shared PHP functions, page head, header, footer, and product card.
- `data/products.json` — the single source for product records and categories.
- `data/structured-data.json` — stored organization, website, collection, FAQ, and breadcrumb schema data.
- `assets/css/`, `assets/js/`, `assets/images/` — styles, browser interactions, and site images.
- `products/index.php` — all products catalogue.
- `categories/<category>/index.php` — one PHP page for each product category.
- `about/`, `contact/`, `faq/`, `privacy/`, `terms/` — the other content pages, plus `404.php` at the root for the custom error page.
- `scripts/` — supporting maintenance scripts.

## Run locally

From the repository root, start PHP's built-in server:

```sh
php -S localhost:8000
```

Then visit <http://localhost:8000/>. Use PHP 8.4 or later.

## Add a product

Edit `data/products.json` only. Add or update the product record there, including its category, code, colour, and image path. PHP uses this file for page cards, counts, and structured data; the rendered page embeds the same catalogue for browser search and filters.

## Add a page

Create a directory with an `index.php` file, follow the existing page structure, and include the shared `includes/head.php`, `includes/header.php`, and `includes/footer.php`. Set the page title, description, and canonical path in the page file. Add the page to `sitemap.xml` and update navigation where appropriate.

## Deploy

Upload the PHP files, `config.php`, `includes/`, `data/`, and required `assets/` to the hosting account's `public_html` directory. There is no build step.
