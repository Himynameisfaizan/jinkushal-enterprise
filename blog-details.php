<?php
require_once __DIR__ . '/includes/init.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$blog = null;
if ($slug !== '') {
    $stmt = $conn->prepare("SELECT * FROM blogs WHERE status = 1 AND (slug = ? OR CAST(blog_id AS CHAR) = ?) LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("ss", $slug, $slug);
        $stmt->execute();
        $res = $stmt->get_result();
        $blog = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}
if (!$blog) {
    $res = $conn->query("SELECT * FROM blogs WHERE status = 1 ORDER BY blog_id DESC LIMIT 1");
    $blog = $res ? $res->fetch_assoc() : null;
}
if (!$blog) {
    header('Location: ' . $baseUrl . 'blog.php');
    exit;
}

$pageSeo = [
    'meta_title'    => $blog['meta_title'] ?: ($blog['title'] . ' | Shri Jinkushal Enterprises'),
    'meta_desc'     => $blog['meta_desc']  ?: textExcerpt($blog['description'], 155),
    'meta_key'      => $blog['meta_key']   ?: $blog['title'],
    'schema_markup' => $blog['schema_markup'] ?? '',
];

$blogImg = resolveImageUrl($blog['image'] ?? '', 'blogs') ?: ($baseUrl . 'assets/images/placeholders/blog-default.svg');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i>
            <a href="<?= e($baseUrl) ?>blog.php">Blog</a> <i class="ri-arrow-right-s-line"></i>
            <span>Article</span>
        </div>
        <h1><?= e($blog['title']) ?></h1>
        <p>By <?= e($blog['author'] ?: 'Shri Jinkushal Trade Desk') ?> &bull; <?= !empty($blog['created_at']) ? e(date('d M Y', strtotime($blog['created_at']))) : '' ?></p>
    </div>
</section>

<section class="section-pad">
    <div class="container" style="max-width:860px;">
        <div style="border-radius:var(--radius-lg);overflow:hidden;margin-bottom:32px;border:1px solid var(--border);">
            <img src="<?= e($blogImg) ?>" alt="<?= e($blog['title']) ?>" style="width:100%;max-height:440px;object-fit:cover;">
        </div>

        <article class="prose-content" style="font-size:1.02rem;line-height:1.8;color:var(--ink-700);">
            <?= cleanHtml($blog['description']) ?>
        </article>

        <div style="margin-top:42px;padding-top:26px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;">
            <a href="<?= e($baseUrl) ?>blog.php" class="btn btn-outline btn-sm"><i class="ri-arrow-left-line"></i> Back to All Articles</a>
            <button type="button" class="btn btn-rose btn-sm" data-open-quote data-product="Inquiry from Blog: <?= e($blog['title']) ?>">Request Bulk Quote</button>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
