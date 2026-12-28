<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Wedding Mate Collection | MSR Tent Mart, Trichy';
$page_description = 'Mate collection for weddings and events in Trichy and across Tamil Nadu. Enquire on WhatsApp about our decoration materials.';
$canonical_path = '/categories/mate/';
$active_nav = 'products';

$carousel_label = 'Mate collection carousel';
$carousel_slides = [
    [['class' => 'carousel-slide active'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/mate/mm-gy-001.webp'], ['src' => '../../assets/images/products/mate/mm-gy-001.jpg', 'alt' => 'Mate 5223 Grey, wedding mate', 'fetchpriority' => 'high', 'width' => '652', 'height' => '1000']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/mate/mate-02.webp'], ['src' => '../../assets/images/products/mate/mate-02.jpeg', 'alt' => 'Cyan and white repeating pattern on a mate roll', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '963', 'height' => '1280']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/mate/mm-gd-005.webp'], ['src' => '../../assets/images/products/mate/mm-gd-005.jpg', 'alt' => 'Mate 1284 Gold, wedding mate', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '515']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/mate/mm-rd4-013.webp'], ['src' => '../../assets/images/products/mate/mm-rd4-013.jpg', 'alt' => 'Shubham Mate 3500 Red, wedding mate', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1000', 'height' => '750']],
    [['class' => 'carousel-slide'], ['type' => 'image/webp', 'srcset' => '../../assets/images/products/mate/mate-07.webp'], ['src' => '../../assets/images/products/mate/mate-07.jpeg', 'alt' => 'Coffee-coloured mate roll with a repeating outlined pattern', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1080', 'height' => '1080']],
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
