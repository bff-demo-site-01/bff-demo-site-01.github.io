<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Wedding &amp; Event Materials in Trichy | MSR Tent Mart';
$page_description = 'Wedding and event decoration materials for rent, for sale and decoration in Trichy and all over Tamil Nadu. Enquire on WhatsApp.';
$canonical_path = '/';
$active_nav = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php include __DIR__ . '/includes/header.php'; ?>



    <main id="main-content" tabindex="-1">

        <!-- Hero Image Carousel -->
        <section class="hero-carousel hero-carousel-home" aria-label="Featured showcase carousel">
            <div class="hero-carousel-track">
                <picture class="carousel-slide active">
                    <source type="image/webp" media="(max-width: 768px)"
                        srcset="assets/images/gallery/msr-tent-mart-hero-img-opt-480w.webp 480w, assets/images/gallery/msr-tent-mart-hero-img-opt-768w.webp 768w"
                        sizes="(max-width: 480px) 480px, 768px">
                    <source type="image/webp"
                        srcset="assets/images/gallery/msr-tent-mart-hero-img-opt-768w.webp 768w, assets/images/gallery/msr-tent-mart-hero-img-opt.webp 1200w"
                        sizes="(max-width: 768px) 100vw, 1200px">
                    <source media="(max-width: 768px)"
                        srcset="assets/images/gallery/msr-tent-mart-hero-img-opt-480w.jpg 480w, assets/images/gallery/msr-tent-mart-hero-img-opt-768w.jpg 768w"
                        sizes="(max-width: 480px) 480px, 768px">
                    <img src="assets/images/gallery/msr-tent-mart-hero-img-opt.jpg"
                        srcset="assets/images/gallery/msr-tent-mart-hero-img-opt-480w.jpg 480w, assets/images/gallery/msr-tent-mart-hero-img-opt-768w.jpg 768w, assets/images/gallery/msr-tent-mart-hero-img-opt.jpg 1200w"
                        sizes="(max-width: 768px) 100vw, 1200px" alt="Floral canopy above an event table beneath draped fabric"
                        fetchpriority="high" width="1200" height="1200">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="assets/images/gallery/msr-roses-white-cloth.webp 810w"
                        sizes="(max-width: 768px) 100vw, 810px">
                    <img src="assets/images/gallery/msr-roses-white-cloth.jpeg"
                        srcset="assets/images/gallery/msr-roses-white-cloth.jpeg 810w"
                        sizes="(max-width: 768px) 100vw, 810px"
                        alt="Red rose and white carnation bouquet on white silk, MSR Tent Mart Trichy" loading="lazy"
                        decoding="async" width="810" height="1080">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="assets/images/products/sofa/sofa-01-480w.webp 480w, assets/images/products/sofa/sofa-01-768w.webp 768w, assets/images/products/sofa/sofa-01.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="assets/images/products/sofa/sofa-01.jpeg"
                        alt="White sofas arranged in rows inside an event hall" loading="lazy" decoding="async" width="1080" height="598">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="assets/images/products/flower/mf-pr-001-480w.webp 480w, assets/images/products/flower/mf-pr-001-768w.webp 768w, assets/images/products/flower/mf-pr-001.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="assets/images/products/flower/mf-pr-001.jpg"
                        alt="Flower Pink Rose, wedding flower" loading="lazy" decoding="async" width="1000" height="449">
                </picture>
                <picture class="carousel-slide">
                    <source type="image/webp"
                        srcset="assets/images/products/bouquet/mf-bw-017-480w.webp 480w, assets/images/products/bouquet/mf-bw-017-768w.webp 768w, assets/images/products/bouquet/mf-bw-017.webp 800w"
                        sizes="(max-width: 768px) 100vw, 800px">
                    <img src="assets/images/products/bouquet/mf-bw-017.jpg"
                        alt="Bouquet White, wedding bouquet" loading="lazy" decoding="async" width="1000" height="667">
                </picture>
            </div>
            <div class="carousel-controls-bar">
                <button type="button" class="carousel-control-btn carousel-prev" aria-label="Previous slide">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="carousel-indicators" role="tablist" aria-label="Carousel slide controls">
                    <button type="button" class="carousel-dot active" aria-label="Slide 1" role="tab"
                        aria-selected="true"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 2" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 3" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 4" role="tab"
                        aria-selected="false"></button>
                    <button type="button" class="carousel-dot" aria-label="Slide 5" role="tab"
                        aria-selected="false"></button>
                </div>
                <button type="button" class="carousel-control-btn carousel-next" aria-label="Next slide">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
                <button type="button" class="carousel-control-btn carousel-pause" aria-label="Pause carousel autoplay"
                    aria-pressed="false">
                    <i class="fas fa-pause" aria-hidden="true"></i>
                </button>
            </div>
        </section>

        <!-- Hero Intro Section (Below Carousel) -->
        <section class="hero-intro-section">
            <div class="container-max mx-auto px-responsive hero-intro-content">
                <span class="hero-badge">Premium Event Solutions</span>
                <h1 class="hero-title">
                    Wedding &amp; Event <span class="accent">Decoration Materials</span>
                </h1>
                <p class="hero-description" data-site-text="INTRO">We supply premium wedding and event decoration materials, including sofa sets, traditional seating, decorative screens, artificial flowers, bouquets and other event essentials. We help customers create elegant and memorable event spaces.</p>
                <div class="hero-buttons">
                    <a href="#services" class="btn btn-hero btn-hero-primary">View Collections</a>
                    <a href="#gallery" class="btn btn-hero btn-hero-secondary">Our Gallery</a>
                </div>
            </div>
        </section>



        <!-- BUSINESS:START -->
