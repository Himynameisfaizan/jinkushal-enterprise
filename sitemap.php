<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Dynamic XML Sitemap
 * Accessible via .htaccess at: /sitemap.xml -> sitemap.php
 * - Connects to config/connection.php (with config/connect.php fallback)
 * - Auto-detects Localhost vs Live Hostinger (forces https://www. on live custom domain)
 * - Includes Homepage, all existing static pages (incl. gallery & category directory),
 *   active Categories, Products, Blogs, and Custom Supply Location Pages
 */

// Hide PHP warnings/notices so XML output never breaks
@ini_set('display_errors', '0');
error_reporting(0);

while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex, follow');

// Load DB Connection (`config/connection.php` primary)
foreach ([__DIR__ . '/config/connection.php', __DIR__ . '/config/connect.php'] as $connFile) {
    if (is_file($connFile)) {
        require_once $connFile;
        break;
    }
}

$ok = isset($conn) && ($conn instanceof mysqli) && !$conn->connect_error;
if ($ok) {
    $conn->set_charset('utf8mb4');
}

// ---- Smart Base URL (Localhost & Live Hostinger both supported) ----
$doc_root  = rtrim(str_replace('\\', '/', (string) (realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ($_SERVER['DOCUMENT_ROOT'] ?? ''))), '/');
$proj_root = rtrim(str_replace('\\', '/', (string) realpath(__DIR__)), '/');
$base_path = '/';
if ($doc_root !== '' && stripos($proj_root, $doc_root) === 0) {
    $rel = trim(substr($proj_root, strlen($doc_root)), '/');
    $base_path = $rel !== '' ? '/' . $rel . '/' : '/';
}

$host = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
$isLocalHost = (strpos($host, 'localhost') === 0 || strpos($host, '127.0.0.1') === 0);
$isTempHost  = (stripos($host, 'hostingersite.com') !== false);

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

if ($isLocalHost) {
    $baseUrl = ($https ? 'https://' : 'http://') . $host . $base_path;
} elseif ($isTempHost) {
    $baseUrl = 'https://' . $host . $base_path;
} else {
    // Live custom domain -> match header.php canonical (https://www.shreejipet.com/)
    $cleanHost = preg_replace('/^www\./i', '', $host);
    $baseUrl   = 'https://www.' . $cleanHost . $base_path;
}

// ---- Helpers ----
function xmlEsc($str): string
{
    return htmlspecialchars((string) $str, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function fmtDate($raw, $fallback = ''): string
{
    $rawStr = trim((string) $raw);
    if ($rawStr !== '' && substr($rawStr, 0, 4) !== '0000') {
        $ts = strtotime($rawStr);
        if ($ts !== false) {
            return date('Y-m-d', $ts);
        }
    }
    return $fallback;
}

function tableExists(mysqli $conn, string $table): bool
{
    $t = $conn->real_escape_string($table);
    $res = @$conn->query("SHOW TABLES LIKE '{$t}'");
    return ($res && $res->num_rows > 0);
}

function tableCols(mysqli $conn, string $table): array
{
    $cols = [];
    if ($res = @$conn->query("SHOW COLUMNS FROM `{$table}`")) {
        while ($row = $res->fetch_assoc()) {
            $cols[strtolower($row['Field'])] = $row['Field'];
        }
    }
    return $cols;
}

$addedUrls = [];
function renderUrl(string $loc, string $lastmod = '', string $changefreq = 'weekly', string $priority = '0.8'): void
{
    global $addedUrls;
    if (isset($addedUrls[$loc])) {
        return;
    }
    $addedUrls[$loc] = true;

    echo "  <url>\n";
    echo "    <loc>" . xmlEsc($loc) . "</loc>\n";
    if ($lastmod !== '') {
        echo "    <lastmod>" . xmlEsc($lastmod) . "</lastmod>\n";
    }
    echo "    <changefreq>" . xmlEsc($changefreq) . "</changefreq>\n";
    echo "    <priority>" . xmlEsc($priority) . "</priority>\n";
    echo "  </url>\n";
}

$today = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// 1. Homepage
renderUrl($baseUrl, $today, 'daily', '1.0');

// 2. Static Pages (Only files actually present in folder -> Zero 404s)
$staticMap = [
    ['file' => 'about.php',           'path' => 'about/',           'freq' => 'monthly', 'prio' => '0.8'],
    ['file' => 'products.php',        'path' => 'products/',        'freq' => 'daily',   'prio' => '0.9'],
    ['file' => 'category.php',        'path' => 'category/',        'freq' => 'weekly',  'prio' => '0.8'],
    ['file' => 'gallery.php',         'path' => 'gallery/',         'freq' => 'weekly',  'prio' => '0.8'],
    ['file' => 'blog.php',            'path' => 'blog/',            'freq' => 'weekly',  'prio' => '0.8'],
    ['file' => 'contact.php',         'path' => 'contact/',         'freq' => 'monthly', 'prio' => '0.7'],
    ['file' => 'location.php',        'path' => 'location/',        'freq' => 'weekly',  'prio' => '0.7'],
    ['file' => 'privacy-policy.php',  'path' => 'privacy-policy/',  'freq' => 'yearly',  'prio' => '0.3'],
    ['file' => 'refund-policy.php',   'path' => 'refund-policy/',   'freq' => 'yearly',  'prio' => '0.3'],
    ['file' => 'shipping-return.php', 'path' => 'shipping-return/', 'freq' => 'yearly',  'prio' => '0.3'],
    ['file' => 'terms-condition.php', 'path' => 'terms-condition/', 'freq' => 'yearly',  'prio' => '0.3'],
];

foreach ($staticMap as $sp) {
    $fullFile = __DIR__ . '/' . $sp['file'];
    if (is_file($fullFile)) {
        $lm = date('Y-m-d', filemtime($fullFile));
        renderUrl($baseUrl . $sp['path'], $lm, $sp['freq'], $sp['prio']);
    }
}

if ($ok) {
    // 3. Dynamic Categories -> /category/{slug}/
    if (tableExists($conn, 'categories')) {
        $ccols    = tableCols($conn, 'categories');
        $cWhere   = isset($ccols['status']) ? 'WHERE `status` = 1' : 'WHERE 1=1';
        $cDateKey = isset($ccols['updated_at']) ? 'updated_at' : (isset($ccols['created_at']) ? 'created_at' : (isset($ccols['added_on']) ? 'added_on' : ''));
        $cDateSql = $cDateKey !== '' ? ", `{$cDateKey}`" : '';

        if ($res = @$conn->query("SELECT `slug_url`{$cDateSql} FROM `categories` {$cWhere} ORDER BY `id` ASC")) {
            while ($row = $res->fetch_assoc()) {
                $slug = trim((string) ($row['slug_url'] ?? ''));
                if ($slug === '') continue;
                $lm = fmtDate($cDateKey !== '' ? ($row[$cDateKey] ?? '') : '', $today);
                renderUrl($baseUrl . 'category/' . rawurlencode($slug) . '/', $lm, 'weekly', '0.8');
            }
        }
    }

    // 4. Dynamic Products -> /product/{slug}
    if (tableExists($conn, 'products')) {
        $pcols  = tableCols($conn, 'products');
        $pConds = [];
        if (isset($pcols['status']))      $pConds[] = '`status` = 1';
        if (isset($pcols['is_disabled'])) $pConds[] = '(`is_disabled` IS NULL OR `is_disabled` = 0)';
        $pWhere   = $pConds ? 'WHERE ' . implode(' AND ', $pConds) : '';
        $pDateKey = isset($pcols['updated_at']) ? 'updated_at' : (isset($pcols['created_at']) ? 'created_at' : (isset($pcols['added_on']) ? 'added_on' : ''));
        $pDateSql = $pDateKey !== '' ? ", `{$pDateKey}`" : '';

        if ($res = @$conn->query("SELECT `slug_url`{$pDateSql} FROM `products` {$pWhere} ORDER BY `id` ASC")) {
            while ($row = $res->fetch_assoc()) {
                $slug = trim((string) ($row['slug_url'] ?? ''));
                if ($slug === '') continue;
                $lm = fmtDate($pDateKey !== '' ? ($row[$pDateKey] ?? '') : '', $today);
                renderUrl($baseUrl . 'product/' . rawurlencode($slug), $lm, 'weekly', '0.9');
            }
        }
    }

    // 5. Dynamic Blogs -> /blog/{slug}
    if (tableExists($conn, 'blogs')) {
        $bcols    = tableCols($conn, 'blogs');
        $bWhere   = isset($bcols['status']) ? 'WHERE `status` = 1' : 'WHERE 1=1';
        $bDateKey = isset($bcols['updated_at']) ? 'updated_at' : (isset($bcols['created_at']) ? 'created_at' : '');
        $bDateSql = $bDateKey !== '' ? ", `{$bDateKey}`" : '';

        if ($res = @$conn->query("SELECT `slug`{$bDateSql} FROM `blogs` {$bWhere} ORDER BY `blog_id` DESC")) {
            while ($row = $res->fetch_assoc()) {
                $slug = trim((string) ($row['slug'] ?? ''));
                if ($slug === '') continue;
                $lm = fmtDate($bDateKey !== '' ? ($row[$bDateKey] ?? '') : '', $today);
                renderUrl($baseUrl . 'blog/' . rawurlencode($slug), $lm, 'monthly', '0.7');
            }
        }
    }

    // 6. Dynamic Custom Supply Pages -> /page/{slug}
    if (tableExists($conn, 'custom_pages')) {
        $cpcols    = tableCols($conn, 'custom_pages');
        $cpWhere   = isset($cpcols['status']) ? "WHERE `status` = 1 AND `slug_url` <> ''" : "WHERE `slug_url` <> ''";
        $cpDateKey = isset($cpcols['updated_at']) ? 'updated_at' : (isset($cpcols['created_at']) ? 'created_at' : '');
        $cpDateSql = $cpDateKey !== '' ? ", `{$cpDateKey}`" : '';

        if ($res = @$conn->query("SELECT `slug_url`{$cpDateSql} FROM `custom_pages` {$cpWhere} ORDER BY `id` DESC")) {
            while ($row = $res->fetch_assoc()) {
                $slug = trim((string) ($row['slug_url'] ?? ''));
                if ($slug === '') continue;
                $lm = fmtDate($cpDateKey !== '' ? ($row[$cpDateKey] ?? '') : '', $today);
                renderUrl($baseUrl . 'page/' . rawurlencode($slug), $lm, 'monthly', '0.7');
            }
        }
    }
}

echo "</urlset>\n";
