<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Mate Collection | MSR Tent Mart, Trichy';
$page_description = 'Mate collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/mate/';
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
        <section class="hero-carousel" aria-label="Mate collection carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp" srcset="../../assets/images/products/mate/mm-gy-001.webp">
                    <img src="../../assets/images/products/mate/mm-gy-001.jpg" alt="Mate 5223 Grey, wedding mate" fetchpriority="high" width="652" height="1000">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/mate/mate-02.webp">
                    <img src="../../assets/images/products/mate/mate-02.jpeg" alt="Cyan and white repeating pattern on a mate roll" loading="lazy" decoding="async" width="963" height="1280">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/mate/mm-gd-005.webp">
                    <img src="../../assets/images/products/mate/mm-gd-005.jpg" alt="Mate 1284 Gold, wedding mate" loading="lazy" decoding="async" width="1000" height="515">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/mate/mm-rd4-013.webp">
                    <img src="../../assets/images/products/mate/mm-rd4-013.jpg" alt="Shubham Mate 3500 Red, wedding mate" loading="lazy" decoding="async" width="1000" height="750">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp" srcset="../../assets/images/products/mate/mate-07.webp">
                    <img src="../../assets/images/products/mate/mate-07.jpeg" alt="Coffee-coloured mate roll with a repeating outlined pattern" loading="lazy" decoding="async" width="1080" height="1080">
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
