<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Contact | MSR Tent Mart & Decorations';
$page_description = 'Message us on WhatsApp for wedding and event decoration prices and availability in Trichy and Tamil Nadu. We reply within 1 day.';
$canonical_path = '/contact/';
$active_nav = 'contact';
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
                    <p class="section-label">Get in Touch</p>
                    <h1 class="section-title">Contact Us</h1>
                    <div class="section-divider"></div>
                </div>

                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-md-8 col-lg-6 text-center">
                        <p class="lead text-secondary mb-4" data-site-text="ENQUIRY_TEXT">Message us on WhatsApp for prices and availability. We reply within 1 day.</p>
                    </div>
                </div>

                <!-- Shared Contact Block -->
                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-md-8 col-lg-6" data-shared-contact="main">
<!-- MAIN-CONTACT:START -->
<div class="contact-page-block">
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary d-flex align-items-center justify-content-center gap-2 w-100"><i class="fab fa-whatsapp fs-5" aria-hidden="true"></i> Enquiry on WhatsApp</a>
            <div class="contact-detail-list"><h2 class="contact-details-heading">Contact details</h2>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="far fa-clock" aria-hidden="true"></i></span><div><div class="contact-detail-label">Hours</div><div class="contact-detail-value" data-opening-hours>Open: <?= e(HOURS) ?> (All days)</div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-phone" aria-hidden="true"></i></span><div><div class="contact-detail-label">Call or WhatsApp</div><div class="contact-detail-value"><a href="tel:<?= e(PHONE_E164) ?>"><?= e(PHONE) ?></a> <button type="button" class="btn btn-sm btn-outline-secondary btn-copy-phone" aria-label="Copy phone number" data-phone="<?= e(PHONE) ?>" onclick="copyContactPhone(this)">Copy</button></div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span><div><div class="contact-detail-label">Email</div><div class="contact-detail-value"><a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a><br><a href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= e(SUPPORT_EMAIL) ?></a></div></div></div>
            <div class="contact-detail-row"><span class="contact-detail-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span><div><div class="contact-detail-label">Address</div><div class="contact-detail-value" data-shop-address><?= e(ADDRESS) ?><br><a href="https://maps.app.goo.gl/oxyQLmwmkygmHtnC6?g_st=ac" target="_blank" rel="noopener noreferrer">Get directions</a></div></div></div></div><div class="copy-status-sr visually-hidden" aria-live="polite"></div></div>
<!-- MAIN-CONTACT:END -->
</div>
                </div>

                <!-- CLIENT-FACTS:START -->
<section class="row justify-content-center mb-5" aria-labelledby="delivery-rental"><div class="col-12 col-lg-8"><h2 class="h3 mb-4" id="delivery-rental">Delivery and rental</h2>
            <p>We deliver all over Tamil Nadu. Please inform us at least 2 days in advance.</p>
            <p>The rental period is up to 3 days.</p>
            <p>For customers outside Trichy, full payment is made first and then we deliver.</p>
            <p>Within Trichy, half the payment is paid in advance and the rest at the time of delivery.</p>
            <a href="/faq/">Read our frequently asked questions</a></div></section>
<!-- CLIENT-FACTS:END -->
<div class="footer-social d-flex justify-content-center gap-3 mb-4">
<!-- SOCIAL:START -->
<a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
<a href="<?= e(FACEBOOK) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
<a href="<?= e(YOUTUBE) ?>" target="_blank" rel="noopener noreferrer" aria-label="Youtube"><i class="fab fa-youtube"></i></a>
<!-- SOCIAL:END -->
</div>
                <!-- Link Back to Catalogue -->
                <div class="text-center">
                    <a href="../products/" class="btn btn-outline-secondary px-4 py-2">
                        <i class="fas fa-boxes me-2"></i>Browse All Products
                    </a>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
