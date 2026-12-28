<?php
$head_path = $canonical_path ?? '/';
$is_home = $head_path === '/';
$is_product_list = $head_path === '/products/';
$is_category = preg_match('~^/categories/([a-z]+)/$~', $head_path, $category_match) === 1;
$head_category = $is_category ? $category_match[1] : '';
$head_css = ['/assets/css/variables-theme.css', '/assets/css/globals.css'];
if ($head_path !== '/404/') {
    $head_css[] = '/assets/css/index.css';
    $head_css[] = '/assets/css/catalogue.css';
}
$head_css[] = '/assets/css/footer.css';

if ($is_home) {
    $head_jsonld = jsonld_render([jsonld_organization(), jsonld_website()]);
} elseif ($is_product_list) {
    $head_jsonld = jsonld_render([jsonld_product_list(products()), jsonld_breadcrumb(breadcrumb_items('products'))]);
} elseif ($is_category && in_array($head_category, ['sofa','mate','screen','flower','bouquet','mums','carnation'], true)) {
    $head_jsonld = jsonld_render([jsonld_collection($head_category), jsonld_breadcrumb(breadcrumb_items($head_category))]);
} elseif ($head_path === '/faq/') {
    $head_jsonld = jsonld_render([jsonld_faq(faq_items())], false);
} else {
    $head_jsonld = '';
}
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>
    (function () {
        try {
            var saved = localStorage.getItem('msr-theme');
            var sysDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = saved || (sysDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
            if (theme === 'dark') document.documentElement.classList.add('dark-mode');
        } catch (e) { }
    })();
</script>
<?php if ($is_home): ?>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="image" type="image/webp" href="/assets/images/gallery/msr-tent-mart-hero-img-opt-768w.webp" imagesrcset="/assets/images/gallery/msr-tent-mart-hero-img-opt-480w.webp 480w, /assets/images/gallery/msr-tent-mart-hero-img-opt-768w.webp 768w, /assets/images/gallery/msr-tent-mart-hero-img-opt.webp 1200w" imagesizes="(max-width: 480px) 480px, (max-width: 768px) 768px, 1200px" fetchpriority="high">
<?php elseif ($is_product_list): ?>
<link rel="preload" as="image" href="/assets/images/products/sofa/ms-w1-001.jpg" fetchpriority="high">
<?php elseif ($is_category): ?>
<?php $head_category_info = category_info($head_category); if ($head_category_info): ?><link rel="preload" as="image" href="<?= e(url(ltrim($head_category_info['heroImage'], './'))) ?>" fetchpriority="high"><?php endif; ?>
<?php endif; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" integrity="sha384-iw3OoTErCYJJB9mCa8LNS2hbsQ7M3C0EpIsO/H5+EGAkPGc6rk+V8i04oW/K5xq0" crossorigin="anonymous">
<?php foreach ($head_css as $stylesheet): ?><link href="<?= e($stylesheet) ?>" rel="stylesheet">
<?php endforeach; ?>
<link rel="icon" type="image/x-icon" href="/assets/images/icons/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/images/icons/favicon-32.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/icons/apple-touch-icon.png">
<link rel="manifest" href="/assets/site.webmanifest">
<meta name="theme-color" content="#800000">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_description) ?>">
<link rel="canonical" href="<?= e(url($canonical_path)) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:url" content="<?= e(url($canonical_path)) ?>">
<meta property="og:image" content="<?= e(url('assets/images/og/msr-og-1200x630.jpg')) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="MSR Tent Mart wedding tent setup with floral canopy and dining table in Trichy">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page_title) ?>">
<meta name="twitter:description" content="<?= e($page_description) ?>">
<meta name="twitter:url" content="<?= e(url($canonical_path)) ?>">
<meta name="twitter:image" content="<?= e(url('assets/images/og/msr-og-1200x630.jpg')) ?>">
<meta name="twitter:image:alt" content="MSR Tent Mart wedding tent setup with floral canopy and dining table in Trichy">
<meta name="twitter:site_name" content="<?= e(SITE_NAME) ?>">
<script type="application/json" id="catalogue-data"><?= json_encode(products_data(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<?= $head_jsonld ?>
