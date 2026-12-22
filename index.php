<?php
require_once __DIR__ . '/includes/init.php';

$pageSeo = getPageSeo($conn, 'index.php', [
    'meta_title' => 'Shri Jinkushal Enterprises | Calamine Lotion Manufacturer, Exporter & Supplier in Pali Marwar',
    'meta_desc'  => 'Established in 2010 in Pali Marwar, Rajasthan, Shri Jinkushal Enterprises manufactures and exports Central & State approved, third-party lab tested Calamine Lotion for itching, rashes, sunburn, and sensitive skin.',
    'meta_key'   => 'Calamine Lotion for Itching, Calamine Lotion for Skin Irritation, Calamine Lotion for Rashes, Calamine Lotion for Sunburn Relief, Calamine Lotion for Heat Rash, Prickly Heat, Insect Bites, Oily Skin, Sensitive Skin, Shri Jinkushal Enterprises'
]);

/* =========================================================
   1. FETCH DYNAMIC BANNERS (`banners` table)
   ========================================================= */
$banners = [];
$bRes = $conn->query("SELECT * FROM banners WHERE status = 1 ORDER BY display_order ASC, id DESC LIMIT 5");
if ($bRes) {
    while ($row = $bRes->fetch_assoc()) {
        $banners[] = $row;
    }
}
if (empty($banners)) {
    $banners[] = [
        'banner_path' => '',
        'title'       => 'Third-Party Lab Tested Calamine Lotion for Soothing Skin Care',
        'description' => 'Approved by Central & State authorities. Manufactured and exported from Pali Marwar, Rajasthan by Shri Jinkushal Enterprises — trusted since 2010.',
        'link_url'    => $baseUrl . 'products.php',
    ];
}

/* =========================================================
   2. FETCH DYNAMIC ABOUT SECTION (`about_sections` / `about_us`)
   ========================================================= */
$aboutData = null;
$abRes = $conn->query("SELECT title, content, image_url FROM about_sections ORDER BY section_order ASC, id ASC LIMIT 1");
if ($abRes && $abRes->num_rows > 0) {
    $aboutData = $abRes->fetch_assoc();
}
if (!$aboutData || empty(trim((string)$aboutData['title']))) {
    $abRes2 = $conn->query("SELECT title, content, image_url FROM about_us ORDER BY id ASC LIMIT 1");
    if ($abRes2 && $abRes2->num_rows > 0) {
        $aboutData = $abRes2->fetch_assoc();
    }
}
if (!$aboutData) {
    $aboutData = [
        'title'     => 'Two Decades of Excellence in Dermatology Skincare & Global Exports',
        'content'   => '<p>Established in <strong>2010</strong> in <strong>Pali Marwar, Rajasthan</strong>, <strong>Shri Jinkushal Enterprises</strong> is a trusted manufacturer, exporter, and supplier of high-purity <strong>Calamine Lotion</strong>. Every batch is approved by Central and State authorities and verified through independent third-party laboratory testing for reliable relief against itching, rashes, sunburn, prickly heat, and sensitive skin irritation.</p>',
        'image_url' => '',
    ];
}
$aboutImgUrl = resolveImageUrl($aboutData['image_url'] ?? '', 'about')
    ?: ($baseUrl . 'assets/images/placeholders/about-facility.svg');

/* =========================================================
   3. FETCH DYNAMIC CATEGORIES WITH PRODUCT COUNTS
   ========================================================= */
$categories = [];
$cSql = "
    SELECT c.id, c.cate_id, c.categories, c.image, c.slug_url,
           COUNT(p.id) AS product_count
    FROM categories c
    LEFT JOIN products p
           ON (p.pro_cate = c.cate_id OR p.pro_cate = c.id)
          AND p.status = 1 AND (p.is_disabled = 0 OR p.is_disabled IS NULL)
    WHERE c.status = 1
    GROUP BY c.id
    ORDER BY c.id ASC
    LIMIT 8
";
$cRes = $conn->query($cSql);
if ($cRes) {
    while ($row = $cRes->fetch_assoc()) {
        $categories[] = $row;
    }
}

/* =========================================================
   4. FETCH DYNAMIC PRODUCTS (`products` table)
   ========================================================= */
