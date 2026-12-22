<?php
$waFooterLink = buildWhatsappLink($siteContact['wp_number'] ?? $siteContact['phone'], 'Hello Shri Jinkushal Enterprises, I am interested in your Calamine Lotion & export products.');
$csrfToken = getCsrfToken();
?>

<!-- Site Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Col 1: Brand & Overview -->
            <div>
                <a href="<?= e($baseUrl) ?>" class="brand-link">
                    <?= renderBrandLogo($conn, 'footer', 'dark') ?>
                </a>
                <p class="footer-about-text">
                    Established in 2010 in Pali Marwar, Rajasthan, <strong>Shri Jinkushal Enterprises</strong> is a trusted manufacturer, exporter, and supplier of Central &amp; State authority approved, third-party lab tested Calamine Lotion, alongside accounting, bookkeeping consultancy, and multi-product exports.
                </p>
                <div class="topbar-socials">
                    <?php
                    $footerSocials = [
                        'facebook'  => 'ri-facebook-fill',
                        'instagram' => 'ri-instagram-line',
                        'twitter'   => 'ri-twitter-x-line',
                        'linkdin'   => 'ri-linkedin-fill',
                    ];
                    foreach ($footerSocials as $field => $icon):
                        $sUrl = normalizeSocialUrl($siteContact[$field] ?? '');
                        if ($sUrl):
                    ?>
                        <a class="topbar-social-link" href="<?= e($sUrl) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($field)) ?>">
                            <i class="<?= e($icon) ?>"></i>
                        </a>
                    <?php endif; endforeach; ?>
                    <a class="topbar-social-link" href="<?= e($waFooterLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <i class="ri-whatsapp-line"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div>
                <h4 class="footer-heading">Quick Links</h4>
                <div class="footer-links">
                    <a href="<?= e($baseUrl) ?>"><i class="ri-arrow-right-s-line"></i> Home</a>
                    <a href="<?= e($baseUrl) ?>about.php"><i class="ri-arrow-right-s-line"></i> About Company</a>
                    <a href="<?= e($baseUrl) ?>products.php"><i class="ri-arrow-right-s-line"></i> Product Catalogue</a>
                    <a href="<?= e($baseUrl) ?>gallery.php"><i class="ri-arrow-right-s-line"></i> Photo Gallery</a>
                    <a href="<?= e($baseUrl) ?>blog.php"><i class="ri-arrow-right-s-line"></i> Trade Insights</a>
                    <a href="<?= e($baseUrl) ?>contact.php"><i class="ri-arrow-right-s-line"></i> Contact Us</a>
                </div>
            </div>

            <!-- Col 3: Dynamic Categories -->
            <div>
                <h4 class="footer-heading">Our Categories</h4>
                <div class="footer-links">
                    <?php if (!empty($navCategories)): ?>
                        <?php foreach (array_slice($navCategories, 0, 6) as $fc): ?>
                            <a href="<?= e($baseUrl) ?>products.php?category=<?= urlencode($fc['slug_url'] ?: (string)$fc['cate_id']) ?>">
                                <i class="ri-arrow-right-s-line"></i> <?= e($fc['categories']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <a href="<?= e($baseUrl) ?>products.php"><i class="ri-arrow-right-s-line"></i> Calamine Lotion Range</a>
                        <a href="<?= e($baseUrl) ?>products.php"><i class="ri-arrow-right-s-line"></i> Dermatology Skincare</a>
                        <a href="<?= e($baseUrl) ?>products.php"><i class="ri-arrow-right-s-line"></i> Export Formulations</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Col 4: Dynamic Contact Info -->
            <div>
                <h4 class="footer-heading">Reach Our Desk</h4>
                <?php if (!empty($siteContact['address'])): ?>
                    <div class="footer-contact-item">
                        <i class="ri-map-pin-2-line"></i>
                        <span><?= e($siteContact['address']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($siteContact['phone'])): ?>
                    <div class="footer-contact-item">
                        <i class="ri-phone-line"></i>
                        <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>"><?= e(formatDisplayPhone($siteContact['phone'])) ?></a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($siteContact['email'])): ?>
                    <div class="footer-contact-item">
                        <i class="ri-mail-line"></i>
                        <a href="mailto:<?= e($siteContact['email']) ?>"><?= e($siteContact['email']) ?></a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($siteContact['working_hours'])): ?>
                    <div class="footer-contact-item">
                        <i class="ri-time-line"></i>
                        <span><?= e($siteContact['working_hours']) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <strong>Shri Jinkushal Enterprises</strong>. All Rights Reserved.</span>
            <span>Manufacturer &bull; Exporter &bull; Supplier &bull; Pali Marwar, Rajasthan</span>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp & Call Buttons -->
