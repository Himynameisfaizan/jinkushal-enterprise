<?php
require_once __DIR__ . '/includes/init.php';

$catParam = trim((string)($_GET['category'] ?? ''));
$activeCategory = null;

if ($catParam !== '') {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE status = 1 AND (slug_url = ? OR CAST(cate_id AS CHAR) = ? OR CAST(id AS CHAR) = ?) LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("sss", $catParam, $catParam, $catParam);
        $stmt->execute();
        $res = $stmt->get_result();
        $activeCategory = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}

$pageSeo = getPageSeo($conn, 'products.php', [
    'meta_title' => $activeCategory ? ($activeCategory['meta_title'] ?: $activeCategory['categories'] . ' | Shri Jinkushal Enterprises') : 'Products Catalogue | Shri Jinkushal Enterprises',
    'meta_desc'  => $activeCategory ? ($activeCategory['meta_desc'] ?: 'Explore ' . $activeCategory['categories'] . ' from Shri Jinkushal Enterprises.') : 'Explore our Calamine Lotion and export product range from Shri Jinkushal Enterprises.'
]);

$allCats = [];
$cr = $conn->query("SELECT id, cate_id, categories, slug_url FROM categories WHERE status = 1 ORDER BY id ASC");
if ($cr) {
    while ($row = $cr->fetch_assoc()) $allCats[] = $row;
}

$products = [];
if ($activeCategory) {
    $cid1 = (int)$activeCategory['cate_id'];
    $cid2 = (int)$activeCategory['id'];
    $stmt = $conn->prepare("
        SELECT p.*, c.categories AS category_name
        FROM products p
        LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate)
        WHERE p.status = 1 AND (p.is_disabled = 0 OR p.is_disabled IS NULL)
          AND (p.pro_cate = ? OR p.pro_cate = ?)
        GROUP BY p.id
        ORDER BY p.id ASC
    ");
    $stmt->bind_param("ii", $cid1, $cid2);
    $stmt->execute();
    $pr = $stmt->get_result();
    while ($row = $pr->fetch_assoc()) $products[] = $row;
    $stmt->close();
} else {
    $pr = $conn->query("
        SELECT p.*, c.categories AS category_name
        FROM products p
        LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate)
        WHERE p.status = 1 AND (p.is_disabled = 0 OR p.is_disabled IS NULL)
        GROUP BY p.id
        ORDER BY p.id ASC
    ");
    if ($pr) {
        while ($row = $pr->fetch_assoc()) $products[] = $row;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i>
            <a href="<?= e($baseUrl) ?>products.php">Products</a>
            <?php if ($activeCategory): ?>
                <i class="ri-arrow-right-s-line"></i> <span><?= e($activeCategory['categories']) ?></span>
            <?php endif; ?>
        </div>
        <h1><?= e($activeCategory ? $activeCategory['categories'] : 'Our Product Catalogue') ?></h1>
        <p>Direct factory supply with third-party lab testing, regulatory approval, and Pan-India &amp; global export readiness.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="filter-tabs" style="margin-bottom:36px;">
            <a href="<?= e($baseUrl) ?>products.php" class="filter-tab <?= !$activeCategory ? 'is-active' : '' ?>">All Products</a>
            <?php foreach ($allCats as $c):
                $isActive = $activeCategory && ((int)$activeCategory['id'] === (int)$c['id']);
            ?>
                <a href="<?= e($baseUrl) ?>products.php?category=<?= urlencode($c['slug_url'] ?: (string)$c['cate_id']) ?>" class="filter-tab <?= $isActive ? 'is-active' : '' ?>">
                    <?= e($c['categories']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($products)): ?>
            <div class="products-grid">
                <?php foreach ($products as $prod):
                    $prodImg = resolveImageUrl($prod['pro_img'] ?? '', 'products') ?: ($baseUrl . 'assets/images/placeholders/product-default.svg');
                    $prodUrl = $baseUrl . 'product-details.php?slug=' . urlencode($prod['slug_url'] ?: (string)$prod['id']);
                ?>
                    <article class="product-card">
                        <a href="<?= e($prodUrl) ?>" class="product-thumb">
                            <img src="<?= e($prodImg) ?>" alt="<?= e($prod['pro_name']) ?>" loading="lazy">
                            <?php if (!empty($prod['category_name'])): ?>
                                <span class="product-cat-badge"><?= e($prod['category_name']) ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="product-body">
                            <h3 class="product-title"><a href="<?= e($prodUrl) ?>"><?= e($prod['pro_name']) ?></a></h3>
                            <p class="product-excerpt"><?= e(textExcerpt($prod['short_desc'] ?: $prod['description'], 125)) ?></p>
                            <div class="product-actions">
                                <button type="button" class="btn btn-rose btn-sm" data-open-quote data-product="<?= e($prod['pro_name']) ?>">Get Quote</button>
                                <a href="<?= e($prodUrl) ?>" class="btn btn-outline btn-sm">Details <i class="ri-arrow-right-line"></i></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:56px 20px;background:var(--bg-soft);border-radius:var(--radius-lg);border:1px solid var(--border);">
                <h3 style="margin:0 0 8px;color:var(--teal-900);">No products found in this category yet.</h3>
                <p style="margin:0 0 20px;color:var(--ink-500);">Please browse all products or contact our desk for custom manufacturing &amp; export requests.</p>
                <a href="<?= e($baseUrl) ?>products.php" class="btn btn-primary btn-sm">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