$products = [];
$pSql = "
    SELECT p.*, c.categories AS category_name, c.slug_url AS category_slug
    FROM products p
    LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate)
    WHERE p.status = 1 AND (p.is_disabled = 0 OR p.is_disabled IS NULL)
    GROUP BY p.id
    ORDER BY p.trending DESC, p.new_arrival DESC, p.id ASC
    LIMIT 9
";
$pRes = $conn->query($pSql);
if ($pRes) {
    while ($row = $pRes->fetch_assoc()) {
        $products[] = $row;
    }
}

/* =========================================================
   5. FETCH DYNAMIC SERVICES (`services` table)
   ========================================================= */
$services = [];
$sRes = $conn->query("SELECT * FROM services ORDER BY id ASC LIMIT 4");
if ($sRes) {
    while ($row = $sRes->fetch_assoc()) {
        $services[] = $row;
    }
}

/* =========================================================
   6. FETCH DYNAMIC GALLERY (`gallery` table)
   ========================================================= */
$galleryItems = [];
$gRes = $conn->query("SELECT ID, image_name, image_path FROM gallery ORDER BY ID DESC LIMIT 8");
if ($gRes) {
    while ($row = $gRes->fetch_assoc()) {
        $resolved = resolveImageUrl($row['image_path'] ?? '', 'gallery');
        if ($resolved) {
            $galleryItems[] = [
                'title' => $row['image_name'] ?: 'Quality Showcase',
                'url'   => $resolved,
            ];
        }
    }
}

/* =========================================================
   7. FETCH DYNAMIC TESTIMONIALS (`testimonials` table)
   ========================================================= */
$testimonials = [];
$tRes = $conn->query("SELECT * FROM testimonials WHERE status = 1 ORDER BY featured DESC, display_order ASC, test_id DESC LIMIT 4");
if ($tRes) {
    while ($row = $tRes->fetch_assoc()) {
        $testimonials[] = $row;
    }
}

/* =========================================================
   8. FETCH DYNAMIC BLOGS (`blogs` table)
   ========================================================= */
$blogs = [];
$blRes = $conn->query("SELECT blog_id, title, slug, author, image, description, created_at FROM blogs WHERE status = 1 ORDER BY blog_id DESC LIMIT 3");
if ($blRes) {
    while ($row = $blRes->fetch_assoc()) {
        $blogs[] = $row;
    }
}

$heroWaLink = buildWhatsappLink($siteContact['wp_number'] ?? $siteContact['phone'], 'Hello Shri Jinkushal Enterprises, please share today\'s bulk/export quote for Calamine Lotion.');
$csrfToken = getCsrfToken();

require_once __DIR__ . '/includes/header.php';
?>

<!-- =========================================================
     1. DYNAMIC HERO BANNER SLIDER
     ========================================================= -->
