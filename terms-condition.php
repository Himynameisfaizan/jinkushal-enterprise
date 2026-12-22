<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Terms & Conditions
 * Clean URL via .htaccess: /terms-condition/ -> terms-condition.php
 * - Dynamic SEO (Title, Meta Desc, Keywords, JSON-LD Schema, www Canonical) via header.php
 * - All contact details (Company Name, Contact Person, Address, Phone, WhatsApp, Email, GST, Working Hours)
 *   are 100% dynamically loaded from the `contacts` table via header.php
 */
$page_canonical  = 'https://www.shreejipet.com/terms-condition/';
$page_meta_title = "Terms & Conditions | Shreeji Pet & Polymers (ShreejiPET®) — MIDC Amravati";
$page_meta_desc  = "Read the B2B commercial Terms and Conditions of Shreeji Pet & Polymers (MIDC Amravati) covering PET resin pricing, MOQ, custom moulding, GST billing & Amravati jurisdiction.";
$page_meta_key   = "ShreejiPET terms and conditions, PET packaging B2B supply terms Maharashtra, Shreeji Pet Polymers Amravati";
$page_schema     = '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebPage","@id":"https://www.shreejipet.com/terms-condition/#webpage","url":"https://www.shreejipet.com/terms-condition/","name":"Terms and Conditions — Shreeji Pet & Polymers (ShreejiPET®)","description":"Commercial B2B terms and conditions governing website usage and PET packaging supply by Shreeji Pet & Polymers, MIDC Amravati.","inLanguage":"en-IN","isPartOf":{"@id":"https://www.shreejipet.com/#website"}},{"@type":"BreadcrumbList","@id":"https://www.shreejipet.com/terms-condition/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://www.shreejipet.com/"},{"@type":"ListItem","position":2,"name":"Terms & Conditions","item":"https://www.shreejipet.com/terms-condition/"}]}]}</script>';

include 'includes/header.php';

// Dynamic Contact Helpers (from `contacts` table loaded in header.php)
$policy_company  = $site_contact['company_name'];
$policy_founder  = $site_contact['name'];
$policy_role     = $site_contact['designation'] ?: 'CEO';
$policy_address  = $site_contact['address'];
$policy_gst      = $site_contact['gst_number'];
$policy_hours    = $site_contact['working_hours'];
$policy_email    = !empty($site_contact['contact_email'])
    ? $site_contact['contact_email']
    : ($site_contact['email'] ?: 'info@shreejipet.com');
