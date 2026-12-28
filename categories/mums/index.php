<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Mums Collection | MSR Tent Mart, Trichy';
$page_description = 'Mums collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/mums/';
$active_nav = 'products';

$carousel_label = 'Mums collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], null, ['src' => '../../assets/images/products/mums/mums-group-reference.jpg', 'alt' => 'Mums collection reference poster showing multiple flower colours', 'fetchpriority' => 'high', 'width' => '880', 'height' => '880']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/gallery/msr-tent-mart-white-red-rose-opt-480w.webp 480w, ../../assets/images/gallery/msr-tent-mart-white-red-rose-opt.webp 810w', 'sizes' => '(max-width: 768px) 100vw, 810px'], ['src' => '../../assets/images/gallery/msr-tent-mart-white-red-rose-opt.jpg', 'alt' => 'Round arrangements of red and white flowers', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '810', 'height' => '1080']],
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
