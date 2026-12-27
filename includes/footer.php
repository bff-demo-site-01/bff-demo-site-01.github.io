<div id="footer-placeholder" data-prerendered="true">
<!-- Footer -->
    <footer>
        <style data-footer-layout>
            footer .footer-top-row {
                grid-template-columns: minmax(0, 1fr);
            }

            @media (min-width: 992px) {
                footer .footer-top-row {
                    grid-template-columns: minmax(0, 1.65fr) repeat(2, minmax(0, 1fr));
                }
            }

            footer .footer-brand-column {
                container-type: inline-size;
                min-width: 0;
            }

            footer .footer-brand-column .footer-brand {
                margin-bottom: 0.875rem;
            }

            footer .footer-brand-column .footer-description {
                margin: 0 0 1rem;
                font-size: clamp(0.8125rem, 2.9cqi, 0.875rem);
            }

            footer .footer-brand-contact {
                display: grid;
                gap: 0.35rem;
            }

            footer .footer-brand-contact p {
                display: flex;
                align-items: baseline;
                gap: 0.5rem;
                margin: 0;
            }

            footer .footer-brand-contact i {
                flex: 0 0 1rem;
                text-align: center;
            }

            footer .footer-brand-column .footer-text-muted {
                color: var(--color-footer-text);
                opacity: 0.85;
            }

            footer .footer-brand-column .footer-social {
                margin: 1rem 0 1.25rem;
            }

            footer .footer-brand-column .footer-enquiry {
                margin: 0 0 0.75rem;
            }
        </style>
        <style data-footer-brand-colors>
            footer .footer-top-row .footer-social a {
                color: #FFFFFF;
                transition: transform var(--transition-fast);
            }

            footer .footer-top-row .footer-social a[aria-label="Facebook"] {
                background: #1877F2;
            }

            footer .footer-top-row .footer-social a[aria-label="Instagram"] {
                background: radial-gradient(circle at 30% 107%, #FDF497 0%, #FDF497 5%, #FD5949 45%, #D6249F 60%, #285AEB 90%);
            }

            footer .footer-top-row .footer-social a[aria-label="YouTube" i] {
                background: #FF0000;
            }

            footer .footer-top-row .footer-social a:hover {
                transform: translateY(-2px);
            }

            footer .footer-whatsapp-btn,
            footer .footer-whatsapp-btn:hover {
                background-color: #25D366 !important;
                color: #102118 !important;
                opacity: 1;
                transition: transform var(--transition-fast);
            }

            footer .footer-top-row .footer-social a[aria-label="Instagram"] i,
            footer .footer-whatsapp-btn i {
                text-shadow: 0 1px 2px rgba(0, 0, 0, 0.65);
            }
        </style>
        <div class="container-max mx-auto px-responsive">
            <div class="footer-top-row">
                <div class="footer-brand-column">
                    <div class="footer-brand">
                        <div class="footer-brand-icon">
                            <picture><source type="image/webp" srcset="/assets/images/msr-tent-mart-logo-1.webp"><img src="/assets/images/msr-tent-mart-logo-1.png" alt="MSR Tent Mart &amp; Decorations logo" class="footer-brand-logo" width="1044" height="509" loading="lazy" decoding="async" /></picture>
                        </div>
                        <div class="footer-brand-title">MSR TENT MART</div>
                    </div>
                    <p class="footer-description">Wedding and event decoration materials for rent, for sale and decoration.</p>
                    <div class="footer-brand-contact" data-shared-contact="footer">
                        <p class="small footer-text-muted"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>7/342 Ganesapuram, Trichy - 620014</span></p>
                        <p class="small footer-text-muted"><i class="fas fa-phone-alt" aria-hidden="true"></i><a href="tel:+916384500051" class="footer-phone-link">6384500051</a></p>
                        <p class="small footer-text-muted"><i class="fas fa-clock" aria-hidden="true"></i><span>Open: 9 AM - 8 PM (All days)</span></p>
                        <?php if (!in_array($canonical_path, ['/privacy/','/terms/'], true)): ?><p class="small footer-text-muted"><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:msrtent2026@gmail.com" class="footer-text-muted">msrtent2026@gmail.com</a></p><?php endif; ?>
                    </div>
                    <div class="footer-social">
<!-- SOCIAL:START -->
<a href="https://www.instagram.com/msr.tentmart.decorations" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
<a href="https://www.facebook.com/profile.php?id=61552281945753" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
<a href="https://youtube.com/@msrtentmartdecorationmaterials" target="_blank" rel="noopener noreferrer" aria-label="Youtube"><i class="fab fa-youtube"></i></a>
<!-- SOCIAL:END -->
                    </div>
                    <p class="small footer-text-muted footer-enquiry">Enquire directly via WhatsApp for availability and bookings.</p>
                    <a href="https://wa.me/916384500051?text=Hello%20MSR%20Tent%20Mart%2C%20I%20would%20like%20to%20make%20an%20enquiry%20about%20your%20event%20decoration%20materials." target="_blank" rel="noopener noreferrer" class="btn btn-sm footer-whatsapp-btn mb-2 w-100 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
                    </a>
                </div>

                <div class="footer-column">
                    <h2 class="h5">Quick Links</h2>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/#services">Collections</a></li>
                        <li><a href="/products/">Our Products</a></li>
                        <li><a href="/products/">All Products</a></li>
                        <li><a href="/about/">About Us</a></li>
                        <li><a href="/#gallery">Gallery</a></li>
                        <li><a href="/contact/">Contact Us</a></li>
                        <li><a href="/faq/">Frequently Asked Questions</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h2 class="h5">Categories</h2>
                    <ul>
                        <li><a href="/categories/sofa/">Sofa Collection</a></li>
                        <li><a href="/categories/mate/">Mate Collection</a></li>
                        <li><a href="/categories/screen/">Screen Collection</a></li>
                        <li><a href="/categories/flower/">Flower Collection</a></li>
                        <li><a href="/categories/bouquet/">Bouquet Collection</a></li>
                        <li><a href="/categories/mums/">Mums Collection</a></li>
                        <li><a href="/categories/carnation/">Carnation Collection</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom-row">
                <p>&copy; 2026 MSR Tent Mart &amp; Decorations</p>
                <div class="footer-bottom-links">
                    <a href="/privacy/">Privacy Policy</a>
                    <a href="/terms/">Terms of Use</a>
                </div>
            </div>
        </div>
    </footer>

    <?php if (in_array($canonical_path, ['/','/about/','/contact/','/faq/','/privacy/','/terms/','/404/'], true)): ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <?php endif; ?>
    <script src="/assets/js/site-config.js"></script>
    <script src="/assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            await loadComponents();
            const pagePath = <?= json_encode($canonical_path, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            if (pagePath === '/') await initHomePage();
            else if (pagePath === '/products/') await initAllProductsPage();
            else if (/^\/categories\/(sofa|mate|screen|flower|bouquet|mums|carnation)\/$/.test(pagePath)) await initCategoryPage(pagePath.split('/')[2]);
        });
    </script>
</div>
