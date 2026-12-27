<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Terms of Use | MSR Tent Mart';
$page_description = 'Read the terms of use for this wedding and event decoration catalogue. Contact us on WhatsApp with questions.';
$canonical_path = '/terms/';
$active_nav = 'terms';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main id="main-content" tabindex="-1">
        <section class="services-section py-5">
            <div class="container-max mx-auto px-responsive">

                <div class="text-center mb-5">
                    <p class="section-label">Legal Information</p>
                    <h1 class="section-title">Terms of Use</h1>
                    <div class="section-divider"></div>
                </div>

                <!-- TO CONFIRM: Booking confirmation terms and when an enquiry is deemed a confirmed order -->
                <!-- TO CONFIRM: Rental duration, security deposit, delivery, setup, and pickup terms -->
                <!-- TO CONFIRM: Cancellation, refund, damage, and replacement policies -->
                <!-- TO CONFIRM: Liability limitations and governing jurisdiction/law -->
                <!-- TO CONFIRM: Photo/color variance disclaimers and product specification accuracy -->
                <!-- TO CONFIRM: Terms modification and update notification policy -->

                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-lg-8">
                        <div class="mb-4">
                            <h2 class="h5 fw-bold">1. Catalogue Purpose</h2>
                            <p class="legal-body-text">
                                This website serves solely as an informational online product catalogue showcasing
                                decorative event materials and tent mart items offered by MSR Tent Mart, Trichy. The display of
                                products on this website does not constitute an instant online sale or binding contract.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">2. Enquiries & Transactions</h2>
                            <p class="legal-body-text">
                                All customer enquiries are conducted directly through WhatsApp or call or email. There is no
                                automated checkout, shopping cart, or payment gateway on this website. Any agreements
                                regarding item availability, rental periods, deposits, or delivery are discussed and
                                finalized directly with MSR Tent Mart.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">3. Pricing</h2>
                            <p class="legal-body-text">
                                Product prices are indicated as "Price on Request". Final pricing depends on quantity,
                                rental duration, event dates, and seasonal availability, and will be communicated
                                directly during WhatsApp or email consultation.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">4. Questions & Support</h2>
                            <p class="legal-body-text">
                                For any questions regarding our terms or product catalogue, please reach out via our
                                WhatsApp contact below.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">5. Delivery</h2>
                            <p class="legal-body-text">Delivery charge is included in the quoted price.</p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">6. Late Return</h2>
                            <p class="legal-body-text">10% of the total charge is charged for a late return.</p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">7. Cancellation</h2>
                            <p class="legal-body-text">The advance amount is refunded on cancellation.</p>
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
                                Chat with us directly on WhatsApp to check availability, discuss custom requirements, or
                                request pricing for our event decoration items.
                            </p>
                            <div class="d-flex justify-content-center mb-3">
                                <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials."
                                    target="_blank" rel="noopener noreferrer"
                                    class="btn btn-hero btn-hero-primary d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2">
                                    <i class="fab fa-whatsapp fs-5"></i> Enquiry on WhatsApp
                                </a>
                            </div>
                            <div
                                class="contact-phone-wrapper d-flex align-items-center justify-content-center flex-wrap gap-2 fw-semibold mb-0">
                                <span><i class="fab fa-whatsapp me-1 text-success"></i> Direct WhatsApp:</span>
                                <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials."
                                    target="_blank" rel="noopener noreferrer"
                                    class="contact-card-phone-link text-nowrap fw-bold">6384500051</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
