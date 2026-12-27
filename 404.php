<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Page Not Found | MSR Tent Mart';
$page_description = 'This page could not be found. Browse our wedding and event decoration collections or contact us on WhatsApp.';
$canonical_path = '/404/';
$active_nav = '404.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- Header loaded dynamically -->
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <section class="services-section py-5 my-5">
            <div class="container-max mx-auto px-responsive text-center">
                <div class="py-5">
                    <span class="badge-accent mb-3">Error 404</span>
                    <h1 class="display-4 fw-bold mt-2 mb-3 section-title">Page Not Found</h1>
                    <div class="section-divider mb-4"></div>
                    <p class="legal-body-text fs-5 mx-auto mb-4" style="max-width: 36rem;">
                        The page you are looking for does not exist or may have been moved.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                        <a href="/" class="btn btn-hero btn-hero-primary px-4 py-2">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                        <a href="/products/" class="btn btn-hero btn-hero-secondary px-4 py-2" style="background-color: var(--primary-color); color: white; border-color: var(--primary-color);">
                            <i class="fas fa-boxes-stacked me-2"></i>View Our Products
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer loaded dynamically -->
    <?php include __DIR__ . '/includes/footer.php'; ?>


</body>
</html>
