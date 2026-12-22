<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Dynamic Supply Locations & Custom Pages Directory
 * Clean URL via .htaccess: /location/ -> location.php
 * - Lists every active custom page from `custom_pages` (`status = 1`) in card format
 * - Clean links to /page/{slug} matching .htaccess rules
 * - Live search filter + MIDC Amravati Dispatch Hub snapshot + B2B Trust Band
 */
$page_canonical = 'https://www.shreejipet.com/location/';
$page_schema    = '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"CollectionPage","@id":"https://www.shreejipet.com/location/#collectionpage","url":"https://www.shreejipet.com/location/","name":"B2B Supply Locations & Custom Pages | Shreeji Pet & Polymers (ShreejiPET®)","description":"Explore all Maharashtra and Pan-India B2B supply locations and custom PET packaging pages published by Shreeji Pet & Polymers, MIDC Amravati.","inLanguage":"en-IN"},{"@type":"BreadcrumbList","@id":"https://www.shreejipet.com/location/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://www.shreejipet.com/"},{"@type":"ListItem","position":2,"name":"Locations","item":"https://www.shreejipet.com/location/"}]}]}</script>';

include 'includes/header.php';

// Fetch all active custom pages dynamically from `custom_pages`
$custom_pages = [];
if (isset($conn) && $conn instanceof mysqli) {
    $cpRes = $conn->query("SELECT `id`, `page_title`, `breadcrumb_title`, `slug_url`, `content`, `meta_title`, `meta_desc`, `created_at`
                           FROM `custom_pages`
                           WHERE `status` = 1 AND `slug_url` IS NOT NULL AND TRIM(`slug_url`) <> ''
                           ORDER BY `id` DESC");
    if ($cpRes) {
        while ($row = $cpRes->fetch_assoc()) {
            $slug      = trim((string) $row['slug_url']);
            $bcTitle   = trim((string) ($row['breadcrumb_title'] ?? ''));
            $fullTitle = trim((string) ($row['page_title'] ?? ''));
            $cardTitle = $bcTitle !== '' ? $bcTitle : ($fullTitle !== '' ? $fullTitle : 'PET Packaging Supply');
            $plainBody = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) ($row['content'] ?? '')), ENT_QUOTES, 'UTF-8')));

            $cardDesc = trim((string) ($row['meta_desc'] ?? ''));
            if ($cardDesc === '') {
                $cardDesc = $plainBody !== ''
                    ? mb_strimwidth($plainBody, 0, 160, '...')
                    : 'Direct factory bulk supply of 100% ISO specified Virgin Food-Grade PET Jars (up to 5 kg & 120mm neck), Bottles, Preforms & Caps from MIDC Amravati.';
            } else {
                $cardDesc = mb_strimwidth($cardDesc, 0, 160, '...');
            }

            $custom_pages[] = [
                'id'         => (int) $row['id'],
                'card_title' => $cardTitle,
                'full_title' => $fullTitle !== '' ? $fullTitle : $cardTitle,
                'slug'       => $slug,
                'url'        => $site . 'page/' . rawurlencode($slug),
                'desc'       => $cardDesc,
                'search'     => mb_strtolower(implode(' ', [$cardTitle, $fullTitle, $cardDesc, $slug])),
            ];
        }
    }
}

