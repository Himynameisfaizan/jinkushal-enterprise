<?php
require_once __DIR__ . '/includes/init.php';

$pageSeo = getPageSeo($conn, 'contact.php', [
    'meta_title' => 'Contact Us | Shri Jinkushal Enterprises, Pali Marwar',
    'meta_desc'  => 'Contact Naveen Panwar at Shri Jinkushal Enterprises, Nehru Nagar, Pali Marwar, Rajasthan for Calamine Lotion bulk orders & export inquiries.'
]);

$csrfToken = getCsrfToken();
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i> <span>Contact Us</span>
        </div>
        <h1>Contact Shri Jinkushal Enterprises</h1>
        <p>Reach out to our Pali Marwar desk for wholesale pricing, third-party lab reports, multi-product export inquiries, or accounting consultancy.</p>
    </div>
</section>

<section class="section-pad bg-soft">
    <div class="container">
        <div class="inquiry-box">
            <div class="inquiry-info">
                <div>
                    <span class="eyebrow eyebrow--dark"><i class="ri-map-pin-line"></i> Head Office &amp; Unit</span>
                    <h3>Direct Business Desk</h3>
                    <p>Contact Person: <strong><?= e($siteContact['name'] ?: 'Naveen Panwar') ?></strong></p>

                    <div class="contact-list">
                        <div class="contact-row">
                            <span class="contact-row-icon"><i class="ri-phone-fill"></i></span>
                            <div>
                                <div class="contact-row-label">Mobile / WhatsApp</div>
                                <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>" class="contact-row-val"><?= e(formatDisplayPhone($siteContact['phone'])) ?></a>
                            </div>
                        </div>
                        <div class="contact-row">
                            <span class="contact-row-icon"><i class="ri-mail-send-line"></i></span>
                            <div>
                                <div class="contact-row-label">Email</div>
                                <a href="mailto:<?= e($siteContact['email']) ?>" class="contact-row-val"><?= e($siteContact['email']) ?></a>
                            </div>
                        </div>
                        <div class="contact-row">
                            <span class="contact-row-icon"><i class="ri-map-pin-2-fill"></i></span>
                            <div>
                                <div class="contact-row-label">Address</div>
                                <div class="contact-row-val"><?= e($siteContact['address']) ?></div>
                            </div>
                        </div>
                        <div class="contact-row">
                            <span class="contact-row-icon"><i class="ri-time-line"></i></span>
                            <div>
                                <div class="contact-row-label">Working Hours</div>
                                <div class="contact-row-val"><?= e($siteContact['working_hours']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="inquiry-form-wrap">
                <h2 class="section-title" style="font-size:1.75rem;margin-bottom:8px;">Send a Message</h2>
                <p style="margin:0 0 24px;color:var(--ink-500);">We respond promptly to all domestic and international inquiries.</p>

                <form action="<?= e($baseUrl) ?>submit-inquiry.php" method="POST" class="js-inquiry-form">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Company / Firm</label>
                            <input type="text" name="company" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Mobile Number *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group form-group--full">
                            <label>Subject *</label>
                            <input type="text" name="subject" class="form-control" value="Calamine Lotion / Business Inquiry" required>
                        </div>
                        <div class="form-group form-group--full">
                            <label>Message *</label>
                            <textarea name="message" rows="4" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div style="margin-top:20px;">
                        <button type="submit" class="btn btn-primary"><i class="ri-send-plane-fill"></i> Send Message</button>
                    </div>
                    <div class="form-feedback" aria-live="polite"></div>
                </form>
            </div>
        </div>

        <?php if (!empty($siteContact['map'])): ?>
            <div style="margin-top:40px;border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);box-shadow:var(--shadow-sm);">
                <iframe src="<?= e($siteContact['map']) ?>" width="100%" height="380" style="border:0;display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Shri Jinkushal Enterprises Location Map"></iframe>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