<section class="hero-section" aria-label="Featured Banners">
    <div class="hero-slider">
        <?php foreach ($banners as $idx => $banner):
            $bannerImg = resolveImageUrl($banner['banner_path'] ?? '', 'banners');
            $btnUrl = !empty($banner['link_url']) ? $banner['link_url'] : ($baseUrl . 'products.php');
        ?>
            <div class="hero-slide <?= $idx === 0 ? 'is-active' : '' ?>">
                <?php if ($bannerImg): ?>
                    <div class="hero-bg-media">
                        <img src="<?= e($bannerImg) ?>" alt="<?= e($banner['title'] ?: 'Shri Jinkushal Enterprises Banner') ?>">
                        <div class="hero-bg-overlay"></div>
                    </div>
                <?php else: ?>
                    <div class="hero-ambient"></div>
                <?php endif; ?>

                <div class="container">
                    <div class="hero-grid">
                        <div class="hero-content">
                            <span class="hero-badge">
                                <i class="ri-verified-badge-fill"></i>
                                Central &amp; State Approved &bull; Est. 2010
                            </span>
                            <h1 class="hero-title"><?= e($banner['title'] ?: 'Pure Calamine Lotion Manufacturer & Exporter') ?></h1>
                            <p class="hero-desc"><?= e($banner['description'] ?: 'Third-party lab tested soothing skincare formulations manufactured in Pali Marwar, Rajasthan for Pan-India and global buyers.') ?></p>

                            <div class="hero-cta-group">
                                <button type="button" class="btn btn-rose" data-open-quote data-product="<?= e($banner['title'] ?: 'Calamine Lotion Bulk Inquiry') ?>">
                                    <i class="ri-file-list-3-line"></i> Request Best Quote
                                </button>
                                <a href="<?= e($btnUrl) ?>" class="btn btn-outline-light">
                                    Explore Products <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>

                            <div class="hero-trust-pills">
                                <span class="hero-pill"><i class="ri-flask-line"></i> 3rd-Party Lab Tested</span>
                                <span class="hero-pill"><i class="ri-shield-star-line"></i> 20+ Years Experience</span>
                                <span class="hero-pill"><i class="ri-global-line"></i> Manufacturer &amp; Exporter</span>
                            </div>
                        </div>

                        <div class="hero-visual-card">
                            <img src="<?= e($bannerImg ?: ($baseUrl . 'assets/images/placeholders/hero-calamine.svg')) ?>"
                                 alt="<?= e($banner['title'] ?: 'Calamine Lotion Formulation') ?>">
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (count($banners) > 1): ?>
        <div class="hero-controls">
            <div class="container hero-controls-inner">
                <div class="hero-dots" aria-label="Slide Pagination">
                    <?php foreach ($banners as $i => $b): ?>
                        <button type="button" class="hero-dot <?= $i === 0 ? 'is-active' : '' ?>" aria-label="Go to slide <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <div class="hero-arrows">
                    <button type="button" class="hero-arrow" id="heroPrev" aria-label="Previous Banner"><i class="ri-arrow-left-s-line"></i></button>
                    <button type="button" class="hero-arrow" id="heroNext" aria-label="Next Banner"><i class="ri-arrow-right-s-line"></i></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- =========================================================
     2. CUSTOMER TRUST METRICS STRIP
     ========================================================= -->
<div class="trust-strip-wrap">
    <div class="container">
        <div class="trust-strip reveal">
            <div class="trust-metric">
                <span class="trust-icon"><i class="ri-award-line"></i></span>
                <div>
                    <div class="trust-value">Est. 2010</div>
                    <div class="trust-label">20+ Years Industry Experience</div>
                </div>
            </div>
            <div class="trust-metric">
                <span class="trust-icon"><i class="ri-government-line"></i></span>
                <div>
                    <div class="trust-value">100% Approved</div>
                    <div class="trust-label">Central &amp; State Authorities</div>
                </div>
            </div>
            <div class="trust-metric">
                <span class="trust-icon"><i class="ri-microscope-line"></i></span>
                <div>
                    <div class="trust-value">Lab Verified</div>
                    <div class="trust-label">Third-Party Lab Tested Batches</div>
                </div>
            </div>
            <div class="trust-metric">
                <span class="trust-icon"><i class="ri-ship-2-line"></i></span>
                <div>
                    <div class="trust-value">Export Ready</div>
                    <div class="trust-label">Manufacturer, Exporter &amp; Supplier</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     3. DYNAMIC ABOUT US SECTION
     ========================================================= -->
<section class="section-pad" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-media reveal">
                <div class="about-img-frame">
                    <img src="<?= e($aboutImgUrl) ?>" alt="<?= e($aboutData['title']) ?>">
                </div>
                <div class="about-floating-badge">
                    <div class="about-floating-num">20+</div>
                    <div class="about-floating-text">Years of Trusted<br>Quality &amp; Export</div>
                </div>
            </div>

            <div class="about-content reveal">
                <span class="eyebrow"><i class="ri-building-2-line"></i> About Shri Jinkushal Enterprises</span>
                <h2 class="section-title"><?= e($aboutData['title']) ?></h2>

                <div class="about-rich-content">
                    <?= cleanHtml($aboutData['content']) ?>
                </div>

                <div class="about-highlights">
                    <div class="about-point">
                        <i class="ri-checkbox-circle-fill"></i>
                        <span>Central &amp; State Authority Approved</span>
                    </div>
                    <div class="about-point">
                        <i class="ri-checkbox-circle-fill"></i>
                        <span>Third-Party Lab Tested Purity</span>
                    </div>
                    <div class="about-point">
                        <i class="ri-checkbox-circle-fill"></i>
                        <span>Dedicated Factory Unit in Pali Marwar</span>
                    </div>
                    <div class="about-point">
                        <i class="ri-checkbox-circle-fill"></i>
                        <span>Multi-Product Export &amp; Accounting Consultancy</span>
                    </div>
                </div>

                <div style="display:flex;gap:14px;flex-wrap:wrap;">
                    <a href="<?= e($baseUrl) ?>about.php" class="btn btn-primary">
                        Read Company Profile <i class="ri-arrow-right-line"></i>
                    </a>
                    <a href="<?= e($heroWaLink) ?>" target="_blank" rel="noopener" class="btn btn-outline">
                        <i class="ri-whatsapp-line"></i> Connect on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     4. DYNAMIC PRODUCT CATEGORIES SECTION
     ========================================================= -->