$total_locations = count($custom_pages);
$wa_loc_msg = rawurlencode("Hello {$site_contact['company_name']}, I want direct factory rates and transport details for bulk PET Jars, Bottles, Preforms or Caps to my city.");
?>

  <!-- =========================================================
       1. LOCATION DIRECTORY HERO & DISPATCH HUB SNAPSHOT
       ========================================================= -->
  <section class="relative bg-gradient-to-br from-brand-dark via-brand-indigo to-[#1d2e82] text-white overflow-hidden">
    <div class="absolute inset-0 hero-pattern pointer-events-none"></div>
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-brand-sky/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-brand-red/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 lg:py-20">
      <nav class="flex items-center gap-2 text-xs sm:text-sm text-sky-200 font-medium mb-5" aria-label="Breadcrumb">
        <a href="<?php echo shreeji_e($site); ?>" class="hover:text-white transition">Home</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
        <span class="text-white font-semibold">Supply Locations &amp; Pages</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <!-- Left Content + Live Search -->
        <div class="lg:col-span-7 space-y-5">
          <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-3.5 py-1 text-xs font-semibold text-sky-100">
              <i class="fa-solid fa-map-location-dot text-brand-sky"></i>
              <?php echo $total_locations; ?> Active Supply Page<?php echo $total_locations === 1 ? '' : 's'; ?>
            </span>
            <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 border border-emerald-400/30 rounded-full px-3.5 py-1 text-xs font-semibold text-emerald-200">
              <i class="fa-solid fa-truck-fast"></i> Maharashtra &amp; Pan-India Dispatch
            </span>
          </div>

          <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] tracking-tight text-white">
            B2B <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 via-white to-sky-200">Supply Locations</span> &amp; Trade Pages
          </h1>

          <p class="text-slate-200 text-sm sm:text-base lg:text-[17px] leading-relaxed max-w-2xl">
            Browse all city-wise PET packaging supply pages and B2B trade hubs published by <strong><?php echo shreeji_e($site_contact['company_name']); ?> (ShreejiPET®)</strong>. From our MIDC Amravati moulding unit, we dispatch 100% Virgin Food-Grade PET Jars, Bottles, Preforms &amp; Caps across Maharashtra and India.
          </p>

          <!-- Live Search Input -->
          <div class="relative max-w-xl pt-1">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 mt-0.5"></i>
            <input
              type="search"
              id="locSearchInput"
              placeholder="Search city, state, or packaging page (e.g. Amravati, Nagpur, PET Jars)..."
              aria-label="Search supply locations and custom pages"
              class="w-full pl-11 pr-10 py-3.5 rounded-xl bg-white text-brand-charcoal text-sm placeholder:text-slate-400 shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-sky transition"
            />
            <button type="button" id="clearLocSearchBtn" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-red p-1 mt-0.5" aria-label="Clear search">
              <i class="fa-solid fa-circle-xmark"></i>
            </button>
          </div>
        </div>

        <!-- Right Dispatch Network Card -->
        <div class="lg:col-span-5">
          <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-4 border-b border-white/15">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-sky-300">Direct Factory Logistics</span>
                <h2 class="font-heading text-xl font-extrabold text-white mt-0.5">MIDC Amravati Dispatch Hub</h2>
              </div>
              <span class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-brand-sky shrink-0">
                <i class="fa-solid fa-industry"></i>
              </span>
            </div>

            <ul class="mt-4 divide-y divide-white/10 text-xs sm:text-sm">
              <li class="py-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-location-dot text-brand-sky w-4"></i> Plant Origin</span>
                <strong class="text-white text-right">B-14, MIDC Amravati - 444607</strong>
              </li>
              <li class="py-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-jar text-brand-sky w-4"></i> Core Range</span>
                <strong class="text-white text-right">PET Jars, Bottles, Preforms &amp; Caps</strong>
              </li>
              <li class="py-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-ruler-combined text-brand-sky w-4"></i> Neck Sizes</span>
                <strong class="text-white text-right">28mm up to 120mm (Up to 5 kg)</strong>
              </li>
              <li class="py-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-truck text-brand-sky w-4"></i> Dispatch Mode</span>
                <strong class="text-white text-right">Part-Load &amp; Full Truck Supply</strong>
              </li>
              <li class="py-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-file-invoice text-emerald-300 w-4"></i> GST Verified</span>
                <strong class="font-mono text-xs text-emerald-200 text-right"><?php echo shreeji_e($site_contact['gst_number']); ?></strong>
              </li>
              <li class="pt-2.5 flex items-center justify-between gap-3">
                <span class="text-slate-300 flex items-center gap-2"><i class="fa-solid fa-phone-volume text-brand-sky w-4"></i> Sales Desk</span>
                <a href="tel:+91<?php echo shreeji_e($site_phone_digits); ?>" class="font-bold text-white hover:text-sky-300 text-right transition"><?php echo shreeji_e($site_phone_pretty); ?></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. DYNAMIC CUSTOM PAGES CARD GRID (`custom_pages`)
       ========================================================= -->
  <section id="locations-list" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 pb-5 border-b border-brand-border">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-brand-red">Explore Our Supply Network</span>
          <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-indigo mt-1">
            All Published Locations &amp; Trade Pages
          </h2>
        </div>
        <span class="text-xs font-semibold text-brand-indigo bg-brand-indigo/10 px-3.5 py-2 rounded-xl whitespace-nowrap self-start sm:self-auto">
          Showing <strong id="locVisibleCount"><?php echo $total_locations; ?></strong> Page<?php echo $total_locations === 1 ? '' : 's'; ?>
        </span>
      </div>

      <?php if ($total_locations > 0): ?>
      <div id="locGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($custom_pages as $idx => $cp):
            $isAlt = ($idx % 2 === 1);
            $iconBg = $isAlt ? 'bg-brand-sky/10 text-brand-sky group-hover:bg-brand-sky' : 'bg-brand-indigo/10 text-brand-indigo group-hover:bg-brand-indigo';
            $topAccent = $isAlt ? 'border-t-brand-sky' : 'border-t-brand-indigo';
        ?>
        <article
          data-loc-card
          data-search="<?php echo shreeji_e($cp['search']); ?>"
          class="group bg-white rounded-3xl border border-brand-border border-t-4 <?php echo $topAccent; ?> shadow-card hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 p-6 flex flex-col justify-between"
        >
          <div>
            <div class="flex items-center justify-between gap-3 mb-4">
              <span class="w-11 h-11 rounded-2xl <?php echo $iconBg; ?> group-hover:text-white flex items-center justify-center transition shrink-0">
                <i class="fa-solid fa-location-dot text-lg"></i>
              </span>
              <span class="text-[10px] font-bold uppercase tracking-wider bg-brand-slate text-brand-indigo border border-brand-border px-2.5 py-1 rounded-full">
                B2B Supply Hub
              </span>
            </div>

            <h3 class="font-heading font-extrabold text-brand-indigo group-hover:text-brand-red text-lg leading-snug transition">
              <a href="<?php echo shreeji_e($cp['url']); ?>"><?php echo shreeji_e($cp['card_title']); ?></a>
            </h3>

            <p class="text-sm text-slate-600 mt-2.5 leading-relaxed line-clamp-3">
              <?php echo shreeji_e($cp['desc']); ?>
            </p>

            <div class="mt-4 flex flex-wrap gap-2 text-[11px] font-semibold">
              <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-lg">
                <i class="fa-solid fa-check text-[10px]"></i> ISO Virgin PET
              </span>
              <span class="inline-flex items-center gap-1 bg-brand-slate text-slate-700 border border-brand-border px-2.5 py-1 rounded-lg">
                <i class="fa-solid fa-boxes-stacked text-brand-sky text-[10px]"></i> Bulk Factory Supply
              </span>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-brand-border flex items-center justify-between gap-3">
            <span class="text-xs font-bold text-slate-500 inline-flex items-center gap-1.5">
              <i class="fa-solid fa-shield-halved text-brand-indigo"></i> ShreejiPET®
            </span>
            <a href="<?php echo shreeji_e($cp['url']); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-brand-indigo group-hover:bg-brand-red px-4 py-2 rounded-xl transition">
              <span>View Details</span>
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <!-- Empty Search Match Box -->
      <div id="locNoMatch" class="hidden text-center py-16 bg-brand-slate rounded-3xl border border-dashed border-slate-300 mt-6">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-white shadow flex items-center justify-center text-brand-red mb-4">
          <i class="fa-solid fa-map-pin text-2xl"></i>
        </div>
        <h3 class="font-heading text-xl font-bold text-brand-indigo">No matching location page found</h3>
        <p class="text-sm text-slate-600 mt-1.5 max-w-lg mx-auto">
          Even if your city is not listed above, we dispatch bulk PET Jars, Bottles, Preforms &amp; Caps across Maharashtra and India. Ask directly for delivered pricing to your city.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
          <button type="button" id="resetLocBtn" class="px-5 py-2.5 rounded-xl bg-brand-indigo hover:bg-brand-dark text-white text-sm font-semibold transition">
            Show All Pages
          </button>
          <button type="button" onclick="openQuoteModal('City Bulk Delivery Rate Request')" class="px-5 py-2.5 rounded-xl bg-brand-red hover:bg-brand-redHover text-white text-sm font-semibold transition">
            Ask Rate for Your City
          </button>
        </div>
      </div>

      <?php else: ?>
      <div class="text-center py-16 bg-brand-slate rounded-3xl border border-dashed border-slate-300">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-white shadow flex items-center justify-center text-brand-indigo mb-4">
          <i class="fa-solid fa-map-location-dot text-2xl"></i>
        </div>
        <h3 class="font-heading text-xl font-bold text-brand-indigo">Location Pages Coming Soon</h3>
        <p class="text-sm text-slate-600 mt-1.5 max-w-lg mx-auto">
          Published location and trade information pages will appear here automatically. Meanwhile, connect directly with our MIDC Amravati plant desk for bulk supply to your city.
        </p>
        <a href="<?php echo shreeji_e($site . 'contact/'); ?>" class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-red hover:bg-brand-redHover text-white text-sm font-bold shadow transition">
          <i class="fa-solid fa-paper-plane"></i> Request Bulk Quote
        </a>
      </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- =========================================================
       3. BUYER TRUST BAND (WHY SOURCE FROM MIDC AMRAVATI)
       ========================================================= -->
  <section class="py-16 sm:py-20 bg-brand-slate border-y border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-sky">Reliable Interstate B2B Supply</span>
        <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-brand-indigo mt-2">
          Why B2B Buyers Across Maharashtra &amp; India Source From ShreejiPET®
        </h2>
        <p class="text-slate-600 text-sm sm:text-base mt-2">
          Consistent resin clarity, matched cap calibration, and clean GST billing on every bulk dispatch since 2002.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-card hover:border-brand-sky transition">
          <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
            <i class="fa-solid fa-leaf text-lg"></i>
          </div>
          <h3 class="font-heading font-extrabold text-brand-indigo text-base">100% Virgin Food-Grade PET</h3>
          <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
            Strictly ISO specified BPA-free virgin resin with zero regrind mixing — safe for food, water, oil, and pharma brands.
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-card hover:border-brand-sky transition">
          <div class="w-11 h-11 rounded-xl bg-brand-indigo/10 text-brand-indigo flex items-center justify-center mb-4">
            <i class="fa-solid fa-gears text-lg"></i>
          </div>
          <h3 class="font-heading font-extrabold text-brand-indigo text-base">In-House Preforms &amp; Caps</h3>
          <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
            Both Stretch Blow-Molding &amp; Injection Moulding under one roof ensuring zero thread mismatch from 28mm to 120mm.
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-card hover:border-brand-sky transition">
          <div class="w-11 h-11 rounded-xl bg-brand-sky/10 text-brand-sky flex items-center justify-center mb-4">
            <i class="fa-solid fa-file-invoice text-lg"></i>
          </div>
          <h3 class="font-heading font-extrabold text-brand-indigo text-base">GST &amp; E-Way Bill Ready</h3>
          <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
            Smooth interstate road transport backed by clean GST Tax Invoices (<span class="font-mono font-semibold text-brand-indigo"><?php echo shreeji_e($site_contact['gst_number']); ?></span>) and E-Way bills.
          </p>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-card hover:border-brand-sky transition">
          <div class="w-11 h-11 rounded-xl bg-brand-red/10 text-brand-red flex items-center justify-center mb-4">
            <i class="fa-solid fa-user-tie text-lg"></i>
          </div>
          <h3 class="font-heading font-extrabold text-brand-indigo text-base">Direct Manufacturer Desk</h3>
          <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
            Deal directly with <?php echo shreeji_e($site_contact['name']); ?> &amp; our MIDC Amravati plant team — no middlemen margins.
          </p>
        </div>
      </div>

      <!-- Bottom Direct Trade CTA -->
      <div class="mt-14 bg-gradient-to-r from-brand-indigo via-brand-dark to-[#19286e] rounded-3xl p-7 sm:p-10 text-white flex flex-col lg:flex-row items-center justify-between gap-6 shadow-glow">
        <div class="text-center lg:text-left max-w-2xl">
          <span class="text-xs font-bold uppercase tracking-widest text-sky-300">Looking for Delivery to Your City?</span>
          <h3 class="font-heading text-2xl sm:text-3xl font-extrabold mt-1.5">Get Direct Factory Rates With Transport to Your Plant</h3>
          <p class="text-slate-200 text-sm mt-2">
            Share your delivery city, container capacity, neck size, and bulk quantity. Our MIDC Amravati sales desk will share factory-direct rates promptly.
          </p>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
          <button type="button" onclick="openQuoteModal('Bulk Supply & Transport Quote')" class="bg-brand-red hover:bg-brand-redHover text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg transition">
            <i class="fa-solid fa-paper-plane mr-1.5"></i> Request Bulk Quote
          </button>
          <a href="https://wa.me/<?php echo shreeji_e($site_wa_full); ?>?text=<?php echo $wa_loc_msg; ?>" target="_blank" rel="noopener noreferrer" class="bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm px-5 py-3.5 rounded-xl shadow-lg transition">
            <i class="fa-brands fa-whatsapp mr-1.5"></i> WhatsApp <?php echo shreeji_e($site_wp_digits); ?>
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- Live Search Filter Script for Location Cards -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const searchInput = document.getElementById('locSearchInput');
      const clearBtn    = document.getElementById('clearLocSearchBtn');
      const cards       = document.querySelectorAll('#locGrid [data-loc-card]');
      const countEl     = document.getElementById('locVisibleCount');
      const noMatchBox  = document.getElementById('locNoMatch');
      const resetBtn    = document.getElementById('resetLocBtn');

      function filterLocations() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        if (clearBtn) clearBtn.classList.toggle('hidden', q === '');
        let visible = 0;

        cards.forEach(card => {
          const hay = (card.getAttribute('data-search') || '').toLowerCase();
          const match = q === '' || hay.includes(q);
          card.classList.toggle('hidden', !match);
          if (match) visible++;
        });

        if (countEl) countEl.textContent = String(visible);
        if (noMatchBox) noMatchBox.classList.toggle('hidden', visible > 0);
      }

      if (searchInput) searchInput.addEventListener('input', filterLocations);
      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          if (searchInput) searchInput.value = '';
          filterLocations();
        });
      }
      if (resetBtn) {
        resetBtn.addEventListener('click', () => {
          if (searchInput) searchInput.value = '';
          filterLocations();
        });
      }
    });
  </script>

<?php include 'includes/footer.php'; ?>
