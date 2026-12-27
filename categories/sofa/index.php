<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Sofa Collection | MSR Tent Mart, Trichy';
$page_description = 'Sofa collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/sofa/';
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
        <section class="hero-carousel" aria-label="Sofa collection carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp" srcset="../../assets/images/products/sofa/ms-w1-001-480w.webp 480w, ../../assets/images/products/sofa/ms-w1-001-768w.webp 768w, ../../assets/images/products/sofa/ms-w1-001.webp 1000w" sizes="(max-width: 768px) 100vw, 1000px">
                    <img src="../../assets/images/products/sofa/ms-w1-001.jpg" alt="Sofa White - W1_001, wedding sofa" fetchpriority="high" width="1000" height="554">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/sofa/sofa-01-480w.webp 480w, ../../assets/images/products/sofa/sofa-01-768w.webp 768w, ../../assets/images/products/sofa/sofa-01.webp 800w" sizes="(max-width: 768px) 100vw, 800px">
                    <img src="../../assets/images/products/sofa/sofa-01.jpeg" alt="White sofas arranged in rows inside an event hall" loading="lazy" decoding="async" width="1080" height="598">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/sofa/ms-yw-002.webp">
                    <img src="../../assets/images/products/sofa/ms-yw-002.jpg" alt="Sofa Yellow, wedding sofa" loading="lazy" decoding="async" width="778" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/sofa/ms-gy-003.webp">
                    <img src="../../assets/images/products/sofa/ms-gy-003.jpg" alt="Sofa Grey, wedding sofa" loading="lazy" decoding="async" width="778" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/sofa/ms-mn-004.webp">
                    <img src="../../assets/images/products/sofa/ms-mn-004.jpg" alt="Sofa Maroon, wedding sofa" loading="lazy" decoding="async" width="778" height="1000">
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