<section class="services-section py-4" aria-labelledby="business-heading"><div class="container-max mx-auto px-responsive">
            <h2 class="section-title" id="business-heading">About MSR Tent Mart &amp; Decorations</h2>
            <p class="mb-2"><strong style="color: var(--color-primary);">Serving Trichy and Tamil Nadu since 2017.</strong></p>
            <p class="mb-3">MSR Tent Mart &amp; Decorations is an exclusive shop for event decorative items — sofas, mats, stall screens, bouquets, flower runners and hanging sets — for rent, for sale, and fully decorated for your function. The shop is owned by <a class="high-arc-instagram-link" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">High Arc Events</a>.</p>
            <p class="mb-3">Message us on WhatsApp for prices and availability. We reply within 1 day.</p>
            <p class="mb-3">We handle events such as birthday, naming ceremony, marriage, reception, retirement, puberty function, baby shower, get-together and reunions.</p>
            <ul><li>Customized Event Decoration</li><li>Customized Design Approach</li><li>Reliable Setup &amp; Execution</li></ul>
        </div></section>
<!-- BUSINESS:END -->

        <section id="events" class="events-section" aria-labelledby="events-heading">
            <div class="events-inner">
                <div class="events-intro">
                    <div class="section-label">Our Events</div>
                    <h2 id="events-heading" class="section-title">Real events we decorated in Trichy</h2>
                    <p>Wedding and reception stages, flower work and seating, set up by our own team. Tap any photo to see more on Instagram.</p>
                </div>
                <div class="events-cards">
                    <a class="event-card" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">
                        <img src="/assets/images/events/wedding-stage.jpg" alt="Wedding stage decoration with floral arch, hanging flower work and drape backdrop" width="738" height="545" loading="lazy" decoding="async">
                    </a>
                    <a class="event-card" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">
                        <img src="/assets/images/events/reception-stage.jpg" alt="Reception stage with red and gold backdrop, white sofa and flower pedestals" width="738" height="545" loading="lazy" decoding="async">
                    </a>
                    <a class="event-card" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">
                        <img src="/assets/images/events/name-board-decor.jpg" alt="Decorated name board with floral ring frames and gold grid backdrop" width="738" height="408" loading="lazy" decoding="async">
                    </a>
                </div>
                <div class="events-action"><a class="events-button" href="https://www.instagram.com/high_arc_group/" target="_blank" rel="noopener noreferrer">View more on Instagram</a></div>
            </div>
        </section>

        <!-- Featured Services -->

        <section class="services-section" id="services">

            <div class="container-max mx-auto px-responsive">

                <div class="text-center mb-5">

                    <div class="section-label">What We Offer</div>

                    <h2 class="section-title">Our Featured Services</h2>

                    <div class="section-divider"></div>

                </div>



                <div class="row gap-responsive mt-5" data-prerendered="true">