$policy_wa_msg   = rawurlencode(str_replace('{COMPANY}', $policy_company, "Hello {COMPANY}, I reviewed your B2B Terms & Conditions and would like to request a factory quotation."));
?>

  <!-- Policy Prose Typography -->
  <style>
    .policy-prose { color: #334155; font-size: 0.975rem; line-height: 1.82; }
    .policy-prose p { margin-bottom: 1.1rem; }
    .policy-prose h2 { font-family: 'Plus Jakarta Sans', sans-serif; color: #28328C; font-weight: 800; font-size: 1.35rem; line-height: 1.3; margin-top: 2rem; margin-bottom: 0.7rem; padding-bottom: 0.45rem; border-bottom: 1px solid #E2E8F0; }
    .policy-prose h3 { font-family: 'Plus Jakarta Sans', sans-serif; color: #1A2163; font-weight: 700; font-size: 1.08rem; margin-top: 1.4rem; margin-bottom: 0.5rem; }
    .policy-prose ul { list-style-type: disc; padding-left: 1.35rem; margin-bottom: 1.15rem; }
    .policy-prose li { margin-bottom: 0.45rem; }
    .policy-prose strong { color: #1E293B; font-weight: 700; }
    .policy-prose a { color: #28328C; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
    .policy-prose a:hover { color: #D9232A; }
  </style>

  <!-- =========================================================
       1. POLICY PAGE HERO & BREADCRUMB
       ========================================================= -->
  <section class="relative bg-gradient-to-br from-brand-dark via-brand-indigo to-[#1d2e82] text-white overflow-hidden">
    <div class="absolute inset-0 hero-pattern pointer-events-none"></div>
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-brand-sky/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-brand-red/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <nav class="flex items-center gap-2 text-xs sm:text-sm text-sky-200 font-medium mb-5" aria-label="Breadcrumb">
        <a href="<?php echo shreeji_e($site); ?>" class="hover:text-white transition">Home</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-white/40"></i>
        <span class="text-white font-semibold">Terms & Conditions</span>
      </nav>

      <div class="max-w-3xl space-y-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
          <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur border border-white/20 text-white px-3.5 py-1 rounded-full">
            <i class="fa-solid fa-file-contract text-brand-sky"></i> Commercial B2B Trade Terms
          </span>
          <span class="inline-flex items-center gap-1.5 bg-black/20 border border-white/15 text-sky-100 px-3.5 py-1 rounded-full">
            <i class="fa-regular fa-calendar"></i> Last Updated: <?php echo date('d M Y'); ?>
          </span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] tracking-tight text-white">
          Terms &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 via-white to-sky-200">Conditions</span>
        </h1>

        <p class="text-slate-200 text-sm sm:text-base lg:text-lg leading-relaxed">
          Standard B2B commercial terms governing website usage, factory quotations, virgin PET tolerances, GST billing, and bulk supply with <strong><?php echo shreeji_e($policy_company); ?></strong>.
        </p>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. POLICY CONTENT + STICKY B2B SIDEBAR
       ========================================================= -->
  <section class="py-12 sm:py-16 bg-brand-slate">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- LEFT 8 COLS: POLICY CONTENT CARD -->
        <article class="lg:col-span-8 bg-white rounded-3xl border border-brand-border shadow-card p-6 sm:p-9 lg:p-10">
          <div class="policy-prose">
            <h2>1. Acceptance of Terms</h2>
            <p>Welcome to <strong><?php echo shreeji_e($policy_company); ?> (ShreejiPET&reg;)</strong>, located at <strong><?php echo shreeji_e($policy_address); ?></strong>. By accessing this website, submitting a bulk quotation enquiry, or placing a B2B purchase order for PET Jars, Bottles, Preforms, or Tamper-Evident Caps, you agree to be bound by these commercial Terms &amp; Conditions.</p>

            <h2>2. Resin Market Pricing &amp; Quotation Validity</h2>
            <p>Virgin food-grade PET resin prices fluctuate periodically in line with petrochemical and polymer market movements. Written factory quotations issued by our sales desk are valid for the specific validity period stated on the quotation (typically <strong>3 to 7 days</strong>). Final batch rates are locked upon written Purchase Order confirmation and agreed payment terms.</p>

            <h2>3. Product Specifications &amp; Standard Manufacturing Tolerances</h2>
            <p>All containers, preforms, and closures are manufactured using strictly <strong>ISO specified Virgin Food-Grade PET</strong> through in-house Stretch Blow-Molding and Injection Moulding. In accordance with standard Indian polymer packaging practices, minor industry-standard tolerances in container weight (&plusmn;2–3%) and slight shade differences across coloured cap masterbatches may occur while maintaining full neck-fit and sealing integrity.</p>

            <h2>4. Minimum Order Quantity (MOQ) &amp; Bulk Packing</h2>
            <p>All supply is strictly B2B wholesale/industrial. Typical MOQs start from <strong>1,000 pieces</strong> for 5 kg wide-mouth jars, <strong>3,000 to 5,000 pieces</strong> for water, edible oil, engine oil, and pharma bottles, and <strong>10,000 pieces</strong> for soda bottles, preforms, and caps — packed in hygienic sealed poly bags or corrugated cartons.</p>

            <h2>5. Custom Moulds &amp; Buyer-Specific Branding</h2>
            <p>Where custom bottle shapes or brand embossing moulds are developed specifically for a buyer, mould development charges, ownership terms, minimum annual volume commitments, and lead times are finalized separately in writing prior to tooling fabrication.</p>

            <h2>6. Taxes, GST Billing &amp; Payment Terms</h2>
            <p>Applicable Goods &amp; Services Tax (GST) is charged as per prevailing Indian tax slabs on all commercial invoices issued under GSTIN <span class="font-mono font-bold text-brand-indigo"><?php echo shreeji_e($policy_gst); ?></span>. Buyers must share accurate billing details, GSTIN, and shipping addresses before invoicing so GST Invoices and E-Way bills are generated accurately. Payment terms (advance, before dispatch, or approved regular-buyer terms) are finalized per Purchase Order.</p>

            <h2>7. Technical Compatibility &amp; Buyer Responsibility</h2>
            <p>Product capacities, neck dimensions (28mm to 120mm), and application notes listed on this website serve as technical guidance. Buyers filling specialized agro-chemicals, solvents, hot-fill liquids, or high-pressure carbonated formulations are advised to conduct physical sample compatibility and torque tests prior to bulk production.</p>

            <h2>8. Intellectual Property</h2>
            <p>All branding, ShreejiPET&reg; trademarks, website copy, technical specification tables, and original packaging guides published on this website belong exclusively to <strong><?php echo shreeji_e($policy_company); ?></strong> and may not be copied or redistributed for commercial purposes without prior written consent.</p>

            <h2>9. Governing Law &amp; Jurisdiction</h2>
            <p>All commercial transactions, purchase orders, and legal disputes arising out of business dealings with <strong><?php echo shreeji_e($policy_company); ?></strong> shall be governed by the laws of India and subject exclusively to the jurisdiction of the competent courts in <strong>Amravati, Maharashtra</strong>.</p>

            <h2>10. Official Trade &amp; Legal Contact</h2>
            <p>For any commercial queries, formal agreements, or clarification on these Terms &amp; Conditions, please contact our plant desk directly:</p>

            <!-- Dynamic Official Contact Box (Fetched from `contacts` table) -->
            <div class="mt-8 rounded-2xl bg-brand-slate border border-brand-border border-l-4 border-l-brand-indigo p-5 sm:p-6 not-prose">
              <div class="flex items-center gap-3 mb-3.5">
                <span class="w-10 h-10 rounded-xl bg-brand-indigo text-white flex items-center justify-center shrink-0">
                  <i class="fa-solid fa-building"></i>
                </span>
                <div>
                  <h4 class="font-heading font-extrabold text-brand-indigo text-base sm:text-lg">Official Corporate & Trade Contact</h4>
                  <p class="text-xs text-slate-500 font-medium"><?php echo shreeji_e($policy_company); ?> (ShreejiPET®)</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm text-slate-700">
                <div><strong class="text-brand-charcoal">Contact Person:</strong> <?php echo shreeji_e($policy_founder); ?> (<?php echo shreeji_e($policy_role); ?>)</div>
                <div><strong class="text-brand-charcoal">GST Number:</strong> <span class="font-mono font-bold text-brand-indigo"><?php echo shreeji_e($policy_gst); ?></span></div>
                <div><strong class="text-brand-charcoal">Phone / WhatsApp:</strong> <a href="tel:+91<?php echo shreeji_e($site_phone_digits); ?>" class="font-bold text-brand-indigo hover:text-brand-red transition"><?php echo shreeji_e($site_phone_pretty); ?></a></div>
                <div><strong class="text-brand-charcoal">Official Email:</strong> <a href="mailto:<?php echo shreeji_e($policy_email); ?>" class="font-semibold text-brand-indigo hover:text-brand-red transition break-all"><?php echo shreeji_e($policy_email); ?></a></div>
                <div class="sm:col-span-2"><strong class="text-brand-charcoal">Manufacturing Unit:</strong> <?php echo shreeji_e($policy_address); ?></div>
                <?php if (!empty($policy_hours)): ?>
                <div class="sm:col-span-2"><strong class="text-brand-charcoal">Working Hours:</strong> <?php echo shreeji_e($policy_hours); ?></div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </article>

        <!-- RIGHT 4 COLS: STICKY SIDEBAR -->
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

          <!-- 1. Legal & Policy Switcher -->
          <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-card">
            <h3 class="font-heading font-extrabold text-brand-indigo text-base pb-3 border-b border-brand-border flex items-center gap-2">
              <i class="fa-solid fa-scale-balanced text-brand-red text-sm"></i>
              <span>Legal &amp; Trade Policies</span>
            </h3>
            <ul class="mt-3 space-y-1.5">
              <li><a href="<?php echo shreeji_e($site . 'privacy-policy/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-shield-halved text-brand-sky w-4 text-center"></i><span>Privacy Policy</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'refund-policy/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-rotate-left text-brand-sky w-4 text-center"></i><span>Refund & Cancellation</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'shipping-return/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-truck-fast text-brand-sky w-4 text-center"></i><span>Shipping & Dispatch</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'terms-condition/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-indigo text-white shadow-sm"><i class="fa-solid fa-file-contract text-brand-sky w-4 text-center"></i><span>Terms & Conditions</span></a></li>
            </ul>
          </div>

          <!-- 2. Search PET Packaging Products -->
          <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-card">
            <h3 class="font-heading font-extrabold text-brand-indigo text-base pb-3 border-b border-brand-border flex items-center gap-2">
              <i class="fa-solid fa-magnifying-glass text-brand-sky text-sm"></i>
              <span>Search PET Catalogue</span>
            </h3>
            <form action="<?php echo shreeji_e($site . 'products/'); ?>" method="GET" class="mt-4 flex gap-2">
              <input
                type="search"
                name="q"
                required
                placeholder="5 kg jar, oil bottle, preform..."
                class="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-brand-slate border border-brand-border text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-sky transition"
              />
              <button type="submit" aria-label="Search Products" class="px-4 py-2.5 rounded-xl bg-brand-indigo hover:bg-brand-dark text-white transition shrink-0">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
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

          <!-- 4. Dynamic Plant Support Card -->
          <div class="bg-gradient-to-br from-brand-indigo via-brand-dark to-[#11184c] text-white rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center gap-3.5">
              <span class="w-11 h-11 rounded-2xl bg-white/10 text-brand-sky flex items-center justify-center shrink-0">
                <i class="fa-solid fa-headset text-lg"></i>
              </span>
              <div class="min-w-0">
                <div class="text-[10px] uppercase tracking-widest text-sky-300 font-bold">Bulk Trade Enquiries</div>
                <div class="font-heading font-extrabold text-base truncate"><?php echo shreeji_e($policy_founder); ?></div>
                <div class="text-xs text-slate-300 truncate"><?php echo shreeji_e($policy_company); ?></div>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Ready to start with physical samples or request today's factory-direct PET packaging quotation?</p>
            <div class="space-y-2.5 pt-1">
              <button type="button" onclick="openQuoteModal('Request Bulk Quote')" class="w-full bg-brand-red hover:bg-brand-redHover text-white font-bold text-sm py-3 rounded-xl shadow transition">
                <i class="fa-solid fa-file-invoice mr-1.5"></i> Request Bulk Quote
              </button>
              <a href="https://wa.me/<?php echo shreeji_e($site_wa_full); ?>?text=<?php echo $policy_wa_msg; ?>" target="_blank" rel="noopener noreferrer" class="w-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm py-3 rounded-xl shadow flex items-center justify-center gap-2 transition">
                <i class="fa-brands fa-whatsapp text-base"></i> WhatsApp <?php echo shreeji_e($site_wp_digits); ?>
              </a>
            </div>
            <div class="text-[11px] text-sky-200/90 text-center">
              Direct Call: <a href="tel:+91<?php echo shreeji_e($site_phone_digits); ?>" class="font-bold text-white hover:underline"><?php echo shreeji_e($site_phone_pretty); ?></a>
            </div>
          </div>

        </aside>

      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
