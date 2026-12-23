<?php
require_once __DIR__ . '/includes/init.php';

$pageSeo = getPageSeo($conn, 'about.php', [
    'meta_title' => 'About Us | Shri Jinkushal Enterprises — Calamine Lotion Manufacturer & Exporter',
    'meta_desc'  => 'Learn about Shri Jinkushal Enterprises, established in 2010 in Pali Marwar, Rajasthan by Sarala Devi. Manufacturer, exporter & supplier of lab-tested Calamine Lotion.'
]);

$about = null;
$res = $conn->query("SELECT * FROM about_us ORDER BY id ASC LIMIT 1");
if ($res && $res->num_rows > 0) {
    $about = $res->fetch_assoc();
}
if (!$about) {
    $res2 = $conn->query("SELECT * FROM about_sections ORDER BY id ASC LIMIT 1");
    if ($res2 && $res2->num_rows > 0) $about = $res2->fetch_assoc();
}
$aboutImg = resolveImageUrl($about['image_url'] ?? '', 'about') ?: ($baseUrl . 'assets/images/placeholders/about-facility.svg');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i> <span>About Us</span>
        </div>
        <h1>About Shri Jinkushal Enterprises</h1>
        <p>Established in 2010 in Pali Marwar, Rajasthan — Manufacturing &amp; Exporting Central &amp; State Approved, Third-Party Lab Tested Calamine Lotion.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="about-grid">
            <div class="about-media">
                <div class="about-img-frame">
                    <img src="<?= e($aboutImg) ?>" alt="<?= e($about['title'] ?? 'Shri Jinkushal Enterprises') ?>">
                </div>
            </div>
            <div>
                <span class="eyebrow"><i class="ri-award-line"></i> 20+ Years Industry Experience</span>
                <h2 class="section-title"><?= e($about['title'] ?? 'Trusted Manufacturer & Exporter Since 2010') ?></h2>
                <div class="about-rich-content prose-content">
                    <?= cleanHtml($about['content'] ?? '<p>Shri Jinkushal Enterprises is dedicated to high-purity Calamine Lotion manufacturing, global exports, and professional accounting & bookkeeping consultancy.</p>') ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-soft">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow eyebrow--teal"><i class="ri-building-4-line"></i> Company Factsheet</span>
            <h2 class="section-title">Key Business <span>Credentials</span></h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <span class="service-icon"><i class="ri-calendar-check-line"></i></span>
                <h3>Established 2010</h3>
                <p>Backed by 20 years of hands-on domain experience led by Owner/Partner Sarala Devi &amp; Manager Naveen Panwar.</p>
            </div>
            <div class="service-card">
                <span class="service-icon"><i class="ri-shield-check-line"></i></span>
                <h3>Regulatory Approved</h3>
                <p>Approved from all Central and State authorities with independent third-party laboratory testing on Calamine Lotion.</p>
            </div>
            <div class="service-card">
                <span class="service-icon"><i class="ri-community-line"></i></span>
                <h3>Manufacturing Facility</h3>
                <p>Dedicated manufacturing unit in Pali Marwar, Rajasthan with skilled 8–10 member production &amp; trade team.</p>
            </div>
            <div class="service-card">
                <span class="service-icon"><i class="ri-scales-3-line"></i></span>
                <h3>Exports &amp; Consultancy</h3>
                <p>Active Manufacturer, Exporter &amp; Supplier alongside legal consultancy for accounting and bookkeeping.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
