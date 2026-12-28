<div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4" id="<?= e($id) ?>" data-cat="<?= e($category) ?>" data-colour="<?= e($color) ?>"><div class="product-card">
    <div class="product-img-wrap"><span class="product-code-badge"><?= e($code) ?></span><picture><source type="image/webp" srcset="<?= e(url($webp)) ?>"><img src="<?= e(url($image)) ?>" alt="<?= e($altText) ?>" loading="lazy" decoding="async" onerror="handleProductImageError(this, '<?= e($code) ?>')"></picture></div>
    <div class="product-card-body"><div class="product-category-tag"><?= e(ucfirst($category)) ?></div><h3 class="product-card-title"><?= e($name) ?></h3><p class="product-card-desc mb-2"><small><?= e($description) ?></small></p>
        <div class="product-meta-row"><span class="price-tag enquiry-only"><?= e($price) ?></span><a class="btn-enquire" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" aria-label="Inquire about <?= e($name) ?> on WhatsApp"><i class="fab fa-whatsapp"></i> Inquire</a></div>
    </div>
</div></div>
