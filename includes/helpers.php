<?php
/**
 * Shri Jinkushal Enterprises - Dynamic Helpers & Admin Path Resolver
 */

if (!defined('SITE_ROOT')) {
    define('SITE_ROOT', dirname(__DIR__));
}

function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function cleanHtml(?string $html): string {
    if (empty($html)) {
        return '';
    }
    $cleaned = preg_replace('/<!--.*?-->/s', '', $html);
    return trim((string)$cleaned);
}

function textExcerpt(?string $html, int $limit = 135): string {
    $text = trim(preg_replace('/\s+/', ' ', strip_tags(cleanHtml($html))));
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $limit)) . '...';
}

function encodeUrlPath(string $path): string {
    $path = str_replace('\\', '/', ltrim($path, '/'));
    $parts = explode('/', $path);
    return implode('/', array_map('rawurlencode', $parts));
}

/**
 * Resolves images uploaded via admin panel or root uploads folder.
 * Returns null if file doesn't exist on disk so clean visual fallbacks render without broken icons.
 */
function resolveImageUrl(?string $dbPath, string $type = ''): ?string {
    global $site;

    $dbPath = trim((string)($dbPath ?? ''));
    if ($dbPath === '') {
        return null;
    }

    if (preg_match('#^https?://#i', $dbPath)) {
        return $dbPath;
    }

    $normalized = ltrim(str_replace('\\', '/', $dbPath), '/');
    $baseSite = rtrim((string)$site, '/') . '/';

    $candidates = [
        $normalized,
        'uploads/' . $normalized,
        'admin/' . $normalized,
        'admin/uploads/' . $normalized,
        'admin/assets/uploads/' . $normalized,
    ];

    if ($type !== '') {
        $candidates = array_merge($candidates, [
            'uploads/' . $type . '/' . $normalized,
            'admin/uploads/' . $type . '/' . $normalized,
            'admin/' . $type . '/' . $normalized,
            $type . '/' . $normalized,
            'assets/uploads/' . $type . '/' . $normalized,
            'assets/images/' . $type . '/' . $normalized,
        ]);
    }

    foreach (array_unique($candidates) as $rel) {
        $fullFsPath = SITE_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (is_file($fullFsPath) && filesize($fullFsPath) > 0) {
            return $baseSite . encodeUrlPath($rel);
        }
    }

    return null;
}

function cleanPhoneDigits(?string $phone): string {
    return preg_replace('/[^0-9]/', '', (string)($phone ?? ''));
}

function formatDisplayPhone(?string $phone): string {
    $digits = cleanPhoneDigits($phone);
    if (strlen($digits) === 10) {
        return '+91 ' . substr($digits, 0, 5) . ' ' . substr($digits, 5);
    }
    if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
        return '+91 ' . substr($digits, 2, 5) . ' ' . substr($digits, 7);
    }
    return trim((string)$phone);
}

function buildWhatsappLink(?string $number, string $message = ''): string {
    $digits = cleanPhoneDigits($number);
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    $url = 'https://wa.me/' . $digits;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

function normalizeSocialUrl(?string $url): string {
    $url = trim((string)($url ?? ''));
    if ($url === '' || $url === '#') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        return 'https://' . $url;
    }
    return $url;
}

function getActiveLogo(mysqli $conn, string $location = 'header'): ?string {
    $stmt = $conn->prepare("SELECT logo_path FROM logos WHERE location = ? AND is_active = 1 ORDER BY id DESC LIMIT 1");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("s", $location);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if ($row && !empty($row['logo_path'])) {
        return resolveImageUrl($row['logo_path'], 'logo');
    }
    return null;
}

/**
 * Dynamic Logo Renderer:
 * - If admin uploads & activates a logo (and file exists), renders <img> automatically.
 * - Otherwise renders a refined custom SVG emblem + styled brand wordmark.
 */
