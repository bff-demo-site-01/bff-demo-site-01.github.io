<section class="hero-carousel" aria-label="<?= e($carousel_label) ?>">
    <div class="hero-carousel-track">
        <?php foreach ($carousel_slides as $index => [$picture, $source, $image]): ?>
        <picture class="carousel-slide<?= $index === 0 ? ' active' : '' ?>">
            <?php if ($source): ?><source<?php foreach ($source as $name => $value): ?> <?= e($name) ?>="<?= e($value) ?>"<?php endforeach; ?>><?php endif; ?>
            <img<?php foreach ($image as $name => $value): ?> <?= e($name) ?>="<?= e($value) ?>"<?php endforeach; ?>>
        </picture>
        <?php endforeach; ?>
    </div>
    <div class="carousel-controls-bar">
        <button type="button" class="carousel-control-btn carousel-prev" aria-label="Previous slide"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
        <div class="carousel-indicators" role="tablist" aria-label="Carousel slide controls">
            <?php foreach ($carousel_slides as $index => $_slide): ?>
            <button type="button" class="carousel-dot<?= $index === 0 ? ' active' : '' ?>" aria-label="Slide <?= e($index + 1) ?>" role="tab" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="carousel-control-btn carousel-next" aria-label="Next slide"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
        <button type="button" class="carousel-control-btn carousel-pause" aria-label="Pause carousel autoplay" aria-pressed="false"><i class="fas fa-pause" aria-hidden="true"></i></button>
    </div>
</section>
