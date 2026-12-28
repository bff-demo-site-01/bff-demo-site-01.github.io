# Site handover

The site is rendered by PHP. There is no generated HTML or build step.

## Run and deploy

Run `php -S localhost:8000` from the repository root. Deploy by uploading the site files to the hosting account's `public_html` directory.

## Where to make changes

- Site-wide values: `config.php`.
- Product records and categories: `data/products.json` only.
- Organization, website, collection, FAQ, and breadcrumb schema: `data/structured-data.json`.
- Shared page shell and rendering functions: `includes/`.
- Page content: each route's `index.php`; the not-found page is `404.php`.
- Browser interactions and styles: `assets/js/` and `assets/css/`.
- Sitemap and crawler summary: `sitemap.xml` and `llms.txt`.

## Catalogue behavior

PHP reads `data/products.json` to render product cards, category totals, colour values, and catalogue schema. `includes/head.php` embeds that same decoded catalogue as JSON in each page. `assets/js/app.js` reads the `catalogue-data` block for search, filters, and enquiry details. Product cards derive WebP paths from each product's image path.

There are 76 products. The category totals are Sofa 23, Mate 16, Screen 6, Flower 16, Bouquet 4, Mums 6, and Carnation 5.

## Page routes

Home, products, seven category pages, about, contact, FAQ, privacy, terms, and `404.php` are the 15 PHP routes. Content pages include the shared head, header, and footer from `includes/`.
