<?php
require_once __DIR__ . '/includes/init.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$product = null;

if ($slug !== '') {
    $stmt = $conn->prepare("
        SELECT p.*, c.categories AS category_name, c.slug_url AS category_slug
        FROM products p
        LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate)
        WHERE p.status = 1 AND (p.slug_url = ? OR CAST(p.id AS CHAR) = ?)
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param("ss", $slug, $slug);
        $stmt->execute();
        $res = $stmt->get_result();
        $product = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}

if (!$product) {
    $res = $conn->query("SELECT p.*, c.categories AS category_name, c.slug_url AS category_slug FROM products p LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate) WHERE p.status = 1 ORDER BY p.id ASC LIMIT 1");
    $product = $res ? $res->fetch_assoc() : null;
}

if (!$product) {
    header('Location: ' . $baseUrl . 'products.php');
    exit;
}

$pageSeo = [
    'meta_title'    => $product['meta_title'] ?: ($product['pro_name'] . ' | Shri Jinkushal Enterprises'),
    'meta_desc'     => $product['meta_desc']  ?: textExcerpt($product['short_desc'] ?: $product['description'], 155),
    'meta_key'      => $product['meta_key']   ?: $product['pro_name'],
    'schema_markup' => $product['schema_markup'] ?? '',
];

$mainImg = resolveImageUrl($product['pro_img'] ?? '', 'products') ?: ($baseUrl . 'assets/images/placeholders/product-default.svg');
$waProdLink = buildWhatsappLink($siteContact['wp_number'] ?? $siteContact['phone'], 'Hello Shri Jinkushal Enterprises, please share bulk/export rate for: ' . $product['pro_name']);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i>
            <a href="<?= e($baseUrl) ?>products.php">Products</a> <i class="ri-arrow-right-s-line"></i>
            <span><?= e($product['pro_name']) ?></span>
        </div>
        <h1><?= e($product['pro_name']) ?></h1>
        <?php if (!empty($product['category_name'])): ?>
            <p>Category: <?= e($product['category_name']) ?> &bull; Approved &amp; Third-Party Lab Tested</p>
        <?php endif; ?>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="about-grid" style="align-items:start;">
            <div class="about-img-frame" style="background:var(--rose-50);">
                <img src="<?= e($mainImg) ?>" alt="<?= e($product['pro_name']) ?>" style="aspect-ratio:4/3;object-fit:cover;">
            </div>

            <div>
                <?php if (!empty($product['category_name'])): ?>
                    <span class="eyebrow"><i class="ri-price-tag-3-line"></i> <?= e($product['category_name']) ?></span>
                <?php endif; ?>
                <h2 class="section-title" style="font-size:2rem;"><?= e($product['pro_name']) ?></h2>

                <?php if (!empty($product['short_desc'])): ?>
                    <div class="about-rich-content"><?= cleanHtml($product['short_desc']) ?></div>
                <?php endif; ?>

                <div class="about-highlights">
                    <div class="about-point"><i class="ri-shield-check-fill"></i> <span>Central &amp; State Approved</span></div>
                    <div class="about-point"><i class="ri-flask-fill"></i> <span>3rd-Party Lab Tested</span></div>
                    <div class="about-point"><i class="ri-global-line"></i> <span>Domestic &amp; Export Supply</span></div>
                    <div class="about-point"><i class="ri-box-3-line"></i> <span>Custom Bulk Packaging</span></div>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px;">
                    <button type="button" class="btn btn-rose" data-open-quote data-product="<?= e($product['pro_name']) ?>">
                        <i class="ri-file-list-3-line"></i> Get Best Wholesale Quote
                    </button>
                    <a href="<?= e($waProdLink) ?>" target="_blank" rel="noopener" class="btn btn-outline">
                        <i class="ri-whatsapp-line"></i> WhatsApp Inquiry
                    </a>
                </div>

                <div class="prose-content" style="padding-top:22px;border-top:1px solid var(--border);">
                    <?= cleanHtml($product['description']) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