<div class="floating-actions">
    <?php if (!empty($siteContact['wp_number'])): ?>
        <a href="<?= e($waFooterLink) ?>" target="_blank" rel="noopener" class="float-btn float-btn--wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
            <i class="ri-whatsapp-line"></i>
        </a>
    <?php endif; ?>
    <?php if (!empty($siteContact['phone'])): ?>
        <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>" class="float-btn float-btn--call" aria-label="Call Us" title="Call Us">
            <i class="ri-phone-fill"></i>
        </a>
    <?php endif; ?>
</div>

<!-- Global Quick Quote Modal -->
<div class="modal-backdrop" id="quoteModal" role="dialog" aria-modal="true" aria-labelledby="quoteModalTitle">
    <div class="modal-dialog">
        <button type="button" class="modal-close" id="quoteModalClose" aria-label="Close Quote Dialog">
            <i class="ri-close-line"></i>
        </button>
        <span class="eyebrow"><i class="ri-sparkling-line"></i> Direct Factory Rate</span>
        <h3 id="quoteModalTitle" class="section-title" style="font-size:1.65rem;margin-bottom:6px;">Request Wholesale / Export Quote</h3>
        <p style="margin:0 0 22px;color:var(--ink-500);font-size:0.92rem;">Share your requirement and our manager will respond with pricing, COA / lab test report, and packing options.</p>

        <form action="<?= e($baseUrl) ?>submit-inquiry.php" method="POST" class="js-inquiry-form">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label>Your Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Rajesh Sharma" required>
                </div>
                <div class="form-group">
                    <label>Mobile / WhatsApp *</label>
                    <input type="tel" name="phone" class="form-control" placeholder="10-digit number" required>
                </div>
                <div class="form-group form-group--full">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="you@company.com" required>
                </div>
                <div class="form-group form-group--full">
                    <label>Product / Requirement *</label>
                    <input type="text" name="subject" id="modalProductSubject" class="form-control" value="Calamine Lotion Bulk Inquiry" required>
                </div>
                <div class="form-group form-group--full">
                    <label>Order Quantity &amp; Delivery Details</label>
                    <textarea name="message" rows="3" class="form-control" placeholder="Mention bottle size (100ml / 200ml / bulk), quantity, and city/country..."></textarea>
                </div>
            </div>
            <div style="margin-top:18px;">
                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="ri-send-plane-fill"></i> Send Inquiry Now
                </button>
            </div>
            <div class="form-feedback" aria-live="polite"></div>
        </form>
    </div>
</div>

<!-- Gallery Lightbox Modal -->
<div class="modal-backdrop" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Gallery Preview">
    <div class="modal-dialog lightbox-dialog">
        <button type="button" class="modal-close" id="lightboxClose" aria-label="Close Preview">
            <i class="ri-close-line"></i>
        </button>
        <img id="lightboxImg" src="" alt="Gallery Image">
        <div id="lightboxCaption" class="lightbox-caption"></div>
    </div>
</div>

<script src="<?= e($baseUrl) ?>assets/js/main.js"></script>
</body>
</html>
