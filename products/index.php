<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Event Products in Trichy | MSR Tent Mart';
$page_description = 'Wedding and event decoration materials in Trichy and across Tamil Nadu. Browse our collections and enquire on WhatsApp.';
$canonical_path = '/products/';
$active_nav = 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- Header will be loaded dynamically -->
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <!-- Hero Image Carousel -->
        <section class="hero-carousel" aria-label="Products showcase carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp"
                        srcset="../assets/images/products/sofa/ms-w1-001-480w.webp 480w, ../assets/images/products/sofa/ms-w1-001-768w.webp 768w, ../assets/images/products/sofa/ms-w1-001.webp 1000w"
                        sizes="(max-width: 768px) 100vw, 1000px">
                    <img src="../assets/images/products/sofa/ms-w1-001.jpg" alt="Sofa White - W1_001, wedding sofa"
                        fetchpriority="high" width="1000" height="554">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="../assets/images/products/flower/mf-pr-001-480w.webp 480w, ../assets/images/products/flower/mf-pr-001-768w.webp 768w, ../assets/images/products/flower/mf-pr-001.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../assets/images/products/flower/mf-pr-001.jpg"
                        alt="Flower Pink Rose, wedding flower" loading="lazy" decoding="async" width="1000" height="449">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="../assets/images/products/bouquet/mf-bw-017-480w.webp 480w, ../assets/images/products/bouquet/mf-bw-017-768w.webp 768w, ../assets/images/products/bouquet/mf-bw-017.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../assets/images/products/bouquet/mf-bw-017.jpg" alt="Bouquet White, wedding bouquet"
                        loading="lazy" decoding="async" width="1000" height="667">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../assets/images/products/mate/mm-gy-001.webp">
                    <img src="../assets/images/products/mate/mm-gy-001.jpg" alt="Mate 5223 Grey, wedding mate"
                        loading="lazy" decoding="async" width="652" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="../assets/images/products/screen/ms-w-001-480w.webp 480w, ../assets/images/products/screen/ms-w-001.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../assets/images/products/screen/ms-w-001.jpg"
                        alt="Screen White, wedding screen" loading="lazy" decoding="async" width="667" height="1000">
                </picture>
            </div>
            <div class="carousel-controls-bar">
                <button type="button" class="carousel-control-btn carousel-prev" aria-label="Previous slide">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="carousel-indicators" role="tablist" aria-label="Carousel slide controls">
                    <button type="button" class="carousel-dot active" aria-label="Slide 1" role="tab"
                        aria-selected="true"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 2" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 3" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 4" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 5" role="tab"
                        aria-selected="false"></button>
                </div>
                <button type="button" class="carousel-control-btn carousel-next" aria-label="Next slide">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
                <button type="button" class="carousel-control-btn carousel-pause" aria-label="Pause carousel autoplay"
                    aria-pressed="false">
                    <i class="fas fa-pause" aria-hidden="true"></i>
                </button>
            </div>
        </section>

        <!-- Hero Intro Section (Below Carousel) -->
        <section class="hero-intro-section">
            <div class="container-max mx-auto px-responsive hero-intro-content">
                <span class="hero-badge">Complete Collection</span>
                <h1 class="hero-title">
                    Our <span class="accent">Products</span>
                </h1>
                <p class="hero-description" data-site-text="INTRO">We supply premium wedding and event decoration materials, including sofa sets, traditional seating, decorative screens, artificial flowers, bouquets and other event essentials. We help customers create elegant and memorable event spaces.</p>
                <div class="hero-buttons">
                    <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials."
                        target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary"><i
                            class="fab fa-whatsapp me-2"></i>Enquire on WhatsApp</a>
                    <a href="../" class="btn btn-hero btn-hero-secondary">Back to Home</a>
                </div>
            </div>
        </section>

        <!-- Products by Category / Filtered View -->
        <div id="products-container" class="py-5">
<!-- PRODUCTS:START -->
<div class="container-max mx-auto px-responsive pt-4">
<div class="catalogue-toolbar">
    <div class="search-box-wrapper"><i class="fas fa-search"></i><input type="text" id="catalogue-search" class="catalogue-search-input" placeholder="Search by product name, code (e.g. MS_W1_001)..." value="" /></div>
    <div class="category-filter-pills" id="filter-pills-wrap">
        <button type="button" class="filter-pill active" data-cat="all" aria-pressed="true">All Products <span class="pill-count"><?= e(count(products())) ?></span></button>
        <?php foreach (['sofa'=>'fas fa-couch','mate'=>'fas fa-chair','screen'=>'fas fa-columns','flower'=>'fas fa-flower','bouquet'=>'fas fa-seedling','mums'=>'fas fa-spa','carnation'=>'fas fa-leaf'] as $category => $icon): ?>
        <button type="button" class="filter-pill" data-cat="<?= e($category) ?>" aria-pressed="false"><i class="<?= e($icon) ?> me-1" aria-hidden="true"></i><?= e(ucfirst($category)) ?> <span class="pill-count"><?= e(product_count($category)) ?></span></button>
        <?php endforeach; ?>
    </div>
</div>
<div class="category-filter-pills colour-filter-pills" id="colour-filter-wrap" role="group" aria-label="Filter by colour">
    <?php $colour_counts = product_colour_counts(); ?>
    <button type="button" class="filter-pill active" data-colour-filter="all" aria-pressed="true">All colours <span class="pill-count"><?= e(count(products())) ?></span></button>
    <?php foreach (['beige','blue','brown','coffee','cyan','gold','green','grey','lavender','maroon','peach','pink','purple','rainbow','red','rose','white','yellow','mixed'] as $colour): $count = $colour_counts[$colour] ?? 0; $disabled = $count === 0; ?>
    <button type="button" class="filter-pill<?= $disabled ? ' colour-filter-disabled' : '' ?>" data-colour-filter="<?= e($colour) ?>" aria-pressed="false"<?= $disabled ? ' disabled aria-disabled="true" tabindex="-1"' : '' ?>><?= e(ucfirst($colour)) ?> <span class="pill-count"><?= e($count) ?></span></button>
    <?php endforeach; ?>
</div>
<div class="results-count-bar text-center" id="results-count">Showing <strong><?= e(count(products())) ?></strong> of <?= e(count(products())) ?> products</div>
<div class="row gap-responsive" id="all-products-grid" data-prerendered="true">
<?php
$product_data = products();
$category_names = ['sofa'=>'Sofa','mate'=>'Mate','screen'=>'Screen','flower'=>'Flower','bouquet'=>'Bouquet','mums'=>'Mums','carnation'=>'Carnation'];
foreach ($category_names as $category_id => $category_name) {
    echo '<section class="col-12" aria-labelledby="group-' . e($category_id) . '"><h2 class="h3 section-title mb-4" id="group-' . e($category_id) . '">' . e($category_name) . ' Collection</h2><div class="row gap-responsive">';
    foreach (products_in($category_id) as $product) render_product_card($product);
    echo '</div></section>';
}
?>
</div></div>
<!-- PRODUCTS:END -->
</div>
    </main>

    <!-- Footer will be loaded dynamically -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