<?php if (!empty($categories)): ?>
<section class="section-pad bg-soft" id="categories">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <div>
                <span class="eyebrow eyebrow--teal"><i class="ri-layout-grid-line"></i> Browse By Category</span>
                <h2 class="section-title">Explore Our <span>Product Categories</span></h2>
                <p class="section-subtitle">Carefully structured formulations and export lines backed by consistent batch testing.</p>
            </div>
            <a href="<?= e($baseUrl) ?>products.php" class="btn btn-outline btn-sm">
                View Full Catalogue <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat):
                $catImg = resolveImageUrl($cat['image'] ?? '', 'categories')
                    ?: ($baseUrl . 'assets/images/placeholders/product-default.svg');
                $catLink = $baseUrl . 'products.php?category=' . urlencode($cat['slug_url'] ?: (string)$cat['cate_id']);
            ?>
                <a href="<?= e($catLink) ?>" class="category-card reveal">
                    <div class="category-thumb">
                        <img src="<?= e($catImg) ?>" alt="<?= e($cat['categories']) ?>" loading="lazy">
                        <span class="category-count"><?= (int)$cat['product_count'] ?> Items</span>
                    </div>
                    <div class="category-body">
                        <h3 class="category-name"><?= e($cat['categories']) ?></h3>
                        <span class="category-arrow"><i class="ri-arrow-right-up-line"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =========================================================
     5. DYNAMIC FEATURED PRODUCTS WITH CATEGORY FILTER TABS
     ========================================================= -->
<?php if (!empty($products)): ?>
<section class="section-pad" id="products">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <div>
                <span class="eyebrow"><i class="ri-flask-fill"></i> Certified Product Range</span>
                <h2 class="section-title">Featured <span>Products &amp; Formulations</span></h2>
                <p class="section-subtitle">Direct factory pricing for distributors, pharma traders, private-label brands, and global importers.</p>
            </div>
            <a href="<?= e($baseUrl) ?>products.php" class="btn btn-primary btn-sm">
                All Products <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <!-- Dynamic Filter Pills -->
        <div class="filter-tabs reveal" role="tablist" aria-label="Filter Products by Category">
            <button type="button" class="filter-tab is-active" data-filter="all">All Products</button>
            <?php
            $seenCats = [];
            foreach ($products as $p):
                $cKey = (string)($p['pro_cate'] ?? '');
                $cName = trim((string)($p['category_name'] ?? ''));
                if ($cKey !== '' && $cName !== '' && !isset($seenCats[$cKey])):
                    $seenCats[$cKey] = true;
            ?>
                <button type="button" class="filter-tab" data-filter="<?= e($cKey) ?>"><?= e($cName) ?></button>
            <?php endif; endforeach; ?>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $prod):
                $prodImg = resolveImageUrl($prod['pro_img'] ?? '', 'products')
                    ?: ($baseUrl . 'assets/images/placeholders/product-default.svg');
                $prodUrl = $baseUrl . 'product-details.php?slug=' . urlencode($prod['slug_url'] ?: (string)$prod['id']);
                $excerpt = textExcerpt($prod['short_desc'] ?: $prod['description'], 115);
            ?>
                <article class="product-card reveal" data-cat="<?= e((string)($prod['pro_cate'] ?? '')) ?>">
                    <a href="<?= e($prodUrl) ?>" class="product-thumb">
                        <img src="<?= e($prodImg) ?>" alt="<?= e($prod['pro_name']) ?>" loading="lazy">
                        <?php if (!empty($prod['category_name'])): ?>
                            <span class="product-cat-badge"><?= e($prod['category_name']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($prod['qty']) && $prod['qty'] !== '0'): ?>
                            <span class="product-pack-badge"><i class="ri-box-3-line"></i> <?= e($prod['qty']) ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="product-body">
                        <h3 class="product-title">
                            <a href="<?= e($prodUrl) ?>"><?= e($prod['pro_name']) ?></a>
                        </h3>
                        <p class="product-excerpt"><?= e($excerpt) ?></p>
                        <div class="product-actions">
                            <button type="button" class="btn btn-rose btn-sm" data-open-quote data-product="<?= e($prod['pro_name']) ?>">
                                Get Quote
                            </button>
                            <a href="<?= e($prodUrl) ?>" class="btn btn-outline btn-sm">
                                Details <i class="ri-arrow-right-line"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =========================================================
     6. CALAMINE LOTION SKIN-RELIEF APPLICATIONS (TRUST & USP)
     ========================================================= -->
