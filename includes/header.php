<?php
if (!isset($conn)) {
    require_once __DIR__ . '/init.php';
}

$pageTitle  = $pageSeo['meta_title'] ?? 'Shri Jinkushal Enterprises | Calamine Lotion Manufacturer & Exporter';
$pageDesc   = $pageSeo['meta_desc']  ?? 'Trusted Manufacturer, Exporter & Supplier of Central & State Approved, Third-Party Lab Tested Calamine Lotion from Pali Marwar, Rajasthan.';
$pageKey    = $pageSeo['meta_key']   ?? 'Calamine Lotion, Calamine Lotion for Itching, Rashes, Sunburn Relief, Shri Jinkushal Enterprises';
$pageSchema = $pageSeo['schema_markup'] ?? '';

$canonicalUrl = $canonicalUrl ?? ($baseUrl . ($currentScript === 'index.php' ? '' : $currentScript));

$socialLinks = [
    'facebook'  => ['icon' => 'ri-facebook-fill',  'label' => 'Facebook',  'url' => normalizeSocialUrl($siteContact['facebook'] ?? '')],
    'instagram' => ['icon' => 'ri-instagram-line', 'label' => 'Instagram', 'url' => normalizeSocialUrl($siteContact['instagram'] ?? '')],
    'twitter'   => ['icon' => 'ri-twitter-x-line', 'label' => 'Twitter',   'url' => normalizeSocialUrl($siteContact['twitter'] ?? '')],
    'linkdin'   => ['icon' => 'ri-linkedin-fill',  'label' => 'LinkedIn',  'url' => normalizeSocialUrl($siteContact['linkdin'] ?? '')],
];
$waLink = buildWhatsappLink($siteContact['wp_number'] ?? $siteContact['phone'], 'Hello Shri Jinkushal Enterprises, I would like to inquire about Calamine Lotion & bulk supply.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="keywords" content="<?= e($pageKey) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <?php if (!empty($faviconUrl)): ?>
    <link rel="icon" href="<?= e($faviconUrl) ?>">
    <?php endif; ?>

    <!-- Google Fonts: Playfair Display + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Remix Icon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?= e($baseUrl) ?>assets/css/style.css">

    <?php if (!empty($pageSchema)): ?>
        <?= $pageSchema ?>
    <?php endif; ?>
</head>
<body>

<!-- Dynamic Topbar (Contacts Table: Phone, Email, Hours, Social Media) -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <?php if (!empty($siteContact['phone'])): ?>
                <span class="topbar-item">
                    <i class="ri-phone-fill"></i>
                    <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>"><?= e(formatDisplayPhone($siteContact['phone'])) ?></a>
                </span>
            <?php endif; ?>

            <?php if (!empty($siteContact['email'])): ?>
                <span class="topbar-item">
                    <i class="ri-mail-send-line"></i>
                    <a href="mailto:<?= e($siteContact['email']) ?>"><?= e($siteContact['email']) ?></a>
                </span>
            <?php endif; ?>

            <?php if (!empty($siteContact['working_hours'])): ?>
                <span class="topbar-item">
                    <i class="ri-time-line"></i>
                    <span><?= e($siteContact['working_hours']) ?></span>
                </span>
            <?php endif; ?>
        </div>

        <div class="topbar-right">
            <span class="topbar-item">
                <i class="ri-shield-check-line"></i>
                <span>3rd-Party Lab Tested &bull; Central &amp; State Approved</span>
            </span>
            <div class="topbar-socials">
                <?php foreach ($socialLinks as $key => $soc): ?>
                    <?php if (!empty($soc['url'])): ?>
                        <a class="topbar-social-link" href="<?= e($soc['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($soc['label']) ?>">
                            <i class="<?= e($soc['icon']) ?>"></i>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (!empty($siteContact['wp_number'])): ?>
                    <a class="topbar-social-link" href="<?= e($waLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <i class="ri-whatsapp-line"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Sticky Main Header -->
<header class="site-header">
    <div class="container header-inner">
        <!-- Dynamic Logo: Styled SVG+Typography default -> Auto-replaced when Admin uploads logo -->
        <a href="<?= e($baseUrl) ?>" class="brand-link" aria-label="Shri Jinkushal Enterprises Home">
            <?= renderBrandLogo($conn, 'header', 'light') ?>
        </a>

        <!-- Desktop Navigation -->
        <nav class="main-nav" aria-label="Primary Navigation">
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>" class="nav-link <?= $currentScript === 'index.php' ? 'active' : '' ?>">Home</a>
            </div>
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>about.php" class="nav-link <?= $currentScript === 'about.php' ? 'active' : '' ?>">About Us</a>
            </div>
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>products.php" class="nav-link <?= in_array($currentScript, ['products.php', 'product-details.php'], true) ? 'active' : '' ?>">
                    Products <i class="ri-arrow-down-s-line"></i>
                </a>
                <?php if (!empty($navCategories)): ?>
                    <div class="nav-dropdown">
                        <a href="<?= e($baseUrl) ?>products.php" class="dropdown-link">
                            <span>All Products</span>
                            <i class="ri-arrow-right-up-line"></i>
                        </a>
                        <?php foreach ($navCategories as $nc): ?>
                            <a href="<?= e($baseUrl) ?>products.php?category=<?= urlencode($nc['slug_url'] ?: (string)$nc['cate_id']) ?>" class="dropdown-link">
                                <span><?= e($nc['categories']) ?></span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>gallery.php" class="nav-link <?= $currentScript === 'gallery.php' ? 'active' : '' ?>">Gallery</a>
            </div>
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>blog.php" class="nav-link <?= in_array($currentScript, ['blog.php', 'blog-details.php'], true) ? 'active' : '' ?>">Blog</a>
            </div>
            <div class="nav-item">
                <a href="<?= e($baseUrl) ?>contact.php" class="nav-link <?= $currentScript === 'contact.php' ? 'active' : '' ?>">Contact</a>
            </div>
        </nav>

        <!-- Header Actions -->
        <div class="header-actions">
            <button type="button" class="btn btn-rose btn-sm" data-open-quote data-product="Calamine Lotion Bulk / Export Quote">
                <i class="ri-file-list-3-line"></i> Get Quote
            </button>
            <button type="button" class="menu-toggle" id="mobileMenuToggle" aria-label="Open Navigation Menu">
                <i class="ri-menu-3-line"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Drawer -->
<div class="mobile-backdrop" id="mobileBackdrop"></div>
<aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation">
    <div class="drawer-head">
        <a href="<?= e($baseUrl) ?>" class="brand-link">
            <?= renderBrandLogo($conn, 'header', 'light') ?>
        </a>
        <button type="button" class="drawer-close" id="mobileDrawerClose" aria-label="Close Menu">
            <i class="ri-close-line"></i>
        </button>
    </div>

    <div class="mobile-nav-list">
        <a href="<?= e($baseUrl) ?>" class="<?= $currentScript === 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="<?= e($baseUrl) ?>about.php" class="<?= $currentScript === 'about.php' ? 'active' : '' ?>">About Us</a>
        <a href="<?= e($baseUrl) ?>products.php" class="<?= $currentScript === 'products.php' ? 'active' : '' ?>">Products</a>
        <?php if (!empty($navCategories)): ?>
            <div class="mobile-sub-cats">
                <?php foreach ($navCategories as $nc): ?>
                    <a href="<?= e($baseUrl) ?>products.php?category=<?= urlencode($nc['slug_url'] ?: (string)$nc['cate_id']) ?>">
                        <?= e($nc['categories']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a href="<?= e($baseUrl) ?>gallery.php" class="<?= $currentScript === 'gallery.php' ? 'active' : '' ?>">Gallery</a>
        <a href="<?= e($baseUrl) ?>blog.php" class="<?= $currentScript === 'blog.php' ? 'active' : '' ?>">Blog &amp; Insights</a>
        <a href="<?= e($baseUrl) ?>contact.php" class="<?= $currentScript === 'contact.php' ? 'active' : '' ?>">Contact Us</a>
    </div>

    <div class="drawer-contact">
        <button type="button" class="btn btn-rose" data-open-quote data-product="Bulk Product Inquiry">
            <i class="ri-send-plane-line"></i> Request Best Quote
        </button>
        <?php if (!empty($siteContact['phone'])): ?>
            <a href="tel:+91<?= e(cleanPhoneDigits($siteContact['phone'])) ?>" class="btn btn-outline">
                <i class="ri-phone-line"></i> <?= e(formatDisplayPhone($siteContact['phone'])) ?>
            </a>
        <?php endif; ?>
    </div>
</aside>
