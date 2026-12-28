<div id="footer-placeholder">
<!-- Footer -->
    <footer>

<div class="container-max mx-auto px-responsive">
            <div class="footer-top-row">
                <div class="footer-brand-column">
                    <div class="footer-brand">
                        <div class="footer-brand-icon">
                            <picture><source type="image/webp" srcset="/assets/images/msr-tent-mart-logo-208.webp"><img src="/assets/images/msr-tent-mart-logo-208.png" alt="MSR Tent Mart &amp; Decorations logo" class="footer-brand-logo" width="208" height="101" loading="lazy" decoding="async" /></picture>
                        </div>
                        <div class="footer-brand-title">MSR TENT MART</div>
                    </div>
                    <p class="footer-description">Wedding and event decoration materials for rent, for sale and decoration.</p>
                    <div class="footer-brand-contact" data-shared-contact="footer">
                        <p class="small footer-text-muted"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span><?= e(ADDRESS) ?></span></p>
                        <p class="small footer-text-muted"><i class="fas fa-phone-alt" aria-hidden="true"></i><a href="tel:<?= e(PHONE_E164) ?>" class="footer-phone-link"><?= e(PHONE) ?></a></p>
                        <p class="small footer-text-muted"><i class="fas fa-clock" aria-hidden="true"></i><span>Open: <?= e(HOURS) ?> (All days)</span></p>
                        <?php if (!in_array($canonical_path, ['/privacy/','/terms/'], true)): ?><p class="small footer-text-muted"><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:<?= e(EMAIL) ?>" class="footer-text-muted"><?= e(EMAIL) ?></a></p><?php endif; ?>
                    </div>
                    <div class="footer-social">
<!-- SOCIAL:START -->
<a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
<a href="<?= e(FACEBOOK) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
<a href="<?= e(YOUTUBE) ?>" target="_blank" rel="noopener noreferrer" aria-label="Youtube"><i class="fab fa-youtube"></i></a>
<!-- SOCIAL:END -->
                    </div>
                    <p class="small footer-text-muted footer-enquiry">Enquire directly via WhatsApp for availability and bookings.</p>
                    <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm footer-whatsapp-btn mb-2 w-100 d-inline-flex align-items-center justify-content-center gap-2">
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
                <p>&copy; <?= e(COPYRIGHT_YEAR) ?> MSR Tent Mart &amp; Decorations</p>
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
    <script>
    window.MSR_SITE_CONFIG = <?= json_encode([
        'SITE_URL' => SITE_DOMAIN,
        'FOUNDING_YEAR' => FOUNDING_YEAR,
        'BUSINESS_NAME' => SITE_NAME,
        'SHORT_NAME' => SITE_SHORT_NAME,
        'WHATSAPP_NUMBER' => WHATSAPP,
        'WHATSAPP_DISPLAY' => substr(WHATSAPP, 2),
        'WHATSAPP_E164' => PHONE_E164,
        'ADDRESS_DISPLAY' => ADDRESS,
        'DIRECTIONS_URL' => MAPS_URL,
        'BUSINESS_EMAIL' => EMAIL,
        'SUPPORT_EMAIL' => SUPPORT_EMAIL,
        'OPENING_HOURS' => [
            'dayOfWeek' => OPENING_DAYS,
            'opens' => OPENING_OPENS,
            'closes' => OPENING_CLOSES,
        ],
        'SOCIAL' => [
            'instagram' => INSTAGRAM,
            'facebook' => FACEBOOK,
            'youtube' => YOUTUBE,
        ],
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>;
    </script>
    <script src="/assets/js/app.js"></script>
</div>
