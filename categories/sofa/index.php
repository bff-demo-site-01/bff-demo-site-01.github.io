<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Sofa Collection | MSR Tent Mart, Trichy';
$page_description = 'Sofa collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/sofa/';
$active_nav = 'products';

$carousel_label = 'Sofa collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/sofa/ms-w1-001-480w.webp 480w, ../../assets/images/products/sofa/ms-w1-001-768w.webp 768w, ../../assets/images/products/sofa/ms-w1-001.webp 1000w', 'sizes' => '(max-width: 768px) 100vw, 1000px'], ['src' => '../../assets/images/products/sofa/ms-w1-001.jpg', 'alt' => 'Sofa White - W1_001, wedding sofa', 'fetchpriority' => 'high', 'width' => '1000', 'height' => '554']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/sofa/sofa-01-480w.webp 480w, ../../assets/images/products/sofa/sofa-01-768w.webp 768w, ../../assets/images/products/sofa/sofa-01.webp 800w', 'sizes' => '(max-width: 768px) 100vw, 800px'], ['src' => '../../assets/images/products/sofa/sofa-01.jpeg', 'alt' => 'White sofas arranged in rows inside an event hall', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1080', 'height' => '598']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/sofa/ms-yw-002.webp'], ['src' => '../../assets/images/products/sofa/ms-yw-002.jpg', 'alt' => 'Sofa Yellow, wedding sofa', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '778', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/sofa/ms-gy-003.webp'], ['src' => '../../assets/images/products/sofa/ms-gy-003.jpg', 'alt' => 'Sofa Grey, wedding sofa', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '778', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/sofa/ms-mn-004.webp'], ['src' => '../../assets/images/products/sofa/ms-mn-004.jpg', 'alt' => 'Sofa Maroon, wedding sofa', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '778', 'height' => '1000']],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../includes/head.php'; ?>
</head>
<body data-page-path="<?= e($canonical_path) ?>">

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php include __DIR__ . '/../../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <!-- Hero Image Carousel -->
        <?php include __DIR__ . '/../_carousel.php'; ?>
<?php include __DIR__ . '/../_category.php'; ?>



    <?php include __DIR__ . '/../../includes/footer.php'; ?>

</body>
</html>