<section class="section-pad calamine-showcase" id="calamine-benefits">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <span class="eyebrow eyebrow--dark"><i class="ri-heart-pulse-line"></i> Signature Dermatology Formulation</span>
            <h2 class="section-title">Trusted Relief Across <span>Every Skin Sensitivity</span></h2>
            <p class="section-subtitle">Our signature Calamine Lotion is formulated under strict regulatory supervision and verified by third-party laboratories for gentle, fast-acting cooling comfort.</p>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-temp-cold-line"></i></span>
                <h3>Itching &amp; Prickly Heat Relief</h3>
                <p>Instantly cools irritated skin surfaces and calms persistent itching caused by summer humidity and prickly heat.</p>
            </div>
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-sun-line"></i></span>
                <h3>Sunburn &amp; Heat Rash Care</h3>
                <p>Creates a breathable mineral soothing barrier that relieves sunburn redness, warmth, and seasonal heat rashes.</p>
            </div>
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-shield-cross-line"></i></span>
                <h3>Rashes &amp; Skin Irritation</h3>
                <p>Gentle zinc-calamine balance helps dry oozing skin discomfort and supports calm recovery from mild rashes.</p>
            </div>
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-bug-line"></i></span>
                <h3>Insect Bites Soothing</h3>
                <p>Quickly eases stinging, swelling, and scratching urges following mosquito or minor insect bites for all age groups.</p>
            </div>
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-drop-line"></i></span>
                <h3>Oily Skin Balance</h3>
                <p>Absorbs excess sebum gently without clogging pores, leaving a matte, refreshed, non-greasy finish.</p>
            </div>
            <div class="benefit-card reveal">
                <span class="benefit-icon"><i class="ri-sparkling-2-line"></i></span>
                <h3>Sensitive Skin Safe</h3>
                <p>Third-party lab tested for skin compatibility, purity, and uniform dispersion — trusted by pharmacies and families.</p>
            </div>
        </div>

        <div class="lab-assurance-bar reveal">
            <div class="lab-assurance-text">
                <h4><i class="ri-verified-badge-fill" style="color:var(--rose-400);"></i> Central &amp; State Authority Approved + Third-Party Lab Tested</h4>
                <p>Every bulk lot and export consignment from Shri Jinkushal Enterprises carries full regulatory compliance and batch lab verification.</p>
            </div>
            <button type="button" class="btn btn-rose" data-open-quote data-product="Calamine Lotion Sample & Lab Report Request">
                Request Sample &amp; COA <i class="ri-arrow-right-line"></i>
            </button>
        </div>
    </div>
</section>

<!-- =========================================================
     7. DYNAMIC SERVICES & COMPANY CAPABILITIES
     ========================================================= -->
