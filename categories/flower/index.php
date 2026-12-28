<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Flower Collection | MSR Tent Mart, Trichy';
$page_description = 'Flower collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/flower/';
$active_nav = 'products';

$carousel_label = 'Flower collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/flower/mf-pr-001-480w.webp 480w, ../../assets/images/products/flower/mf-pr-001-768w.webp 768w, ../../assets/images/products/flower/mf-pr-001.webp 800w', 'sizes' => '(max-width: 768px) 100vw, 800px'], ['src' => '../../assets/images/products/flower/mf-pr-001.jpg', 'alt' => 'Flower Pink Rose, wedding flower', 'fetchpriority' => 'high', 'width' => '1000', 'height' => '449']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/flower/mf-pwr1-012.webp'], ['src' => '../../assets/images/products/flower/mf-pwr1-012.jpg', 'alt' => 'Flower Pink White Red - PWR1_012, wedding flower', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '590']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/flower/mf-pwr2-013.webp'], ['src' => '../../assets/images/products/flower/mf-pwr2-013.jpg', 'alt' => 'Flower Pink White Red - PWR2_013, wedding flower', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '602']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/flower/mf-r-003.webp'], ['src' => '../../assets/images/products/flower/mf-r-003.jpg', 'alt' => 'Flower Red - Runner, wedding flower', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '479']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/flower/mf-w-010.webp'], ['src' => '../../assets/images/products/flower/mf-w-010.jpg', 'alt' => 'Flower White - Runner W_010, wedding flower', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '549']],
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
