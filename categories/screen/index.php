<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Screen Collection | MSR Tent Mart, Trichy';
$page_description = 'Screen collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/screen/';
$active_nav = 'products';

$carousel_label = 'Screen collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/screen/ms-w-001-480w.webp 480w, ../../assets/images/products/screen/ms-w-001.webp 800w', 'sizes' => '(max-width: 768px) 100vw, 800px'], ['src' => '../../assets/images/products/screen/ms-w-001.jpg', 'alt' => 'Screen White, wedding screen', 'fetchpriority' => 'high', 'width' => '667', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/screen/ms-g-002.webp'], ['src' => '../../assets/images/products/screen/ms-g-002.jpg', 'alt' => 'Screen Green, wedding screen', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '667', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/screen/ms-l-003.webp'], ['src' => '../../assets/images/products/screen/ms-l-003.jpg', 'alt' => 'Screen Lavender, wedding screen', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '667', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/screen/ms-r-004.webp'], ['src' => '../../assets/images/products/screen/ms-r-004.jpg', 'alt' => 'Screen Red, wedding screen', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '667', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/screen/ms-b-005.webp'], ['src' => '../../assets/images/products/screen/ms-b-005.jpg', 'alt' => 'Screen Blue, wedding screen', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '667', 'height' => '1000']],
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
