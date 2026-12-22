<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Dynamic Custom / Location Page Viewer
 * Clean URL via .htaccess: /page/{slug} -> page.php?slug={slug} (trailing slash OFF)
 * - Pre-fetches `custom_pages` row via Prepared Statement before header.php
 * - True HTTP 404 when slug is missing/inactive
 * - Exact www Canonical, dynamic Meta tags & JSON-LD (WebPage + BreadcrumbList)
 * - Reading Progress Bar, Auto Table of Contents (H2s), Rich Prose Styling,
 *   AJAX Bulk Quote Sidebar Form -> submit-enquiry.php -> `inquiries` table,
 *   Product Categories, Recent Blogs & Other Supply Location Cards
 */

// 1. Pre-load DB & Image Helpers before header.php
if (!isset($conn) || !($conn instanceof mysqli)) {
    foreach ([__DIR__ . '/config/connect.php', dirname(__DIR__) . '/config/connect.php'] as $cPath) {
        if (file_exists($cPath)) {
            require_once $cPath;
            break;
        }
    }
}
foreach ([__DIR__ . '/config/image_paths.php', dirname(__DIR__) . '/config/image_paths.php'] as $iPath) {
    if (file_exists($iPath)) {
        require_once $iPath;
        break;
    }
}
if (isset($conn) && $conn instanceof mysqli) {
    $conn->set_charset('utf8mb4');
}

$req_slug = trim((string) ($_GET['slug'] ?? $_GET['slug_url'] ?? ''));
$pageData = null;

if ($req_slug !== '' && isset($conn) && $conn instanceof mysqli) {
    $stmt = $conn->prepare("SELECT * FROM `custom_pages` WHERE `slug_url` = ? AND `status` = 1 LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $req_slug);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $pageData = $res->fetch_assoc();
        }
        $stmt->close();
    }
}

// Configure exact page-level SEO overrides for header.php
if ($pageData !== null) {
    $cp_id    = (int) $pageData['id'];
    $cp_title = trim((string) ($pageData['page_title'] ?? 'PET Packaging Supply'));
    $cp_bc    = trim((string) ($pageData['breadcrumb_title'] ?? '')) ?: $cp_title;
    $cp_slug  = trim((string) ($pageData['slug_url'] ?? ''));

    // Matches .htaccess rule: /page/{slug} without trailing slash
    $page_canonical  = 'https://www.shreejipet.com/page/' . rawurlencode($cp_slug);
    $page_meta_title = !empty($pageData['meta_title'])
        ? trim((string) $pageData['meta_title'])
        : ($cp_title . ' | Shreeji Pet & Polymers (ShreejiPET®)');

    $plain_body = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) ($pageData['content'] ?? '')), ENT_QUOTES, 'UTF-8')));
    $page_meta_desc = !empty($pageData['meta_desc'])
        ? trim((string) $pageData['meta_desc'])
        : ($plain_body !== '' ? mb_strimwidth($plain_body, 0, 160, '...') : ($cp_title . ' — 100% ISO Virgin Food-Grade PET Jars, Bottles, Preforms & Caps by ShreejiPET®, MIDC Amravati.'));

    $page_meta_key = !empty($pageData['meta_key'])
        ? trim((string) $pageData['meta_key'])
        : ($cp_title . ', ShreejiPET Amravati, PET Jars 5 kg, PET Bottles Manufacturer Maharashtra');

    $raw_schema = trim((string) ($pageData['schema_markup'] ?? ''));
    if ($raw_schema !== '') {
        $page_schema = (stripos($raw_schema, '<script') !== false)
            ? $raw_schema
            : ('<script type="application/ld+json">' . $raw_schema . '</script>');
    } else {
        $autoSchema = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'WebPage',
                    '@id'         => $page_canonical . '#webpage',
                    'url'         => $page_canonical,
                    'name'        => $cp_title,
                    'description' => $page_meta_desc,
                    'inLanguage'  => 'en-IN',
                    'isPartOf'    => ['@id' => 'https://www.shreejipet.com/#website'],
                ],
                [
                    '@type'           => 'BreadcrumbList',
                    '@id'             => $page_canonical . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.shreejipet.com/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://www.shreejipet.com/location/'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $cp_bc, 'item' => $page_canonical],
                    ],
                ],
            ],
        ];
        $page_schema = '<script type="application/ld+json">' . json_encode($autoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }
} else {
    http_response_code(404);
    $page_canonical  = 'https://www.shreejipet.com/location/';
    $page_meta_title = 'Page Not Found | Shreeji Pet & Polymers (ShreejiPET®)';
    $page_meta_desc  = 'The requested location or information page could not be found. Browse all ShreejiPET® supply locations and PET packaging products.';
}

