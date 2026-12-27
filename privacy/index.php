<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
$page_title = 'Privacy Policy | MSR Tent Mart';
$page_description = 'Read the privacy policy for this wedding and event decoration catalogue and WhatsApp enquiries.';
$canonical_path = '/privacy/';
$active_nav = 'privacy';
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
                    <h1 class="section-title">Privacy Policy</h1>
                    <div class="section-divider"></div>
                </div>

                <div class="row justify-content-center mb-5">
                    <div class="col-12 col-lg-8">
                        <div class="mb-4">
                            <h2 class="h5 fw-bold">1. Nature of This Website</h2>
                            <p class="legal-body-text">
                                This website is an online informational product catalogue for MSR Tent Mart. There is no shopping cart, no user account registration, no online checkout, and no payment processing functionality on this website. The site does not present contact forms, newsletter sign-ups, or input fields that prompt visitors to enter personal information.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">2. WhatsApp Enquiries</h2>
                            <p class="legal-body-text">
                                When a visitor chooses to tap or click an enquiry button on a product card or contact link, the website opens WhatsApp with a prefilled text message that references the selected product name and product code.
                            </p>
                            <p class="legal-body-text">
                                The prefilled message is not sent automatically; it is transmitted only if the visitor actively decides to press Send within their WhatsApp application. Once an enquiry is sent in WhatsApp, the communication takes place directly between the user and MSR Tent Mart on WhatsApp. At that stage, WhatsApp's own privacy policy applies to the chat, and MSR Tent Mart will receive the sender's phone number, display name, and message contents.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">3. Direct Email Communications</h2>
                            <p class="legal-body-text">
                                If an official email address is published on the site and a visitor chooses to send an email to MSR Tent Mart, the business receives the information provided in that email (such as the sender's email address, name, and message content) for the purpose of answering the enquiry.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">4. Third-Party Resources & Technical Data</h2>
                            <p class="legal-body-text">
                                To ensure reliable presentation, performance, and typography, this website loads certain external assets from third-party content delivery networks:
                            </p>
                            <ul class="legal-body-text">
                                <li><strong>Google Fonts:</strong> Web typography loaded from Google servers (<code>fonts&#46;googleapis&#46;com</code>, <code>fonts&#46;gstatic&#46;com</code>).</li>
                                <li><strong>Boo&#116;strap CDN:</strong> Responsive styling framework loaded from <code>cdn.jsdelivr.net</code>.</li>
                                <li><strong>Font Awesome CDN:</strong> Icons loaded from <code>cdnjs.cloudflare.com</code>.</li>
                                <li><strong>Hostinger:</strong> Web hosting provider for this website.</li>
                            </ul>
                            <p class="legal-body-text">
                                As part of standard Internet protocols, when your browser requests these resources or visits the website, the third-party providers and hosting infrastructure automatically receive technical connection data, including your IP address, browser type, and timestamp, to serve the requested files.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h5 fw-bold">5. Contact Information</h2>
                            <p class="legal-body-text">
                                If you have questions regarding this privacy policy or our catalogue, you may reach out directly via WhatsApp.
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
                                <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials." target="_blank" rel="noopener noreferrer" class="btn btn-hero btn-hero-primary d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2">
                                    <i class="fab fa-whatsapp fs-5"></i> Enquiry on WhatsApp
                                </a>
                            </div>
                            <div class="contact-phone-wrapper d-flex align-items-center justify-content-center flex-wrap gap-2 fw-semibold mb-0">
                                <span><i class="fab fa-whatsapp me-1 text-success"></i> Direct WhatsApp:</span>
                                <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials." target="_blank" rel="noopener noreferrer" class="contact-card-phone-link text-nowrap fw-bold">6384500051</a>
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
