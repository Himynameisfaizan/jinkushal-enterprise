<?php
/**
 * Bootstrap File: Loads DB connection, Helpers, Contact, and Nav Categories
 */
$configCandidates = [
    dirname(__DIR__) . '/config/connect.php',
    dirname(__DIR__) . '/config/config.connect.php',
    dirname(__DIR__) . '/config.connect.php',
    dirname(__DIR__) . '/config/connection.php',
];

$configLoaded = false;
foreach ($configCandidates as $cfgPath) {
    if (is_file($cfgPath)) {
        require_once $cfgPath;
        $configLoaded = true;
        break;
    }
}

if (!$configLoaded) {
    die('Database configuration file not found. Please place connect.php in /config/connect.php');
}

require_once __DIR__ . '/helpers.php';

$baseUrl = rtrim((string)$site, '/') . '/';
$siteContact = getSiteContact($conn);
$faviconUrl = getActiveLogo($conn, 'favicon');

// Fetch active categories for Header dropdown & Footer links
$navCategories = [];
$catQuery = $conn->query("SELECT id, cate_id, categories, slug_url, image FROM categories WHERE status = 1 ORDER BY id ASC LIMIT 8");
if ($catQuery) {
    while ($c = $catQuery->fetch_assoc()) {
        $navCategories[] = $c;
    }
}

$currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
