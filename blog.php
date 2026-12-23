<?php
require_once __DIR__ . '/includes/init.php';

$pageSeo = getPageSeo($conn, 'blog.php', [
    'meta_title' => 'Blog & Skincare Insights | Shri Jinkushal Enterprises',
    'meta_desc'  => 'Read articles on Calamine Lotion benefits, dermatology safety, and export quality standards from Shri Jinkushal Enterprises.'
]);

$blogs = [];
$res = $conn->query("SELECT blog_id, title, slug, author, image, description, created_at FROM blogs WHERE status = 1 ORDER BY blog_id DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) $blogs[] = $row;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e($baseUrl) ?>">Home</a> <i class="ri-arrow-right-s-line"></i> <span>Blog &amp; Insights</span>
        </div>
        <h1>Skincare &amp; Trade Insights</h1>
        <p>Helpful buying guides, dermatology skin-care notes, and quality updates.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="blogs-grid">
            <?php foreach ($blogs as $blog):
                $blogImg = resolveImageUrl($blog['image'] ?? '', 'blogs') ?: ($baseUrl . 'assets/images/placeholders/blog-default.svg');
                $blogUrl = $baseUrl . 'blog-details.php?slug=' . urlencode($blog['slug'] ?: (string)$blog['blog_id']);
                $dateStr = !empty($blog['created_at']) ? date('d M Y', strtotime($blog['created_at'])) : '';
            ?>
                <article class="blog-card">
                    <a href="<?= e($blogUrl) ?>" class="blog-thumb">
                        <img src="<?= e($blogImg) ?>" alt="<?= e($blog['title']) ?>" loading="lazy">
                    </a>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <?php if ($dateStr): ?><span><i class="ri-calendar-line"></i> <?= e($dateStr) ?></span><?php endif; ?>
                            <span><i class="ri-user-3-line"></i> <?= e($blog['author'] ?: 'Editorial Desk') ?></span>
                        </div>
                        <h3 class="blog-title"><a href="<?= e($blogUrl) ?>"><?= e($blog['title']) ?></a></h3>
                        <p class="blog-excerpt"><?= e(textExcerpt($blog['description'], 135)) ?></p>
                        <a href="<?= e($blogUrl) ?>" class="read-more-link">Read Article <i class="ri-arrow-right-line"></i></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
