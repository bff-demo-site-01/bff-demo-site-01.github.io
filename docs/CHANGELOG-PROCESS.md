# Change process

## Product updates

1. Edit the product or category record in `data/products.json`.
2. Keep product IDs, codes, category IDs, colour, and image paths consistent.
3. Check the product page and relevant category page with `php -S localhost:8000`.

## Page updates

Edit the route's `index.php`. Use shared rendering and settings from `includes/` and `config.php`. Add new routes to `sitemap.xml` and update navigation links where appropriate.

## Images

Keep images referenced by PHP, CSS, JavaScript, JSON data, `sitemap.xml`, `llms.txt`, or `.htaccess`. For product photos, a data image path also uses its `.webp` twin when the card renders.

## Publishing

Upload the PHP site files and required assets to `public_html`. The hosting account must support PHP. No build step is needed.
