<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Screen Collection | MSR Tent Mart, Trichy';
$page_description = 'Screen collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/screen/';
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
        <section class="hero-carousel" aria-label="Screen collection carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp" srcset="../../assets/images/products/screen/ms-w-001-480w.webp 480w, ../../assets/images/products/screen/ms-w-001.webp 800w" sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../../assets/images/products/screen/ms-w-001.jpg" alt="Screen White, wedding screen" fetchpriority="high" width="667" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/screen/ms-g-002.webp">
                    <img src="../../assets/images/products/screen/ms-g-002.jpg" alt="Screen Green, wedding screen" loading="lazy" decoding="async" width="667" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/screen/ms-l-003.webp">
                    <img src="../../assets/images/products/screen/ms-l-003.jpg" alt="Screen Lavender, wedding screen" loading="lazy" decoding="async" width="667" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/screen/ms-r-004.webp">
                    <img src="../../assets/images/products/screen/ms-r-004.jpg" alt="Screen Red, wedding screen" loading="lazy" decoding="async" width="667" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/screen/ms-b-005.webp">
                    <img src="../../assets/images/products/screen/ms-b-005.jpg" alt="Screen Blue, wedding screen" loading="lazy" decoding="async" width="667" height="1000">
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
