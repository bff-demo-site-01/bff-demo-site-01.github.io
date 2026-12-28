<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'About | MSR Tent Mart & Decorations';
$page_description = 'Learn about MSR Tent Mart in Trichy: wedding and event decoration materials for rent, for sale and decoration across Tamil Nadu.';
$canonical_path = '/about/';
$active_nav = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body data-page-path="<?= e($canonical_path) ?>">

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <section class="services-section py-5">
            <div class="container-max mx-auto px-responsive">
                <div class="text-center mb-5">
                    <p class="section-label">Our Business</p>
                    <h1 class="section-title">About MSR Tent Mart</h1>
                    <div class="section-divider"></div>
                    <a class="section-subtitle" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer" aria-label="High Arc Group on Instagram">Owned by High Arc</a>
                </div>

                <!-- TO CONFIRM: Business founding year, showroom address, operating hours, and team details to be provided by owner -->

                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-lg-8">
                        <p class="lead text-secondary text-center mb-4" data-site-text="INTRO">MSR Tent Mart & Decorations supplies various event decoration items across several collections: sofa sets, traditional seating, decorative screens, artificial flowers, bouquets and other event essentials. The shop has served Trichy and Tamil Nadu since 2017, for rent, for sale and with full decoration.</p>
                        <p class="text-center mb-3"><strong style="color: var(--color-primary);">Serving Trichy and Tamil Nadu since 2017.</strong></p>
<!-- CLIENT-FACTS:START -->
<p class="text-secondary text-center mb-3">Available for rent, for sale, and with full decoration for your function.</p><p class="text-secondary text-center mb-0">We handle events such as birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together and reunions.</p>
<!-- CLIENT-FACTS:END -->
                    </div>
                </div>

                <!-- Product Categories Overview -->
                <div class="mb-5">
                    <h2 class="h3 fw-bold text-center mb-4">Our Catalogue Collections</h2>
                    <div class="row g-4 justify-content-center">
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-couch text-danger me-2"></i>Sofa Collection</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('sofa')) ?> items</p>
                                <p class="small text-secondary mb-3">Sofa sets for weddings and events. Ask on WhatsApp for prices and availability.</p>
                                <a href="../categories/sofa/" class="small text-decoration-none fw-semibold category-card-link">View Sofas &rarr;</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-layer-group text-danger me-2"></i>Mate Collection</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('mate')) ?> items</p>
                                <p class="small text-secondary mb-3">Traditional seating for weddings and events. Ask on WhatsApp for prices and availability.</p>
                                <a href="../categories/mate/" class="small text-decoration-none fw-semibold category-card-link">View Mates &rarr;</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-border-all text-danger me-2"></i>Screen Collection</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('screen')) ?> items</p>
                                <p class="small text-secondary mb-3">Decorative screens and backdrops for weddings and events.</p>
                                <a href="../categories/screen/" class="small text-decoration-none fw-semibold category-card-link">View Screens &rarr;</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-seedling text-danger me-2"></i>Flower Collection</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('flower')) ?> items</p>
                                <p class="small text-secondary mb-3">Artificial flowers, floral runners and hanging flower sets for weddings and events.</p>
                                <a href="../categories/flower/" class="small text-decoration-none fw-semibold category-card-link">View Flowers &rarr;</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-spa text-danger me-2"></i>Bouquet Collection</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('bouquet')) ?> items</p>
                                <p class="small text-secondary mb-3">Bouquets for weddings and events. Ask on WhatsApp for prices and availability.</p>
                                <a href="../categories/bouquet/" class="small text-decoration-none fw-semibold category-card-link">View Bouquets &rarr;</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm">
                                <h3 class="h5 fw-bold text-dark"><i class="fas fa-sun text-danger me-2"></i>Mums & Carnations</h3>
                                <p class="text-muted small mb-2"><?= e(product_count('mums') + product_count('carnation')) ?> items (<?= e(product_count('mums')) ?> Mums, <?= e(product_count('carnation')) ?> Carnations)</p>
                                <p class="small text-secondary mb-3">Mums collection for wedding and event decoration. Ask on WhatsApp for prices and availability.</p>
                                <a href="../categories/mums/" class="small text-decoration-none fw-semibold category-card-link">View Mums &rarr;</a> | <a href="../categories/carnation/" class="small text-decoration-none fw-semibold category-card-link">View Carnations &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How Enquiries Work -->
                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-lg-8">
                        <div class="p-4 rounded-3 border" style="background-color: var(--color-surface); border-color: var(--color-border) !important;">
                            <h3 class="h5 fw-bold mb-3"><i class="fab fa-whatsapp text-success me-2"></i>How to Enquire</h3>
                            <p class="small mb-2 legal-body-text">
                                Customers browse our digital catalogue, select the desired items, and tap the enquiry button on any product card. This prepares a prefilled WhatsApp message containing the product name and code, so you can check pricing, availability and delivery options with us. We reply within 1 day.
                            </p>
                            <p class="small mb-0 legal-body-text">
                                You can also reach out for general enquiries using our direct WhatsApp contact below.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Shared Contact Block -->
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6" data-shared-contact="main">
                        <div class="shared-contact-card p-4 p-md-5 rounded-4 shadow-sm border text-center">
                            <div class="mb-3">
                                <i class="fab fa-whatsapp text-success display-4"></i>
                            </div>
                            <h2 class="h4 fw-bold mb-2">WhatsApp Enquiry</h2>
                            <p class="mb-4">
                                Chat with us directly on WhatsApp to check availability, discuss custom requirements, or request pricing for our event decoration items.
                            </p>
                            <div class="d-flex justify-content-center mb-3">
                                <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2">
                                    <i class="fab fa-whatsapp fs-5"></i> Enquiry on WhatsApp
                                </a>
                            </div>
                            <div class="contact-phone-wrapper d-flex align-items-center justify-content-center flex-wrap gap-2 fw-semibold mb-0">
                                <span><i class="fab fa-whatsapp me-1 text-success"></i> Direct WhatsApp:</span>
                                <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener noreferrer" class="contact-card-phone-link text-nowrap fw-bold"><?= e(PHONE) ?></a>
                            </div>
                            <p class="mt-3 mb-0"><i class="fas fa-envelope me-1"></i> Reach out on email: <a href="mailto:<?= e(EMAIL) ?>" class="contact-card-phone-link text-decoration-underline"><?= e(EMAIL) ?></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