function renderBrandLogo(mysqli $conn, string $location = 'header', string $variant = 'light'): string {
    $logoUrl = getActiveLogo($conn, $location);
    if ($logoUrl) {
        $cls = $location === 'footer' ? 'brand-logo-img brand-logo-footer' : 'brand-logo-img';
        return '<img src="' . e($logoUrl) . '" alt="Shri Jinkushal Enterprises" class="' . $cls . '">';
    }

    $isDark = ($variant === 'dark');
    $wordmarkClass = $isDark ? 'brand-wordmark brand-wordmark--dark' : 'brand-wordmark';
    $gradId = 'jkGrad_' . preg_replace('/[^a-z0-9]/i', '', $location . $variant);

    return '
    <span class="' . $wordmarkClass . '">
        <span class="brand-emblem" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="2" y="2" width="44" height="44" rx="13" fill="url(#' . $gradId . ')"/>
                <rect x="2.75" y="2.75" width="42.5" height="42.5" rx="12.25" stroke="rgba(255,255,255,0.22)" stroke-width="1.5"/>
                <path d="M24 10.5C24 10.5 14.5 20.1 14.5 26.8C14.5 32.0467 18.7533 36.3 24 36.3C29.2467 36.3 33.5 32.0467 33.5 26.8C33.5 20.1 24 10.5 24 10.5Z" fill="#FCEEEF"/>
                <path d="M24 17.5V31.2M19.2 25.5C20.8 27.1 22.4 27.9 24 27.9C25.6 27.9 27.2 27.1 28.8 25.5" stroke="#0F4C5C" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="33.5" cy="14" r="3.4" fill="#E27A8D" stroke="#FFFFFF" stroke-width="1.4"/>
                <defs>
                    <linearGradient id="' . $gradId . '" x1="2" y1="2" x2="46" y2="46" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#0C3F4D"/>
                        <stop offset="1" stop-color="#196A7D"/>
                    </linearGradient>
                </defs>
            </svg>
        </span>
        <span class="brand-text-group">
            <span class="brand-name-main">SHRI JINKUSHAL</span>
            <span class="brand-name-sub">ENTERPRISES <span class="brand-dot">&bull;</span> EST. 2010</span>
        </span>
    </span>';
}

function getSiteContact(mysqli $conn): array {
    $defaults = [
        'name'          => 'Naveen Panwar',
        'email'         => 'navinspali@gmail.com',
        'contact_email' => 'navinspali@gmail.com',
        'phone'         => '9079876801',
        'wp_number'     => '9079876801',
        'telephone'     => '',
        'working_hours' => 'Mon - Sat: 9:30 AM to 7:00 PM',
        'address'       => 'Ground Floor, 60E, Shri Jinkushal Enterprises, Nehru Nagar, Mdrd & Associates, Pali Marwar, Rajasthan - 306401',
        'address2'      => '',
        'facebook'      => '',
        'instagram'     => '',
        'twitter'       => '',
        'linkdin'       => '',
        'map'           => 'https://maps.google.com/maps?q=Nehru+Nagar,+Pali,+Rajasthan+306401&t=&z=14&ie=UTF8&iwloc=&output=embed',
    ];

    $res = $conn->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        foreach ($defaults as $k => $v) {
            if (isset($row[$k]) && trim((string)$row[$k]) !== '') {
                $defaults[$k] = trim((string)$row[$k]);
            }
        }
    }
    if (empty($defaults['email']) && !empty($defaults['contact_email'])) {
        $defaults['email'] = $defaults['contact_email'];
    }
    if (empty($defaults['wp_number']) && !empty($defaults['phone'])) {
        $defaults['wp_number'] = $defaults['phone'];
    }
    return $defaults;
}

function getPageSeo(mysqli $conn, string $pageUrl, array $fallback = []): array {
    $seo = [
        'meta_title'    => $fallback['meta_title'] ?? 'Shri Jinkushal Enterprises | Calamine Lotion Manufacturer & Exporter, Pali Marwar',
        'meta_desc'     => $fallback['meta_desc'] ?? 'Shri Jinkushal Enterprises (Est. 2010, Pali Marwar, Rajasthan) is a Central & State authority approved manufacturer, exporter, and supplier of third-party lab tested Calamine Lotion.',
        'meta_key'      => $fallback['meta_key'] ?? 'Calamine Lotion for Itching, Calamine Lotion for Skin Irritation, Calamine Lotion for Rashes, Sunburn Relief, Heat Rash, Prickly Heat, Shri Jinkushal Enterprises Pali',
        'schema_markup' => $fallback['schema_markup'] ?? '',
    ];

    $stmt = $conn->prepare("SELECT meta_title, meta_desc, meta_key FROM meta WHERE page_url = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $pageUrl);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            if (!empty($row['meta_title'])) $seo['meta_title'] = $row['meta_title'];
            if (!empty($row['meta_desc']))  $seo['meta_desc']  = $row['meta_desc'];
            if (!empty($row['meta_key']))   $seo['meta_key']   = $row['meta_key'];
        }
        $stmt->close();
    }

    $stmt2 = $conn->prepare("SELECT schema_markup FROM page_schemas WHERE page_url = ? LIMIT 1");
    if ($stmt2) {
        $stmt2->bind_param("s", $pageUrl);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        if ($res2 && $row2 = $res2->fetch_assoc()) {
            if (!empty($row2['schema_markup'])) $seo['schema_markup'] = $row2['schema_markup'];
        }
        $stmt2->close();
    }

    return $seo;
}

function getCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}
?>