<!-- CATEGORIES:START -->
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="assets/images/products/sofa/ms-w1-001.jpg"><i class="fas fa-couch position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">Sofa Collection</h3><p>Sofa sets for weddings and events. Ask on WhatsApp for prices and availability.</p>
            <span class="badge mb-3">23 items</span>
            <a href="categories/sofa/" class="btn btn-sm btn-outline-primary mt-auto">View Sofa Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="assets/images/products/mate/mm-gy-001.jpg"><i class="fas fa-chair position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">Mate Collection</h3><p>Traditional seating for weddings and events. Ask on WhatsApp for prices and availability.</p>
            <span class="badge mb-3">16 items</span>
            <a href="categories/mate/" class="btn btn-sm btn-outline-primary mt-auto">View Mate Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="assets/images/products/screen/ms-w-001.jpg"><i class="fas fa-columns position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">Screen Collection</h3><p>Decorative screens and backdrops for weddings and events.</p>
            <span class="badge mb-3">6 items</span>
            <a href="categories/screen/" class="btn btn-sm btn-outline-primary mt-auto">View Screen Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="assets/images/products/flower/mf-pr-001.jpg"><i class="fas fa-flower position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">Flower Collection</h3><p>Artificial flowers, floral runners and hanging flower sets for weddings and events.</p>
            <span class="badge mb-3">16 items</span>
            <a href="categories/flower/" class="btn btn-sm btn-outline-primary mt-auto">View Flower Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card">
            <div class="service-image" data-bg="assets/images/products/bouquet/mf-bw-017.jpg"><i class="fas fa-seedling position-absolute top-50 start-50 translate-middle"></i></div>
            <h3 class="h4">Bouquet Collection</h3><p>Bouquets for weddings and events. Ask on WhatsApp for prices and availability.</p>
            <span class="badge mb-3">4 items</span>
            <a href="categories/bouquet/" class="btn btn-sm btn-outline-primary mt-auto">View Bouquet Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card group-photo-card">
            <div class="service-image poster-service-image"><picture class="category-poster"><source type="image/webp" srcset="assets/images/gallery/msr-big-mums-web.webp"><img src="assets/images/gallery/msr-big-mums-web.jpg" alt="MSR Big Mums flower decoration, Trichy (பிக் மம்ஸ்)" loading="lazy" decoding="async" width="1024" height="1168"></picture></div>
            <h3 class="h4">Mums Collection</h3><p>Mums collection for wedding and event decoration. Ask on WhatsApp for prices and availability.</p>
            <span class="badge mb-3">6 items</span>
            <a href="categories/mums/" class="btn btn-sm btn-outline-primary mt-auto">View Mums Collection</a>
        </div></div>
<div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="service-card group-photo-card">
            <div class="service-image poster-service-image"><picture class="category-poster"><source type="image/webp" srcset="assets/images/gallery/msr-carnation-web.webp"><img src="assets/images/gallery/msr-carnation-web.jpg" alt="MSR Carnation flower decoration, Trichy (கார்னேஷன்)" loading="lazy" decoding="async" width="1024" height="1168"></picture></div>
            <h3 class="h4">Carnation Collection</h3><p>Carnation collection for wedding and event decoration. Ask on WhatsApp for prices and availability.</p>
            <span class="badge mb-3">5 items</span>
            <a href="categories/carnation/" class="btn btn-sm btn-outline-primary mt-auto">View Carnation Collection</a>
        </div></div>
