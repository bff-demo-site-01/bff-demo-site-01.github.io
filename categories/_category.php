<?php
$category_slug = basename(rtrim($canonical_path, '/'));
$category = category_info($category_slug);
$category_name = $category['name'];
$category_products = products_in($category_slug);
$colour_counts = product_colour_counts($category_slug);
?>
<section class="hero-intro-section">
    <div class="container-max mx-auto px-responsive hero-intro-content">
        <span class="hero-badge">Premium Collection</span>
        <h1 class="hero-title"><?= e($category_name) ?> <span class="accent">Collection</span></h1>
        <p class="hero-description"><?= e($category['description']) ?></p>
        <div class="hero-buttons">
            <a href="../../products/" class="btn btn-hero btn-hero-primary">All Products</a>
            <a href="../../" class="btn btn-hero btn-hero-secondary">Back to Home</a>
        </div>
    </div>
</section>
<section class="services-section">
    <div class="container-max mx-auto px-responsive">
        <div class="text-center mb-5">
            <div class="section-label"><i class="<?= e($category['icon']) ?> me-2"></i><?= e($category_name) ?> Collection</div>
            <h2 class="section-title"><?= e($category_name) ?> Collection (<?= e(count($category_products)) ?> Items)</h2>
            <div class="section-divider"></div>
        </div>
        <div class="category-filter-pills colour-filter-pills" id="colour-filter-wrap" role="group" aria-label="Filter by colour">
            <button type="button" class="filter-pill active" data-colour-filter="all" aria-pressed="true">All colours <span class="pill-count"><?= e(count($category_products)) ?></span></button>
            <?php foreach (['beige','blue','brown','coffee','cyan','gold','green','grey','lavender','maroon','peach','pink','purple','rainbow','red','rose','white','yellow','mixed'] as $colour): $count = $colour_counts[$colour] ?? 0; $disabled = $count === 0; ?>
            <button type="button" class="filter-pill<?= $disabled ? ' colour-filter-disabled' : '' ?>" data-colour-filter="<?= e($colour) ?>" aria-pressed="false"<?= $disabled ? ' disabled aria-disabled="true" tabindex="-1"' : '' ?>><?= e(ucfirst($colour)) ?> <span class="pill-count"><?= e($count) ?></span></button>
            <?php endforeach; ?>
        </div>
        <div class="results-count-bar text-center" id="colour-filter-status" aria-live="polite" hidden></div>
        <div class="row gap-responsive" id="products-grid" data-prerendered="true">
            <?php if ($category_slug === 'mums' || $category_slug === 'carnation'): ?>
            <?php $poster = $category['groupImage']; ?>
            <div class="col-12 mb-4"><div class="alert alert-info py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert"><div><i class="fas fa-palette me-2 fs-5"></i><strong><?= e($category_name) ?> Color Swatch Collection:</strong> Collection reference photo; check availability on WhatsApp.</div><a href="../../<?= e($poster) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">View Full Swatch Poster</a></div></div>
            <?php endif; ?>
            <?php foreach ($category_products as $product) render_product_card($product); ?>
        </div>
    </div>
</section>
</main>