<section class="section-pad bg-soft" id="services">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <span class="eyebrow eyebrow--teal"><i class="ri-service-line"></i> Why Buyers Choose Us</span>
            <h2 class="section-title">Manufacturing, Export &amp; <span>Advisory Strength</span></h2>
            <p class="section-subtitle">Combining certified Calamine Lotion production with multi-product export execution and legal accounting &amp; bookkeeping consultancy.</p>
        </div>

        <div class="services-grid">
            <?php
            $serviceIcons = ['ri-flask-line', 'ri-box-3-line', 'ri-shield-check-line', 'ri-scales-3-line'];
            if (!empty($services)):
                foreach ($services as $sIdx => $srv):
                    $icon = $serviceIcons[$sIdx % count($serviceIcons)];
            ?>
                <div class="service-card reveal">
                    <span class="service-num">0<?= $sIdx + 1 ?></span>
                    <span class="service-icon"><i class="<?= e($icon) ?>"></i></span>
                    <h3><?= e($srv['service_name']) ?></h3>
                    <p><?= e($srv['short_desc']) ?></p>
                </div>
            <?php endforeach; else: ?>
                <div class="service-card reveal">
                    <span class="service-num">01</span>
                    <span class="service-icon"><i class="ri-flask-line"></i></span>
                    <h3>Certified Calamine Manufacturing</h3>
                    <p>Hygienic batch production in Pali Marwar approved by Central &amp; State authorities with 3rd-party lab testing.</p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">02</span>
                    <span class="service-icon"><i class="ri-global-line"></i></span>
                    <h3>Multi-Product Global Export</h3>
                    <p>Reliable export logistics, compliant packaging, and documentation for domestic wholesalers and international buyers.</p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">03</span>
                    <span class="service-icon"><i class="ri-scales-3-line"></i></span>
                    <h3>Accounting &amp; Bookkeeping Consultancy</h3>
                    <p>Dedicated legal consultancy for business accounting, compliance, and structured bookkeeping services.</p>
                </div>
                <div class="service-card reveal">
                    <span class="service-num">04</span>
                    <span class="service-icon"><i class="ri-truck-line"></i></span>
                    <h3>Custom Packing &amp; Timely Supply</h3>
                    <p>Flexible wholesale and export packing tailored to pharma distributors, retail brands, and institutional orders.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- =========================================================
     8. 4-STEP TRANSPARENT SUPPLY PROCESS (CUSTOMER TRUST)
     ========================================================= -->
<section class="section-pad">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <span class="eyebrow"><i class="ri-route-line"></i> Transparent Trade Process</span>
            <h2 class="section-title">How Bulk &amp; Export <span>Orders Move Smoothly</span></h2>
            <p class="section-subtitle">From initial inquiry to verified dispatch from Pali Marwar, every stage is transparent and documented.</p>
        </div>

        <div class="workflow-grid">
            <div class="workflow-step reveal">
                <span class="step-badge">01</span>
                <h3>Share Requirement</h3>
                <p>Tell us your required Calamine Lotion pack size, order volume, or multi-product export inquiry.</p>
            </div>
            <div class="workflow-step reveal">
                <span class="step-badge">02</span>
                <h3>Lab Report &amp; Quotation</h3>
                <p>Receive competitive ex-factory rates along with third-party lab testing assurance and regulatory credentials.</p>
            </div>
            <div class="workflow-step reveal">
                <span class="step-badge">03</span>
                <h3>Batch Production &amp; Packing</h3>
                <p>Freshly processed lots packed securely in leak-proof, moisture-safe domestic or export cartons.</p>
            </div>
            <div class="workflow-step reveal">
                <span class="step-badge">04</span>
                <h3>Verified Pan-India / Export Dispatch</h3>
                <p>Timely shipment with complete commercial invoicing, GST billing, and live dispatch coordination.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     9. DYNAMIC PHOTO GALLERY WITH LIGHTBOX
     ========================================================= -->
<section class="section-pad bg-rose-tint" id="gallery">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <div>
                <span class="eyebrow"><i class="ri-image-2-line"></i> Visual Showcase</span>
                <h2 class="section-title">Production &amp; <span>Product Gallery</span></h2>
                <p class="section-subtitle">A closer look at our formulations, packaging quality, and manufacturing standards.</p>
            </div>
            <a href="<?= e($baseUrl) ?>gallery.php" class="btn btn-outline btn-sm">
                View All Photos <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <div class="gallery-grid">
            <?php if (!empty($galleryItems)): ?>
                <?php foreach ($galleryItems as $gItem): ?>
                    <div class="gallery-item reveal" data-lightbox-src="<?= e($gItem['url']) ?>" data-lightbox-caption="<?= e($gItem['title']) ?>">
                        <img src="<?= e($gItem['url']) ?>" alt="<?= e($gItem['title']) ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <span class="gallery-caption"><?= e($gItem['title']) ?></span>
                            <span class="gallery-zoom"><i class="ri-zoom-in-line"></i></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else:
                // Clean fallback showcase using active product images or bespoke SVG artwork until gallery photos are uploaded in Admin
                $fallbackGallery = [
                    ['title' => 'Calamine Lotion — Dermatology Grade', 'url' => $baseUrl . 'assets/images/placeholders/hero-calamine.svg'],
                    ['title' => 'Third-Party Lab Tested Quality', 'url' => $baseUrl . 'assets/images/placeholders/about-facility.svg'],
                    ['title' => 'Soothing Skincare Packaging', 'url' => $baseUrl . 'assets/images/placeholders/product-default.svg'],
                    ['title' => 'Export-Ready Bulk Supply', 'url' => $baseUrl . 'assets/images/placeholders/blog-default.svg'],
                ];
                foreach ($fallbackGallery as $fg):
            ?>
                <div class="gallery-item reveal" data-lightbox-src="<?= e($fg['url']) ?>" data-lightbox-caption="<?= e($fg['title']) ?>">
                    <img src="<?= e($fg['url']) ?>" alt="<?= e($fg['title']) ?>" loading="lazy">
                    <div class="gallery-overlay">
                        <span class="gallery-caption"><?= e($fg['title']) ?></span>
                        <span class="gallery-zoom"><i class="ri-zoom-in-line"></i></span>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- =========================================================
     10. DYNAMIC CLIENT TESTIMONIALS
     ========================================================= -->