include 'includes/header.php';

// Fetch Sidebar Recent Blogs & Other Active Custom Pages
$other_pages  = [];
$recent_blogs = [];

if ($pageData !== null && isset($conn) && $conn instanceof mysqli) {
    $opStmt = $conn->prepare("SELECT `id`, `page_title`, `breadcrumb_title`, `slug_url`, `meta_desc`, `content`
                              FROM `custom_pages`
                              WHERE `status` = 1 AND `slug_url` IS NOT NULL AND TRIM(`slug_url`) <> '' AND `id` != ?
                              ORDER BY `id` DESC
                              LIMIT 6");
    if ($opStmt) {
        $opStmt->bind_param('i', $cp_id);
        $opStmt->execute();
        $opRes = $opStmt->get_result();
        while ($opRes && $opRow = $opRes->fetch_assoc()) {
            $other_pages[] = $opRow;
        }
        $opStmt->close();
    }

    $rbRes = $conn->query("SELECT `blog_id`, `title`, `slug`, `category`, `image`, `gradient_class`, `icon_class`, `created_at`
                           FROM `blogs`
                           WHERE `status` = 1
                           ORDER BY `created_at` DESC, `blog_id` DESC
                           LIMIT 3");
    if ($rbRes) {
        while ($rbRow = $rbRes->fetch_assoc()) {
            $rbRow['resolved_image'] = shreeji_img_url($rbRow['image'] ?? '', 'blogs');
            $rbRow['resolved_url']   = $site . 'blog/' . rawurlencode((string) $rbRow['slug']);
            $rbRow['resolved_date']  = !empty($rbRow['created_at']) ? date('d M Y', strtotime($rbRow['created_at'])) : date('d M Y');
            $recent_blogs[] = $rbRow;
        }
    }
}
?>

  <!-- Reading Progress Bar -->
  <div class="fixed top-0 left-0 right-0 z-50 h-1 bg-transparent pointer-events-none" aria-hidden="true">
    <div id="readProgressBar" class="h-full w-0 bg-gradient-to-r from-brand-sky via-brand-indigo to-brand-red transition-[width] duration-75"></div>
  </div>

  <!-- Rich Custom Page Typography -->
  <style>
    .custom-prose { color: #334155; font-size: 1rem; line-height: 1.82; }
    .custom-prose p { margin-bottom: 1.15rem; }
    .custom-prose h2 { font-family: 'Plus Jakarta Sans', sans-serif; color: #28328C; font-weight: 800; font-size: 1.5rem; line-height: 1.3; margin-top: 2rem; margin-bottom: 0.75rem; scroll-margin-top: 6.5rem; }
    .custom-prose h3 { font-family: 'Plus Jakarta Sans', sans-serif; color: #1A2163; font-weight: 800; font-size: 1.2rem; line-height: 1.35; margin-top: 1.5rem; margin-bottom: 0.6rem; }
    .custom-prose h4 { font-family: 'Plus Jakarta Sans', sans-serif; color: #28328C; font-weight: 700; font-size: 1.08rem; margin-top: 1.3rem; margin-bottom: 0.5rem; }
    .custom-prose ul { list-style-type: disc; padding-left: 1.4rem; margin-bottom: 1.25rem; }
    .custom-prose ol { list-style-type: decimal; padding-left: 1.4rem; margin-bottom: 1.25rem; }
    .custom-prose li { margin-bottom: 0.45rem; }
    .custom-prose a { color: #28328C; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
    .custom-prose a:hover { color: #D9232A; }
    .custom-prose strong { color: #1E293B; font-weight: 700; }
    .custom-prose blockquote { border-left: 4px solid #0095DA; background: #F8FAFC; padding: 1rem 1.25rem; border-radius: 0 0.75rem 0.75rem 0; margin: 1.4rem 0; }
    .custom-prose img { border-radius: 1rem; margin: 1.4rem auto; max-width: 100%; height: auto; border: 1px solid #E2E8F0; }
    .custom-prose table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; font-size: 0.9rem; }
    .custom-prose thead th { background: #28328C; color: #FFFFFF; font-weight: 700; text-align: left; padding: 0.75rem 1rem; border: 1px solid #1A2163; white-space: nowrap; }
    .custom-prose tbody td { padding: 0.7rem 1rem; border: 1px solid #E2E8F0; background: #FFFFFF; }
    .custom-prose tbody tr:nth-child(even) td { background: #F8FAFC; }
  </style>

<?php if ($pageData === null): ?>

  <!-- =========================================================
       CUSTOM PAGE NOT FOUND (404 STATE)
       ========================================================= -->
  <section class="py-24 bg-brand-slate">
    <div class="max-w-2xl mx-auto px-4 text-center">
      <div class="w-20 h-20 mx-auto rounded-3xl bg-white border border-brand-border shadow-soft flex items-center justify-center text-brand-red mb-6">
        <i class="fa-solid fa-map-pin text-3xl"></i>
      </div>
      <span class="text-xs font-bold uppercase tracking-widest text-brand-red">404 • Page Not Found</span>
      <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-brand-indigo mt-2">
        Requested Supply Page Is Unavailable
      </h1>
      <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
        The location or trade information page you requested is not available. Browse all active ShreejiPET® supply locations or explore our full PET packaging catalogue.
      </p>
      <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
        <a href="<?php echo shreeji_e($site . 'location/'); ?>" class="bg-brand-indigo hover:bg-brand-dark text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow transition">
          <i class="fa-solid fa-map-location-dot mr-1.5"></i> All Supply Locations
        </a>
        <a href="<?php echo shreeji_e($site . 'products/'); ?>" class="bg-white border border-brand-border hover:border-brand-indigo text-brand-indigo font-bold text-sm px-6 py-3.5 rounded-xl transition">
          Browse All Products
        </a>
      </div>
    </div>
  </section>

<?php else:
    $share_url_enc   = rawurlencode($canonical_url);
    $share_title_enc = rawurlencode($cp_title . ' — ShreejiPET®');
    $wa_page_msg     = rawurlencode("Hello {$site_contact['company_name']}, I checked your page \"{$cp_title}\" and want direct factory bulk rates for PET packaging.");
    $contact_email_display = !empty($site_contact['contact_email']) ? $site_contact['contact_email'] : ($site_contact['email'] ?: 'info@shreejipet.com');
?>

  <!-- =========================================================
       1. CUSTOM PAGE HERO & BREADCRUMB
       ========================================================= -->
  <section class="relative bg-gradient-to-br from-brand-dark via-brand-indigo to-[#1d2e82] text-white overflow-hidden">
    <div class="absolute inset-0 hero-pattern pointer-events-none"></div>
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-brand-sky/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-sky-200 font-medium mb-5" aria-label="Breadcrumb">
        <a href="<?php echo shreeji_e($site); ?>" class="hover:text-white transition">Home</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
        <a href="<?php echo shreeji_e($site . 'location/'); ?>" class="hover:text-white transition">Locations</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
        <span class="text-white font-semibold truncate max-w-[260px] sm:max-w-md"><?php echo shreeji_e($cp_bc); ?></span>
      </nav>

      <div class="max-w-4xl space-y-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
          <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur border border-white/20 text-white px-3.5 py-1 rounded-full">
            <i class="fa-solid fa-location-dot text-brand-sky"></i> Direct Factory Supply Page
          </span>
          <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 px-3.5 py-1 rounded-full">
            <i class="fa-solid fa-file-invoice"></i> GST &amp; E-Way Bill Dispatch
          </span>
        </div>

        <h1 class="font-heading text-2xl sm:text-4xl lg:text-[42px] font-extrabold leading-[1.18] tracking-tight text-white">
          <?php echo shreeji_e($cp_title); ?>
        </h1>

        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-white/15">
          <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-sky-100">
            <span class="inline-flex items-center gap-2">
              <i class="fa-solid fa-industry text-brand-sky"></i>
              <strong><?php echo shreeji_e($site_contact['company_name']); ?></strong> — MIDC Amravati
            </span>
            <a href="tel:+91<?php echo shreeji_e($site_phone_digits); ?>" class="inline-flex items-center gap-1.5 font-bold text-white hover:text-sky-300 transition">
              <i class="fa-solid fa-phone text-brand-sky text-xs"></i>
              <?php echo shreeji_e($site_phone_pretty); ?>
            </a>
          </div>

          <!-- Share Icons -->
          <div class="flex items-center gap-2">
            <span class="text-xs text-sky-200 font-semibold mr-1">Share:</span>
            <a href="https://wa.me/?text=<?php echo $share_title_enc . '%20' . $share_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-[#25D366] text-white flex items-center justify-center transition"><i class="fa-brands fa-whatsapp text-sm"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-brand-sky text-white flex items-center justify-center transition"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-brand-sky text-white flex items-center justify-center transition"><i class="fa-brands fa-facebook-f text-xs"></i></a>
            <button type="button" id="copyCustomPageLink" aria-label="Copy Page Link" title="Copy Page Link" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-brand-red text-white flex items-center justify-center transition"><i class="fa-solid fa-link text-xs"></i></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. QUICK TRADE ASSURANCE STRIP
       ========================================================= -->
  <div class="bg-white border-b border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs sm:text-sm font-semibold text-brand-indigo">
      <div class="flex items-center gap-2.5"><i class="fa-solid fa-leaf text-emerald-600"></i><span>ISO Specified Virgin Food PET</span></div>
      <div class="flex items-center gap-2.5"><i class="fa-solid fa-jar text-brand-red"></i><span>Jars up to 5 kg &amp; 120mm Neck</span></div>
      <div class="flex items-center gap-2.5"><i class="fa-solid fa-gears text-brand-sky"></i><span>Matched Preforms &amp; Caps</span></div>
      <div class="flex items-center gap-2.5"><i class="fa-solid fa-truck-fast text-brand-indigo"></i><span>Direct MIDC Amravati Dispatch</span></div>
    </div>
  </div>

  <!-- =========================================================
       3. MAIN 2-COLUMN CONTENT + STICKY B2B SIDEBAR
       ========================================================= -->
  <section class="py-12 sm:py-16 bg-brand-slate">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- LEFT 8 COLS: MAIN DYNAMIC HTML CONTENT -->
        <div class="lg:col-span-8 space-y-8">
          <article class="bg-white rounded-3xl border border-brand-border shadow-card p-6 sm:p-9 lg:p-10">
            <div id="customPageContent" class="custom-prose">
              <?php echo $pageData['content']; ?>
            </div>
          </article>

          <!-- Direct Manufacturer Trust & Quote Box -->
          <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-card flex flex-col sm:flex-row items-start gap-5">
            <div class="w-14 h-14 rounded-2xl bg-brand-indigo text-white flex items-center justify-center shrink-0 shadow">
              <i class="fa-solid fa-handshake text-2xl"></i>
            </div>
            <div class="space-y-2.5 flex-1">
              <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-brand-sky bg-brand-sky/10 px-3 py-1 rounded-full">
                Direct Factory Pricing • Zero Middlemen
              </span>
              <h2 class="font-heading text-xl sm:text-2xl font-extrabold text-brand-indigo">
                Source 100% Food-Grade PET Packaging Directly From ShreejiPET®
              </h2>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Connect directly with <strong><?php echo shreeji_e($site_contact['name']); ?> (<?php echo shreeji_e($site_contact['designation']); ?>)</strong> at our MIDC Amravati plant for factory-direct quotations, physical samples, matched tamper-evident caps, and clean GST + E-Way bill dispatch.
              </p>
              <div class="flex flex-wrap gap-3 pt-2">
                <button type="button" onclick="openQuoteModal(<?php echo shreeji_e(json_encode($cp_bc)); ?>)" class="inline-flex items-center gap-2 bg-brand-red hover:bg-brand-redHover text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow transition">
                  <i class="fa-solid fa-file-invoice"></i> Request Bulk Quotation
                </button>
                <a href="https://wa.me/<?php echo shreeji_e($site_wa_full); ?>?text=<?php echo $wa_page_msg; ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow transition">
                  <i class="fa-brands fa-whatsapp text-base"></i> WhatsApp <?php echo shreeji_e($site_wp_digits); ?>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT 4 COLS: STICKY SIDEBAR -->
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

          <!-- 1. Auto Table of Contents (Populated via JS if >= 2 H2s exist) -->
          <div id="cpTocCard" class="hidden bg-white rounded-3xl border border-brand-border p-6 shadow-card">
            <h3 class="font-heading font-extrabold text-brand-indigo text-base pb-3 border-b border-brand-border flex items-center gap-2">
              <i class="fa-solid fa-list-ul text-brand-sky text-sm"></i>
              <span>Quick Page Sections</span>
            </h3>
            <ul id="cpTocList" class="mt-3 space-y-2 text-xs sm:text-sm font-medium text-slate-700"></ul>
          </div>

          <!-- 2. Direct Bulk Quote Form (AJAX -> submit-enquiry.php -> `inquiries`) -->
          <div class="bg-white rounded-3xl border border-brand-border shadow-soft overflow-hidden">
            <div class="bg-gradient-to-r from-brand-indigo to-brand-dark p-5 text-white">
              <span class="text-[10px] font-bold uppercase tracking-widest text-sky-300">Fast Written Quote</span>
              <h3 class="font-heading text-lg font-extrabold mt-0.5">Get Direct Factory Rates</h3>
              <p class="text-xs text-slate-200 mt-1">Share your container size, neck finish &amp; delivery city for quick pricing.</p>
            </div>

            <form id="customPageQuoteForm" action="submit-enquiry.php" method="POST" class="p-5 space-y-3.5">
              <input type="hidden" name="source" value="contact_form" />
              <input type="hidden" name="category" value="<?php echo shreeji_e($cp_bc); ?>" />

              <div>
                <input id="cpName" name="full_name" type="text" required placeholder="Your Full Name *" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky" />
              </div>
              <div>
                <input id="cpCompany" name="company_name" type="text" placeholder="Company / Brand Name" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky" />
              </div>
              <div>
                <input id="cpPhone" name="mobile" type="tel" required pattern="[0-9]{10}" maxlength="10" placeholder="10-Digit Mobile / WhatsApp *" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky" />
              </div>
              <div>
                <input id="cpCity" name="city" type="text" placeholder="Delivery City (e.g. Amravati, Nagpur)" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky" />
              </div>
              <div>
                <select name="quantity" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky">
                  <option value="1,000 – 5,000 Pieces">1,000 – 5,000 Pieces</option>
                  <option value="5,000 – 25,000 Pieces">5,000 – 25,000 Pieces</option>
                  <option value="25,000 – 1,00,000 Pieces">25,000 – 1,00,000 Pieces</option>
                  <option value="1,00,000+ Pieces (Monthly Contract)">1,00,000+ Pieces (Monthly Contract)</option>
                </select>
              </div>
              <div>
                <textarea name="message" rows="2" placeholder="Required jars/bottles, neck size & delivery details..." class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-sky"></textarea>
              </div>

              <div id="cpQuoteFeedback" class="hidden rounded-xl p-3 text-xs font-semibold"></div>

              <button id="cpSubmitBtn" type="submit" class="w-full bg-brand-red hover:bg-brand-redHover text-white font-bold text-sm py-3 rounded-xl shadow transition">
                <i class="fa-solid fa-paper-plane mr-1.5"></i> Request Bulk Rate
              </button>
            </form>
          </div>

          <!-- 3. Dynamic Product Categories -->
          <?php if (!empty($nav_categories)): ?>
          <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-card">
            <h3 class="font-heading font-extrabold text-brand-indigo text-base pb-3 border-b border-brand-border flex items-center gap-2">
              <i class="fa-solid fa-boxes-stacked text-brand-sky text-sm"></i>
              <span>PET Packaging Categories</span>
            </h3>
            <ul class="mt-3 space-y-1.5">
              <?php foreach ($nav_categories as $sCat):
                  $sCatUrl = $site . 'category/' . rawurlencode((string) $sCat['slug_url']) . '/';
              ?>
              <li>
                <a href="<?php echo shreeji_e($sCatUrl); ?>" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition">
                  <span class="inline-flex items-center gap-2.5 truncate">
                    <i class="<?php echo shreeji_e($sCat['icon_class'] ?: 'fa-solid fa-box'); ?> text-brand-sky w-4 text-center"></i>
                    <span class="truncate"><?php echo shreeji_e($sCat['categories']); ?></span>
                  </span>
                  <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <!-- 4. Recent Packaging Blogs -->
          <?php if (!empty($recent_blogs)): ?>
          <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-card">
            <h3 class="font-heading font-extrabold text-brand-indigo text-base pb-3 border-b border-brand-border flex items-center gap-2">
              <i class="fa-regular fa-newspaper text-brand-red text-sm"></i>
              <span>Recent Packaging Guides</span>
            </h3>
            <div class="mt-3 divide-y divide-brand-border">
              <?php foreach ($recent_blogs as $rb): ?>
              <a href="<?php echo shreeji_e($rb['resolved_url']); ?>" class="group flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?php echo shreeji_e($rb['gradient_class'] ?: 'from-brand-indigo to-brand-sky'); ?> text-white flex items-center justify-center shrink-0 overflow-hidden">
                  <?php if ($rb['resolved_image'] !== ''): ?>
                    <img src="<?php echo shreeji_e($rb['resolved_image']); ?>" alt="<?php echo shreeji_e($rb['title']); ?>" class="w-full h-full object-cover" loading="lazy" />
                  <?php else: ?>
                    <i class="fa-solid <?php echo shreeji_e($rb['icon_class'] ?: 'fa-shield-halved'); ?>"></i>
                  <?php endif; ?>
                </div>
                <div class="min-w-0">
                  <strong class="block text-xs sm:text-sm font-heading font-bold text-brand-charcoal group-hover:text-brand-red leading-snug line-clamp-2 transition">
                    <?php echo shreeji_e($rb['title']); ?>
                  </strong>
                  <small class="text-[11px] text-slate-400 mt-0.5 block"><?php echo shreeji_e($rb['resolved_date']); ?></small>
                </div>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- 5. Direct Founder Contact Card -->
          <div class="bg-brand-dark text-white rounded-3xl p-6 shadow-lg space-y-3.5">
            <div class="flex items-center gap-3.5">
              <span class="w-11 h-11 rounded-2xl bg-white/10 text-brand-sky flex items-center justify-center shrink-0">
                <i class="fa-solid fa-user-tie text-lg"></i>
              </span>
              <div>
                <div class="text-[10px] uppercase tracking-widest text-sky-300 font-bold">Direct Plant Support</div>
                <div class="font-heading font-extrabold text-base"><?php echo shreeji_e($site_contact['name']); ?></div>
                <div class="text-xs text-slate-300"><?php echo shreeji_e($site_contact['company_name']); ?> • MIDC Amravati</div>
              </div>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
              Call or email directly for bulk price sheets, physical container samples, or custom moulding requirements.
            </p>
            <div class="pt-1 space-y-2 text-xs font-semibold">
              <a href="tel:+91<?php echo shreeji_e($site_phone_digits); ?>" class="flex items-center gap-2 text-white hover:text-sky-300 transition">
                <i class="fa-solid fa-phone text-brand-sky w-4"></i> <?php echo shreeji_e($site_phone_pretty); ?>
              </a>
              <a href="mailto:<?php echo shreeji_e($contact_email_display); ?>" class="flex items-center gap-2 text-white hover:text-sky-300 transition break-all">
                <i class="fa-regular fa-envelope text-brand-sky w-4"></i> <?php echo shreeji_e($contact_email_display); ?>
              </a>
            </div>
          </div>

        </aside>
      </div>
    </div>
  </section>

  <!-- =========================================================
       4. OTHER SUPPLY LOCATIONS / CUSTOM PAGES (DYNAMIC)
       ========================================================= -->
  <?php if (!empty($other_pages)): ?>
  <section class="py-14 sm:py-16 bg-white border-t border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-brand-red">Explore More Trade Pages</span>
          <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-indigo mt-1">
            Other Supply Locations &amp; Information Pages
          </h2>
        </div>
        <a href="<?php echo shreeji_e($site . 'location/'); ?>" class="text-sm font-bold text-brand-indigo hover:text-brand-red transition inline-flex items-center gap-2">
          <span>View All Locations</span>
          <i class="fa-solid fa-arrow-right-long"></i>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach (array_slice($other_pages, 0, 3) as $oIdx => $op):
            $oTitle = trim((string) ($op['breadcrumb_title'] ?? '')) ?: trim((string) ($op['page_title'] ?? 'Supply Page'));
            $oPlain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) ($op['content'] ?? '')), ENT_QUOTES, 'UTF-8')));
            $oDesc  = !empty($op['meta_desc']) ? mb_strimwidth(trim((string) $op['meta_desc']), 0, 140, '...') : ($oPlain ? mb_strimwidth($oPlain, 0, 140, '...') : 'Direct factory bulk PET packaging supply from ShreejiPET®, MIDC Amravati.');
            $oUrl   = $site . 'page/' . rawurlencode(trim((string) $op['slug_url']));
            $topAcc = ($oIdx % 2 === 1) ? 'border-t-brand-sky' : 'border-t-brand-indigo';
        ?>
        <article class="group bg-white rounded-3xl border border-brand-border border-t-4 <?php echo $topAcc; ?> p-6 shadow-card hover:shadow-xl transition flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="w-10 h-10 rounded-xl bg-brand-indigo/10 text-brand-indigo group-hover:bg-brand-indigo group-hover:text-white flex items-center justify-center transition">
                <i class="fa-solid fa-location-dot"></i>
              </span>
              <span class="text-[10px] font-bold uppercase tracking-wider bg-brand-slate text-brand-indigo px-2.5 py-1 rounded-full">Supply Location</span>
            </div>
            <h3 class="font-heading font-extrabold text-brand-indigo group-hover:text-brand-red text-base leading-snug transition">
              <a href="<?php echo shreeji_e($oUrl); ?>"><?php echo shreeji_e($oTitle); ?></a>
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed line-clamp-3"><?php echo shreeji_e($oDesc); ?></p>
          </div>
          <div class="mt-5 pt-4 border-t border-brand-border flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400">ShreejiPET®</span>
            <a href="<?php echo shreeji_e($oUrl); ?>" class="text-xs font-bold text-brand-indigo hover:text-brand-red transition inline-flex items-center gap-1.5">
              <span>View Details</span>
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Reading Progress, Auto TOC, Copy Link & Sidebar Form AJAX -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Reading Progress Bar
      const bar = document.getElementById('readProgressBar');
      if (bar) {
        window.addEventListener('scroll', () => {
          const h = document.documentElement;
          const max = h.scrollHeight - h.clientHeight;
          bar.style.width = (max > 0 ? Math.min(100, (h.scrollTop / max) * 100) : 0) + '%';
        }, { passive: true });
      }

      // 2. Auto Table of Contents + Responsive Tables
      const prose   = document.getElementById('customPageContent');
      const tocCard = document.getElementById('cpTocCard');
      const tocList = document.getElementById('cpTocList');
      if (prose) {
        prose.querySelectorAll('table').forEach(tbl => {
          const wrap = document.createElement('div');
          wrap.className = 'overflow-x-auto rounded-xl border border-brand-border my-4';
          tbl.parentNode.insertBefore(wrap, tbl);
          wrap.appendChild(tbl);
        });

        const h2s = prose.querySelectorAll('h2');
        if (h2s.length >= 2 && tocCard && tocList) {
          h2s.forEach((h, i) => {
            const text = h.textContent.trim();
            if (!text) return;
            const id = 'cp-sec-' + (i + 1);
            h.id = id;
            const li = document.createElement('li');
            const a  = document.createElement('a');
            a.href = '#' + id;
            a.className = 'flex items-start gap-2 hover:text-brand-indigo transition';
            a.innerHTML = '<i class="fa-solid fa-chevron-right text-[10px] text-brand-sky mt-1.5 shrink-0"></i><span>' + escapeHtml(text) + '</span>';
            li.appendChild(a);
            tocList.appendChild(li);
          });
          if (tocList.children.length > 0) tocCard.classList.remove('hidden');
        }
      }

      // 3. Copy Page Link
      const copyBtn = document.getElementById('copyCustomPageLink');
      if (copyBtn) {
        copyBtn.addEventListener('click', () => {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(window.location.href).then(() => {
              copyBtn.innerHTML = '<i class="fa-solid fa-check text-xs"></i>';
              if (typeof showToast === 'function') showToast('Page link copied!');
              setTimeout(() => { copyBtn.innerHTML = '<i class="fa-solid fa-link text-xs"></i>'; }, 1800);
            }).catch(() => {});
          }
        });
      }

      // 4. Sidebar Quick Bulk Quote Form -> AJAX to submit-enquiry.php
      const cpForm = document.getElementById('customPageQuoteForm');
      if (cpForm) {
        cpForm.addEventListener('submit', async e => {
          e.preventDefault();
          const name  = document.getElementById('cpName').value.trim();
          const phone = document.getElementById('cpPhone').value.trim();
          const fb    = document.getElementById('cpQuoteFeedback');
          const btn   = document.getElementById('cpSubmitBtn');

          if (!/^\d{10}$/.test(phone)) {
            fb.className = 'rounded-xl p-3 text-xs font-semibold bg-red-50 text-brand-red border border-red-200';
            fb.textContent = 'Please enter a valid 10-digit Indian mobile number.';
            return;
          }

          const origHtml = btn.innerHTML;
          btn.disabled = true;
          btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Sending...';

          try {
            const resp = await fetch('submit-enquiry.php', { method: 'POST', body: new FormData(cpForm) });
            const data = await resp.json();
            if (resp.ok && data.status === 'success') {
              fb.className = 'rounded-xl p-3 text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200';
              fb.innerHTML = `<i class="fa-solid fa-circle-check mr-1"></i>Thank you, ${escapeHtml(name)}! Enquiry (#${escapeHtml(data.inquiry_id)}) logged. We will reach out on +91 ${escapeHtml(phone)}.`;
              if (typeof showToast === 'function') showToast('Bulk enquiry saved successfully!');
              cpForm.reset();
            } else {
              fb.className = 'rounded-xl p-3 text-xs font-semibold bg-red-50 text-brand-red border border-red-200';
              fb.textContent = data.message || 'Unable to submit enquiry.';
            }
          } catch (err) {
            fb.className = 'rounded-xl p-3 text-xs font-semibold bg-red-50 text-brand-red border border-red-200';
            fb.textContent = 'Network error. Please try WhatsApp or call directly.';
          } finally {
            btn.disabled = false;
            btn.innerHTML = origHtml;
          }
        });
      }
    });
  </script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
