<?php
require_once __DIR__ . '/includes/init.php';

$pageSeo = getPageSeo($conn, 'gallery.php', [
    'meta_title' => 'Photo Gallery | Shri Jinkushal Enterprises',
    'meta_desc'  => 'View manufacturing, Calamine Lotion packaging, and product showcase photos from Shri Jinkushal Enterprises, Pali Marwar.'
]);

$galleryItems = [];
$gRes = $conn->query("SELECT ID, image_name, image_path FROM gallery ORDER BY ID DESC");
if ($gRes) {
    while ($row = $gRes->fetch_assoc()) {
        $url = resolveImageUrl($row['image_path'] ?? '', 'gallery');
        if ($url) {
            $galleryItems[] = ['title' => $row['image_name'] ?: 'Gallery Photo', 'url' => $url];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i> <span>Gallery</span>
        </div>
        <h1>Production &amp; Product Gallery</h1>
        <p>Click any image to view full resolution.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="gallery-grid">
            <?php if (!empty($galleryItems)): ?>
                <?php foreach ($galleryItems as $g): ?>
                    <div class="gallery-item" data-lightbox-src="<?= e($g['url']) ?>" data-lightbox-caption="<?= e($g['title']) ?>">
                        <img src="<?= e($g['url']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <span class="gallery-caption"><?= e($g['title']) ?></span>
                            <span class="gallery-zoom"><i class="ri-zoom-in-line"></i></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else:
                $defaults = [
                    ['title' => 'Calamine Lotion — Dermatology Grade', 'url' => $baseUrl . 'assets/images/placeholders/hero-calamine.svg'],
                    ['title' => 'Quality Assurance & Lab Testing', 'url' => $baseUrl . 'assets/images/placeholders/about-facility.svg'],
                    ['title' => 'Hygienic Bottle Packaging', 'url' => $baseUrl . 'assets/images/placeholders/product-default.svg'],
                    ['title' => 'Export-Ready Bulk Orders', 'url' => $baseUrl . 'assets/images/placeholders/blog-default.svg'],
                ];
                foreach ($defaults as $g):
            ?>
                <div class="gallery-item" data-lightbox-src="<?= e($g['url']) ?>" data-lightbox-caption="<?= e($g['title']) ?>">
                    <img src="<?= e($g['url']) ?>" alt="<?= e($g['title']) ?>">
                    <div class="gallery-overlay">
                        <span class="gallery-caption"><?= e($g['title']) ?></span>
                        <span class="gallery-zoom"><i class="ri-zoom-in-line"></i></span>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
