<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Custom 404 Error Page
 * Triggered automatically via .htaccess ErrorDocument 404 & invalid URL fallback
 */
http_response_code(404);

$page_meta_title = '404 Page Not Found | Shreeji Pet & Polymers (ShreejiPET®)';
$page_meta_desc  = 'The page you are looking for could not be found. Browse 100% Food-Grade PET Jars, Bottles, Preforms & Caps at Shreeji Pet & Polymers, MIDC Amravati.';
$page_meta_key   = '404, ShreejiPET, Shreeji Pet & Polymers Amravati';
$page_canonical  = 'https://www.shreejipet.com/';

include 'includes/header.php';

$wa_404_msg = rawurlencode("Hello {$site_contact['company_name']}, I was browsing your website and need factory-direct bulk rates for PET Jars, Bottles, Preforms or Caps.");
?>

  <!-- =========================================================
       404 HERO & QUICK NAVIGATION RECOVERY
       ========================================================= -->
  <section class="relative bg-gradient-to-b from-brand-slate via-white to-brand-slate py-16 sm:py-24 overflow-hidden">
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-brand-sky/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-brand-red/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Stylized 404 Code -->
      <div class="inline-flex items-center justify-center gap-2 font-heading text-7xl sm:text-9xl font-extrabold tracking-widest text-brand-indigo leading-none select-none">
        <span>4</span>
        <span class="text-brand-red relative inline-flex items-center justify-center">
          0
          <span class="absolute inset-0 bg-brand-red/15 rounded-full blur-2xl -z-10"></span>
        </span>
        <span>4</span>
      </div>

      <!-- Status Pills -->
      <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
        <span class="inline-flex items-center gap-1.5 bg-brand-red/10 text-brand-red text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full">
          <i class="fa-solid fa-triangle-exclamation"></i> Page Not Found
        </span>
        <span class="inline-flex items-center gap-1.5 bg-brand-indigo/10 text-brand-indigo text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full">
          <i class="fa-solid fa-compass text-brand-sky"></i> <?php echo shreeji_e($site_contact['company_name']); ?>
        </span>
      </div>

      <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-brand-indigo mt-5 leading-tight">
        Oops! Yeh Page Available Nahi Hai.
      </h1>

      <p class="text-slate-600 text-sm sm:text-base mt-3 max-w-2xl mx-auto leading-relaxed">
        The link you opened may have been moved, renamed, or typed incorrectly. Use the quick links below to explore our 100% Food-Grade PET Jars (up to 5 kg &amp; 120mm neck), Bottles, Preforms &amp; Caps, or connect directly with our MIDC Amravati plant desk.
      </p>

      <!-- Primary Recovery CTAs -->
      <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
        <a href="<?php echo shreeji_e($site); ?>" class="inline-flex items-center gap-2 bg-brand-indigo hover:bg-brand-dark text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg transition active:scale-95">
          <i class="fa-solid fa-house"></i>
          <span>Back to Homepage</span>
        </a>
        <a href="<?php echo shreeji_e($site . 'products/'); ?>" class="inline-flex items-center gap-2 bg-brand-red hover:bg-brand-redHover text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg transition active:scale-95">
          <i class="fa-solid fa-boxes-stacked"></i>
          <span>Browse All Products</span>
        </a>
        <a href="https://wa.me/<?php echo shreeji_e($site_wa_full); ?>?text=<?php echo $wa_404_msg; ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg transition active:scale-95">
          <i class="fa-brands fa-whatsapp text-base"></i>
          <span>WhatsApp Desk</span>
        </a>
      </div>

      <!-- Quick Links Directory (Dynamic Categories + Core Pages) -->
      <div class="mt-12 pt-8 border-t border-dashed border-brand-border">
        <div class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Popular Pages &amp; Categories</div>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
          <a href="<?php echo shreeji_e($site . 'about/'); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="fa-solid fa-building text-brand-sky group-hover:text-white"></i> Company Profile
          </a>

          <?php foreach (array_slice($nav_categories, 0, 4) as $qCat):
              $qUrl = $site . 'category/' . rawurlencode((string) $qCat['slug_url']) . '/';
          ?>
          <a href="<?php echo shreeji_e($qUrl); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="<?php echo shreeji_e($qCat['icon_class'] ?: 'fa-solid fa-box'); ?> text-brand-red group-hover:text-white"></i> <?php echo shreeji_e($qCat['categories']); ?>
          </a>
          <?php endforeach; ?>

          <a href="<?php echo shreeji_e($site . 'gallery/'); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="fa-solid fa-images text-brand-sky group-hover:text-white"></i> Factory Gallery
          </a>
          <a href="<?php echo shreeji_e($site . 'blog/'); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="fa-regular fa-newspaper text-brand-sky group-hover:text-white"></i> Packaging Blogs
          </a>
          <a href="<?php echo shreeji_e($site . 'location/'); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="fa-solid fa-map-location-dot text-brand-red group-hover:text-white"></i> Supply Locations
          </a>
          <a href="<?php echo shreeji_e($site . 'contact/'); ?>" class="inline-flex items-center gap-2 bg-white border border-brand-border hover:border-brand-indigo hover:bg-brand-indigo hover:text-white text-brand-charcoal text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition group">
            <i class="fa-solid fa-phone text-emerald-600 group-hover:text-white"></i> Contact Plant Desk
          </a>
        </div>
      </div>

    </div>
  </section>

<?php include 'includes/footer.php'; ?>
