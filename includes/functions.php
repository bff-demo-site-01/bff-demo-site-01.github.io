<?php
declare(strict_types=1);

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(SITE_DOMAIN, '/') . '/' . ltrim($path, '/'); }
function asset(string $path): string {
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    $version = is_file($file) ? (string)filemtime($file) : '1';
    return url($path) . '?v=' . rawurlencode($version);
}
function products(): array {
    static $data = null;
    if ($data === null) $data = products_data()['products'] ?? [];
    return $data;
}
function products_data(): array {
    static $data = null;
    if ($data === null) $data = json_decode(file_get_contents(dirname(__DIR__) . '/data/products.json'), true, 512, JSON_THROW_ON_ERROR);
    return $data;
}
function category_info(string $category): array {
    if (!in_array($category, ['sofa','mate','screen','flower','bouquet','mums','carnation'], true)) return [];
    foreach (products_data()['categories'] ?? [] as $record) if (($record['id'] ?? '') === $category) return $record;
    return [];
}
function products_in(string $category): array {
    return array_values(array_filter(products(), static fn($product) => ($product['categoryId'] ?? '') === $category));
}
function product_count(string $category): int { return count(products_in($category)); }
function product_colour(array $product): string {
    if (!empty($product['colour'])) return (string)$product['colour'];
    foreach (['beige','blue','brown','coffee','cyan','gold','green','grey','lavender','maroon','peach','pink','purple','rainbow','red','rose','white','yellow'] as $colour) {
        if (stripos((string)($product['name'] ?? ''), $colour) !== false) return $colour;
    }
    return 'mixed';
}
function product_colour_counts(?string $category = null): array {
    $counts = [];
    foreach (products() as $product) {
        if ($category !== null && ($product['categoryId'] ?? '') !== $category) continue;
        foreach (preg_split('/\s+/', trim(product_colour($product))) as $colour) {
            if ($colour === '') continue;
            $counts[$colour] = ($counts[$colour] ?? 0) + 1;
        }
    }
    return $counts;
}
function structured_data(): array {
    static $data = null;
    if ($data === null) $data = json_decode(file_get_contents(dirname(__DIR__) . '/data/structured-data.json'), true, 512, JSON_THROW_ON_ERROR);
    return $data;
}
function jsonld_organization(): array { return structured_data()['home']['@graph'][0]; }
function jsonld_website(): array { return structured_data()['home']['@graph'][1]; }
function jsonld_breadcrumb(array $items): array { return ['@type'=>'BreadcrumbList','itemListElement'=>$items]; }
function jsonld_collection(string $category): array {
    $allowed = ['sofa','mate','screen','flower','bouquet','mums','carnation'];
    if (!in_array($category, $allowed, true)) return [];
    $stored = structured_data()['category:' . $category]['@graph'][0];
    $stored['mainEntity'] = jsonld_item_list(products_in($category), 'categories/' . $category . '/');
    return $stored;
}
function jsonld_faq(array $items): array { return ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>$items]; }
function jsonld_product_list(array $productItems): array {
    $stored = structured_data()['products']['@graph'][0];
    $stored['mainEntity'] = jsonld_item_list($productItems, 'products/');
    return $stored;
}
function jsonld_item_list(array $productItems, string $basePath): array {
    $items = [];
    foreach ($productItems as $index => $product) {
        $items[] = ['@type'=>'ListItem','position'=>$index+1,'item'=>['@type'=>'Thing','name'=>$product['name'],'description'=>$product['description'],'url'=>url($basePath . '#' . $product['id']),'image'=>url(preg_replace('~^\.\./~','',$product['image'])),'identifier'=>['@type'=>'PropertyValue','propertyID'=>'sku','value'=>$product['code']]]];
    }
    return ['@type'=>'ItemList','numberOfItems'=>count($items),'itemListElement'=>$items];
}
function jsonld_render(array $schemas, bool $graph = true): string {
    $schema = $graph ? ['@context'=>'https://schema.org','@graph'=>$schemas] : ($schemas[0] ?? []);
    return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_THROW_ON_ERROR) . '</script>';
}
function faq_items(): array { return structured_data()['faq']['mainEntity']; }
function breadcrumb_items(string $key): array {
    $allowed = ['products','sofa','mate','screen','flower','bouquet','mums','carnation'];
    if (!in_array($key, $allowed, true)) return [];
    $record = $key === 'products' ? structured_data()['products'] : structured_data()['category:' . $key];
    return $record['@graph'][1]['itemListElement'] ?? [];
}
function render_product_card(array $p): void {
    $id = $p['id']; $category = $p['categoryId']; $name = $p['name']; $code = $p['code'];
    $image = preg_replace('~^\.\./~', '', $p['image']);
    $path = preg_replace('~\.(jpg|png|jpeg)$~i', '', $image);
    $extension = pathinfo($image, PATHINFO_EXTENSION);
    $color = product_colour($p);
    $catalogue = ($GLOBALS['canonical_path'] ?? '') === '/products/' ? 'products/' : 'categories/' . $category . '/';
    $message = "Hello MSR Tent Mart,\n\nI would like to inquire about this product from your catalogue:\n\n• Product Name: {$name}\n• Product Code: {$code}\n• Category: " . ucfirst($category) . "\n• Catalogue Link: " . url($catalogue . '#' . $id) . "\n\nPlease share price, availability, and rental details. Thank you!";
    $wa = 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode($message);
    echo '<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4" id="' . e($id) . '" data-cat="' . e($category) . '" data-colour="' . e($color) . '"><div class="product-card"><div class="product-img-wrap"><span class="product-code-badge">' . e($code) . '</span><picture><source type="image/webp" srcset="' . e(url($path . '.webp')) . '"><img src="' . e(url($image)) . '" alt="' . e($p['altText']) . '" loading="lazy" decoding="async" onerror="handleProductImageError(this, \'' . e($code) . '\')"></picture></div><div class="product-card-body"><div class="product-category-tag">' . e(ucfirst($category)) . '</div><h3 class="product-card-title">' . e($name) . '</h3><p class="product-card-desc mb-2"><small>' . e($p['description']) . '</small></p><div class="product-meta-row"><span class="price-tag enquiry-only">' . e($p['price']) . '</span><a class="btn-enquire" href="' . e($wa) . '" target="_blank" rel="noopener noreferrer" aria-label="Inquire about ' . e($name) . ' on WhatsApp"><i class="fab fa-whatsapp"></i> Inquire</a></div></div></div></div>';
}
