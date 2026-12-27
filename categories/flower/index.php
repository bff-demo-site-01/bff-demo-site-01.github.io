<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Flower Collection | MSR Tent Mart, Trichy';
$page_description = 'Flower collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/flower/';
$active_nav = 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- Header will be loaded dynamically -->
    <?php include __DIR__ . '/../../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <!-- Hero Image Carousel -->
        <section class="hero-carousel" aria-label="Flower collection carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp" srcset="../../assets/images/products/flower/mf-pr-001-480w.webp 480w, ../../assets/images/products/flower/mf-pr-001-768w.webp 768w, ../../assets/images/products/flower/mf-pr-001.webp 800w" sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../../assets/images/products/flower/mf-pr-001.jpg" alt="Flower Pink Rose, wedding flower" fetchpriority="high" width="1000" height="449">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/flower/mf-pwr1-012.webp">
                    <img src="../../assets/images/products/flower/mf-pwr1-012.jpg" alt="Flower Pink White Red - PWR1_012, wedding flower" loading="lazy" decoding="async" width="1000" height="590">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/flower/mf-pwr2-013.webp">
                    <img src="../../assets/images/products/flower/mf-pwr2-013.jpg" alt="Flower Pink White Red - PWR2_013, wedding flower" loading="lazy" decoding="async" width="1000" height="602">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/flower/mf-r-003.webp">
                    <img src="../../assets/images/products/flower/mf-r-003.jpg" alt="Flower Red - Runner, wedding flower" loading="lazy" decoding="async" width="1000" height="479">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/flower/mf-w-010.webp">
                    <img src="../../assets/images/products/flower/mf-w-010.jpg" alt="Flower White - Runner W_010, wedding flower" loading="lazy" decoding="async" width="1000" height="549">
                </picture>
            </div>
            <div class="carousel-controls-bar">
                <button type="button" class="carousel-control-btn carousel-prev" aria-label="Previous slide">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="carousel-indicators" role="tablist" aria-label="Carousel slide controls">
                    <button type="button" class="carousel-dot active" aria-label="Slide 1" role="tab" aria-selected="true"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 2" role="tab" aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 3" role="tab" aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 4" role="tab" aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 5" role="tab" aria-selected="false"></button>
                </div>
                <button type="button" class="carousel-control-btn carousel-next" aria-label="Next slide">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
                <button type="button" class="carousel-control-btn carousel-pause" aria-label="Pause carousel autoplay" aria-pressed="false">
                    <i class="fas fa-pause" aria-hidden="true"></i>
                </button>
            </div>
        </section>
<?php include __DIR__ . '/../_category.php'; ?>


    <!-- Footer will be loaded dynamically -->
    <?php include __DIR__ . '/../../includes/footer.php'; ?>

</body>
</html>