<!-- CATEGORIES:END -->
</div>

            </div>

        </section>



        <!-- Why Choose Us -->

        <section class="why-choose-section">

            <div class="container-max mx-auto px-responsive">

                <div class="row gap-responsive align-items-center">

                    <div class="col-12 col-lg-6">

                        <div class="experience-image">
                            <picture>
                                <source type="image/webp"
                                    srcset="assets/images/products/sofa/ms-w1-001-480w.webp 480w, assets/images/products/sofa/ms-w1-001-768w.webp 768w, assets/images/products/sofa/ms-w1-001.webp 1000w"
                                    sizes="(max-width: 991px) 100vw, 50vw">
                                <img src="assets/images/products/sofa/ms-w1-001.jpg"
                                    srcset="assets/images/products/sofa/ms-w1-001-480w.jpg 480w, assets/images/products/sofa/ms-w1-001-768w.jpg 768w, assets/images/products/sofa/ms-w1-001.jpg 1000w"
                                    sizes="(max-width: 991px) 100vw, 50vw"
                                    alt="Sofa White - W1_001, wedding sofa"
                                    class="experience-img" loading="lazy" decoding="async" width="1000" height="554">
                            </picture>
                            <div class="experience-badge">

                                <div class="experience-badge-content">

                                    <div class="experience-badge-icon">

                                        <i class="fas fa-circle-check"></i>

                                    </div>

                                    <div class="experience-badge-text">

                                        <h3 class="h5">Premium Event Decor</h3>

                                        <p>Wedding and event decoration materials</p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <div class="col-12 col-lg-6">

                        <div class="section-label">Our Services</div>

                        <h2 class="section-title why-choose-title">Wedding &amp; Event Decoration</h2>

                        <p class="why-choose-description" data-site-text="SUMMARY">Wedding and event decoration materials for rent, for sale and decoration.</p>



                        <div class="why-choose-list">

                            <div class="why-choose-item">

                                <i class="fas fa-circle-check"></i>

                                <div>

                                    <h3 class="h5">Customized Event Decoration</h3>

                                    <p>Sofa sets, traditional seating, decorative screens, artificial flowers and bouquets.</p>

                                </div>

                            </div>



                            <div class="why-choose-item">

                                <i class="fas fa-circle-check"></i>

                                <div>

                                    <h3 class="h5">Customized Design Approach</h3>

                                    <p>Decoration materials for weddings and events.</p>

                                </div>

                            </div>



                            <div class="why-choose-item">

                                <i class="fas fa-circle-check"></i>

                                <div>

                                    <h3 class="h5">Reliable Setup & Execution</h3>

                                    <p>All-in-One Event Setup: sofas, backdrops, flowers, carpets and more.</p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- Work Gallery -->

        <section class="gallery-section" id="gallery">

            <div class="container-max mx-auto px-responsive">

                <div class="gallery-header">

                    <div>

                        <div class="section-label">Our Gallery</div>

                        <h2 class="section-title">Popular Products</h2>

                    </div>

                    <a data-instagram-photos href="https://www.instagram.com/msr.tentmart.decorations" target="_blank" rel="noopener noreferrer" class="gallery-view-all">See more event photos on Instagram <i class="fas fa-arrow-right"></i></a>

                </div>



                <div class="gallery-grid">

                    <!-- Lazy background loading with noscript fallback for no-JS environments -->
                    <noscript>
                        <style>
                            .gallery-item-1 {
                                background-image: url('assets/images/products/sofa-white-ms-w1-001.jpg') !important;
                            }

                            .gallery-item-2 {
                                background-image: url('assets/images/products/mate-5223-grey-mm-gy-001.jpg') !important;
                            }

                            .gallery-item-3 {
                                background-image: url('assets/images/products/flower-pink-rose-mf-pr-001.jpg') !important;
                            }
                        </style>
                    </noscript>

                    <a href="/categories/sofa/" class="gallery-item gallery-item-1"
                        data-bg="assets/images/products/sofa-white-ms-w1-001.jpg"
                        aria-label="Sofa White - W1_001 - View Sofa Collection">

                        <div class="gallery-item-content">

                            <h3 class="h5 fs-4">Sofa White - W1_001</h3>

                            <p>Premium Sofa Collection</p>

                        </div>

                    </a>



                    <a href="/categories/mate/" class="gallery-item gallery-item-2"
                        data-bg="assets/images/products/mate-5223-grey-mm-gy-001.jpg"
                        aria-label="Mate 5223 Grey - View Mate Collection">

                        <div class="gallery-item-content">

                            <h3 class="h5">Mate 5223 Grey</h3>

                            <p>Traditional Mate Collection</p>

                        </div>

                    </a>



                    <a href="/categories/flower/" class="gallery-item gallery-item-3"
                        data-bg="assets/images/products/flower-pink-rose-mf-pr-001.jpg"
                        aria-label="Flower Pink Rose - View Flower Collection">

                        <div class="gallery-item-content">

                            <h3 class="h5">Flower Pink Rose</h3>

                            <p>Elegant Flower Collection</p>

                        </div>

                    </a>

                </div>

            </div>

        </section>







        <!-- Contact Section -->

        <section class="contact-section" id="contact">
            <div class="container-max mx-auto px-responsive">
                <div class="row align-items-center justify-content-between gap-responsive">
                    <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                        <div class="section-label">Direct Contact</div>
                        <h2 class="section-title">Get in Touch With Us</h2>
                        <div class="section-divider ms-0"></div>
                        <p class="why-choose-description mb-4" data-site-text="ENQUIRY_TEXT">Message us on WhatsApp for prices and availability. We reply within 1 day.</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="contact-info-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h3 class="h5 mb-0 fw-bold">WhatsApp Enquiries</h3>
                                <p class="small mb-0 legal-body-text">Prefilled product inquiries or general questions
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div data-shared-contact="main">
<!-- MAIN-CONTACT:START -->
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
                <span class="d-inline-flex align-items-center gap-2">
                    <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials." target="_blank" rel="noopener noreferrer" class="contact-card-phone-link text-nowrap fw-bold">6384500051</a>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-copy-phone d-inline-flex align-items-center gap-1 py-0 px-2" aria-label="Copy phone number" data-phone="6384500051" onclick="copyContactPhone(this)">
                        <i class="far fa-copy" aria-hidden="true"></i>
                        <span class="copy-btn-text">Copy</span>
                    </button>
                </span>
            </div>
            <p class="small mt-2 mb-0" data-opening-hours>Open: 9 AM - 8 PM (All days)</p>
            <p class="mt-3 mb-0" data-shop-address>7/342 Ganesapuram, Trichy - 620014<br><a href="https://maps.app.goo.gl/oxyQLmwmkygmHtnC6?g_st=ac" target="_blank" rel="noopener noreferrer">Get directions</a></p>
            <div class="copy-status-sr visually-hidden" aria-live="polite"></div>

        </div>
<!-- MAIN-CONTACT:END -->
</div>
                    </div>
                </div>
            </div>
        </section>

    </main>



    <!-- Footer -->

    <?php include __DIR__ . '/includes/footer.php'; ?>




    <script>

        document.addEventListener('DOMContentLoaded', async function () {

            



            // Animate page sections

            const sections = document.querySelectorAll('section');

            const observerOptions = {

                threshold: 0.1

            };



            const observer = new IntersectionObserver(function (entries) {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('animate-fade-in');

                        observer.unobserve(entry.target);

                    }

                });

            }, observerOptions);



            sections.forEach(section => {

                observer.observe(section);

            });



        });

    </script>


</body>
</html>