<?php if (!empty($testimonials)): ?>
<section class="section-pad bg-tint" id="testimonials">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <span class="eyebrow eyebrow--teal"><i class="ri-chat-quote-line"></i> Verified Client Trust</span>
            <h2 class="section-title">What Our <span>Partners &amp; Buyers Say</span></h2>
            <p class="section-subtitle">Long-standing relationships built on honest quality, lab-tested consistency, and reliable dispatch.</p>
        </div>

        <div class="testimonials-grid">
            <?php foreach ($testimonials as $testi):
                $rating = max(1, min(5, (int)($testi['rating'] ?: 5)));
                $avatarUrl = resolveImageUrl($testi['image'] ?? '', 'testimonials');
                $initials = strtoupper(mb_substr(trim((string)$testi['name']), 0, 1));
            ?>
                <article class="testimonial-card reveal">
                    <div>
                        <div class="testi-top">
                            <div class="testi-stars" aria-label="<?= $rating ?> out of 5 stars">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="<?= $s <= $rating ? 'ri-star-fill' : 'ri-star-line' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="testi-verified"><i class="ri-verified-badge-fill"></i> Verified Buyer</span>
                        </div>
                        <p class="testi-quote">&ldquo;<?= e($testi['message']) ?>&rdquo;</p>
                    </div>

                    <div class="testi-author">
                        <div class="testi-avatar">
                            <?php if ($avatarUrl): ?>
                                <img src="<?= e($avatarUrl) ?>" alt="<?= e($testi['name']) ?>">
                            <?php else: ?>
                                <?= e($initials) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="testi-name"><?= e($testi['name']) ?></div>
                            <div class="testi-meta">
                                <?= e($testi['designation'] ?: 'Business Partner') ?>
                                <?php if (!empty($testi['client_company'])): ?>
                                    &bull; <?= e($testi['client_company']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =========================================================
     11. DYNAMIC BLOGS & TRADE INSIGHTS
     ========================================================= -->
<?php if (!empty($blogs)): ?>
<section class="section-pad" id="blog">
    <div class="container">
        <div class="section-head section-head--split reveal">
            <div>
                <span class="eyebrow"><i class="ri-article-line"></i> Knowledge &amp; Guides</span>
                <h2 class="section-title">Latest <span>Insights &amp; Articles</span></h2>
                <p class="section-subtitle">Practical skincare guides, quality-testing notes, and wholesale trade updates.</p>
            </div>
            <a href="<?= e($baseUrl) ?>blog.php" class="btn btn-outline btn-sm">
                View All Articles <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <div class="blogs-grid">
            <?php foreach ($blogs as $blog):
                $blogImg = resolveImageUrl($blog['image'] ?? '', 'blogs')
                    ?: ($baseUrl . 'assets/images/placeholders/blog-default.svg');
                $blogUrl = $baseUrl . 'blog-details.php?slug=' . urlencode($blog['slug'] ?: (string)$blog['blog_id']);
                $blogDate = !empty($blog['created_at']) ? date('d M Y', strtotime($blog['created_at'])) : '';
            ?>
                <article class="blog-card reveal">
                    <a href="<?= e($blogUrl) ?>" class="blog-thumb">
                        <img src="<?= e($blogImg) ?>" alt="<?= e($blog['title']) ?>" loading="lazy">
                    </a>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <?php if ($blogDate): ?>
                                <span><i class="ri-calendar-line"></i> <?= e($blogDate) ?></span>
                            <?php endif; ?>
                            <span><i class="ri-user-3-line"></i> <?= e($blog['author'] ?: 'Trade Desk') ?></span>
                        </div>
                        <h3 class="blog-title">
                            <a href="<?= e($blogUrl) ?>"><?= e($blog['title']) ?></a>
                        </h3>
                        <p class="blog-excerpt"><?= e(textExcerpt($blog['description'], 125)) ?></p>
                        <a href="<?= e($blogUrl) ?>" class="read-more-link">
                            Read Full Guide <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- =========================================================
     12. DIRECT BULK ENQUIRY & CALLBACK SECTION
     ========================================================= -->
<section class="section-pad bg-soft" id="inquiry">
    <div class="container">
        <div class="inquiry-box reveal">
            <div class="inquiry-info">
                <div>
                    <span class="eyebrow eyebrow--dark"><i class="ri-customer-service-2-line"></i> Direct Trade Desk</span>
                    <h3>Ready for Wholesale Rates or Export Samples?</h3>
                    <p>Connect directly with <strong><?= e($siteContact['name'] ?: 'Naveen Panwar') ?></strong> at Shri Jinkushal Enterprises for Calamine Lotion bulk orders, private labelling, multi-product exports, or accounting consultancy.</p>

                    <div class="contact-list">
                        <?php if (!empty($siteContact['phone'])): ?>
                            <div class="contact-row">
                                <span class="contact-row-icon"><i class="ri-phone-fill"></i></span>
                                <div>
                                    <div class="contact-row-label">Direct Mobile / WhatsApp</div>
                                    <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>" class="contact-row-val"><?= e(formatDisplayPhone($siteContact['phone'])) ?></a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($siteContact['email'])): ?>
                            <div class="contact-row">
                                <span class="contact-row-icon"><i class="ri-mail-send-line"></i></span>
                                <div>
                                    <div class="contact-row-label">Official Email</div>
                                    <a href="mailto:<?= e($siteContact['email']) ?>" class="contact-row-val"><?= e($siteContact['email']) ?></a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($siteContact['address'])): ?>
                            <div class="contact-row">
                                <span class="contact-row-icon"><i class="ri-map-pin-2-fill"></i></span>
                                <div>
                                    <div class="contact-row-label">Registered Office &amp; Unit</div>
                                    <div class="contact-row-val"><?= e($siteContact['address']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-top:28px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.14);font-size:0.86rem;color:#C4DEE4;">
                    <i class="ri-shield-check-fill" style="color:var(--rose-400);"></i>
                    Prompt response during business hours: <?= e($siteContact['working_hours']) ?>
                </div>
            </div>

            <div class="inquiry-form-wrap">
                <h3 class="section-title" style="font-size:1.7rem;margin-bottom:8px;">Send Your Inquiry</h3>
                <p style="margin:0 0 24px;color:var(--ink-500);font-size:0.94rem;">Fill in your details below — every submission is saved directly to our trade desk.</p>

                <form action="<?= e($baseUrl) ?>submit-inquiry.php" method="POST" class="js-inquiry-form">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label>Company / Firm Name</label>
                            <input type="text" name="company" class="form-control" placeholder="Your firm or pharmacy">
                        </div>
                        <div class="form-group">
                            <label>Mobile Number *</label>
                            <input type="tel" name="phone" class="form-control" placeholder="10-digit mobile number" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                        </div>
                        <div class="form-group form-group--full">
                            <label>Product / Service Interested In *</label>
                            <input type="text" name="subject" class="form-control" value="Calamine Lotion Wholesale / Export Inquiry" required>
                        </div>
                        <div class="form-group form-group--full">
                            <label>Requirement Details *</label>
                            <textarea name="message" rows="4" class="form-control" placeholder="Share required quantity, packaging preference, and delivery city/country..." required></textarea>
                        </div>
                    </div>
                    <div style="margin-top:20px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-send-plane-fill"></i> Submit Trade Inquiry
                        </button>
                    </div>
                    <div class="form-feedback" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
