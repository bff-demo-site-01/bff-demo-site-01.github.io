<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Bouquet Collection | MSR Tent Mart, Trichy';
$page_description = 'Bouquet collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/bouquet/';
$active_nav = 'products';

$carousel_label = 'Bouquet collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/bouquet/mf-bw-017-480w.webp 480w, ../../assets/images/products/bouquet/mf-bw-017-768w.webp 768w, ../../assets/images/products/bouquet/mf-bw-017.webp 800w', 'sizes' => '(max-width: 768px) 100vw, 800px'], ['src' => '../../assets/images/products/bouquet/mf-bw-017.jpg', 'alt' => 'Bouquet White, wedding bouquet', 'fetchpriority' => 'high', 'width' => '1000', 'height' => '667']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/bouquet/mf-bp-018.webp'], ['src' => '../../assets/images/products/bouquet/mf-bp-018.jpg', 'alt' => 'Bouquet Pink, wedding bouquet', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '667']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/bouquet/mf-bwr-019.webp'], ['src' => '../../assets/images/products/bouquet/mf-bwr-019.jpg', 'alt' => 'Bouquet White Red, wedding bouquet', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '667']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/bouquet/mf-bwp-020.webp'], ['src' => '../../assets/images/products/bouquet/mf-bwp-020.jpg', 'alt' => 'Bouquet White Pink, wedding bouquet', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '667']],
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
