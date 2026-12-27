<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Carnation Collection | MSR Tent Mart, Trichy';
$page_description = 'Carnation collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/carnation/';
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
        <section class="hero-carousel" aria-label="Carnation collection carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <img src="../../assets/images/products/carnation/carnation-group-reference.png" alt="Carnation collection reference poster showing multiple flower colours" fetchpriority="high" width="836" height="567">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/gallery/msr-tent-mart-white-red-rose-opt-480w.webp 480w, ../../assets/images/gallery/msr-tent-mart-white-red-rose-opt.webp 810w" sizes="(max-width: 768px) 100vw, 810px">
                    <img src="../../assets/images/gallery/msr-tent-mart-white-red-rose-opt.jpg" alt="Round arrangements of red and white flowers" loading="lazy" decoding="async" width="810" height="1080">
                </picture>
            </div>
            <div class="carousel-controls-bar">
                <button type="button" class="carousel-control-btn carousel-prev" aria-label="Previous slide">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="carousel-indicators" role="tablist" aria-label="Carousel slide controls">
                    <button type="button" class="carousel-dot active" aria-label="Slide 1" role="tab" aria-selected="true"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 2" role="tab" aria-selected="false"></button>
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
