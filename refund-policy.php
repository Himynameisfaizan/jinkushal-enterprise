<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Refund & Cancellation Policy
 * Clean URL via .htaccess: /refund-policy/ -> refund-policy.php
 * - Dynamic SEO (Title, Meta Desc, Keywords, JSON-LD Schema, www Canonical) via header.php
 * - All contact details (Company Name, Contact Person, Address, Phone, WhatsApp, Email, GST, Working Hours)
 *   are 100% dynamically loaded from the `contacts` table via header.php
 */
$page_canonical  = 'https://www.shreejipet.com/refund-policy/';
$page_meta_title = "Refund & Cancellation Policy | Shreeji Pet & Polymers (ShreejiPET®)";
$page_meta_desc  = "Read the Refund, Replacement, and Cancellation Policy of Shreeji Pet & Polymers (MIDC Amravati) for bulk PET Jars, Bottles, Preforms & Caps orders.";
$page_meta_key   = "ShreejiPET refund policy, PET bottles cancellation policy, Shreeji Pet Polymers Amravati trade terms";
$page_schema     = '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebPage","@id":"https://www.shreejipet.com/refund-policy/#webpage","url":"https://www.shreejipet.com/refund-policy/","name":"Refund and Cancellation Policy — Shreeji Pet & Polymers (ShreejiPET®)","description":"Refund, replacement, and cancellation terms for B2B PET packaging orders placed with Shreeji Pet & Polymers.","inLanguage":"en-IN","isPartOf":{"@id":"https://www.shreejipet.com/#website"}},{"@type":"BreadcrumbList","@id":"https://www.shreejipet.com/refund-policy/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://www.shreejipet.com/"},{"@type":"ListItem","position":2,"name":"Refund & Cancellation Policy","item":"https://www.shreejipet.com/refund-policy/"}]}]}</script>';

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
$policy_wa_msg   = rawurlencode(str_replace('{COMPANY}', $policy_company, "Hello {COMPANY}, I have a query regarding order cancellation/sample testing for PET packaging."));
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
        <span class="text-white font-semibold">Refund & Cancellation Policy</span>
      </nav>

      <div class="max-w-3xl space-y-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
          <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur border border-white/20 text-white px-3.5 py-1 rounded-full">
            <i class="fa-solid fa-rotate-left text-brand-sky"></i> Fair B2B Manufacturing Terms
          </span>
          <span class="inline-flex items-center gap-1.5 bg-black/20 border border-white/15 text-sky-100 px-3.5 py-1 rounded-full">
            <i class="fa-regular fa-calendar"></i> Last Updated: <?php echo date('d M Y'); ?>
          </span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] tracking-tight text-white">
          Refund &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 via-white to-sky-200">Cancellation Policy</span>
        </h1>

        <p class="text-slate-200 text-sm sm:text-base lg:text-lg leading-relaxed">
          Clear, transparent terms governing order cancellations, sample approvals, quality defect replacements, and refund settlements for bulk PET packaging orders at <strong><?php echo shreeji_e($policy_company); ?></strong>.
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
            <p>At <strong><?php echo shreeji_e($policy_company); ?> (ShreejiPET&reg;)</strong>, we manufacture 100% <strong>ISO specified Virgin Food-Grade PET</strong> Jars (up to 5 kg &amp; 120mm neck), Water &amp; Soda Bottles, Edible &amp; Automotive Engine/Lube Oil Bottles, Pharma/Chemical Containers, Preforms, and Tamper-Evident Caps at our MIDC Amravati facility. Because B2B PET packaging is manufactured in bulk batches to specific neck dimensions, grammages, and cap colours, our cancellation and refund policy is structured to be clear and fair for every industrial buyer.</p>

            <div class="my-6 rounded-2xl bg-sky-50 border border-sky-200 border-l-4 border-l-brand-sky p-4 sm:p-5 text-sm text-brand-indigo not-prose">
              <strong class="block font-heading font-extrabold mb-1"><i class="fa-solid fa-vial-circle-check text-brand-sky mr-1.5"></i>Sample &amp; Neck-Fit Approval First</strong>
              We encourage all first-time B2B buyers to inspect physical jar, bottle, preform, or cap samples on their filling and capping lines before confirming high-volume production runs.
            </div>

            <h2>Part A — Order Cancellation Policy</h2>

            <h3>1. Cancellation Before Moulding or Production Starts</h3>
            <p>Standard stock or scheduled production orders may be cancelled within <strong>24 hours</strong> of order confirmation, provided preform injection, stretch blow-molding, or poly-bag packing has not yet commenced at our MIDC Amravati unit. Cancellation requests must be confirmed in writing via official email (<strong><?php echo shreeji_e($policy_email); ?></strong>) or WhatsApp on <strong><?php echo shreeji_e($site_phone_pretty); ?></strong>.</p>

            <h3>2. Cancellation After Production or Dispatch</h3>
            <p>Once bulk PET jars, bottles, preforms, or caps have been blown/moulded to your requested grammage, packed into sealed poly bags, billed with GST/E-Way bill, or handed over to the transport carrier, orders <strong>cannot be cancelled</strong>.</p>

            <h3>3. Custom Grammage, Coloured Caps &amp; Brand Embossing Orders</h3>
            <p>Orders involving custom resin tinting, special cap colours, custom bottle grammage, or buyer-specific brand embossing moulds cannot be cancelled once raw virgin PET resin drying or custom mould setup begins. Any advance paid for custom production is adjusted against actual resin and manufacturing costs incurred.</p>

            <h2>Part B — Return, Replacement &amp; Refund Policy</h2>

            <h3>1. Hygiene &amp; Food-Grade Non-Returnable Policy</h3>
            <p>Because our containers are 100% virgin food-grade packaging products packed in dust-free sealed poly bags, we <strong>cannot accept general returns</strong> on opened bags, used containers, or change-of-mind orders after delivery, as food-contact hygiene cannot be re-certified once unsealed outside our plant.</p>

            <h3>2. Eligible Claims (Manufacturing Defect, Wrong Spec, or Shortage)</h3>
            <p>We stand behind our manufacturing precision. Replacement, GST credit note, or refund adjustment applies in verified cases where:</p>
            <ul>
              <li>Delivered containers, preforms, or caps differ materially in neck size (e.g., 28mm PCO vs. 1881 vs. 120mm), capacity, or agreed grammage from the confirmed Purchase Order.</li>
              <li>A verified manufacturing defect (such as severe wall distortion, leaking neck threads with our matched cap, or unsealed poly-bag contamination prior to loading) is found in an unopened batch.</li>
              <li>A verified piece or bag shortage occurs compared against the GST Tax Invoice and Transport LR slip.</li>
            </ul>

            <h3>3. Claim Reporting Window &amp; Verification Proof</h3>
            <p>To help us resolve issues quickly, buyers must inform our MIDC Amravati desk within <strong>48 hours of delivery</strong> with clear photographs or videos showing the defect/shortage, poly-bag lot tags, and a copy of the signed transport LR receipt.</p>

            <h3>4. Refund &amp; Settlement Timeline</h3>
            <p>Once a claim is inspected and approved by our QC and plant management team, approved refunds or GST credit notes are settled directly to the buyer's registered bank account via NEFT/RTGS/UPI within <strong>5 to 7 business days</strong>, or adjusted against the immediate replacement batch as preferred by the buyer.</p>

            <!-- Dynamic Official Contact Box (Fetched from `contacts` table) -->
            <div class="mt-8 rounded-2xl bg-brand-slate border border-brand-border border-l-4 border-l-brand-indigo p-5 sm:p-6 not-prose">
              <div class="flex items-center gap-3 mb-3.5">
                <span class="w-10 h-10 rounded-xl bg-brand-indigo text-white flex items-center justify-center shrink-0">
                  <i class="fa-solid fa-headset"></i>
                </span>
                <div>
                  <h4 class="font-heading font-extrabold text-brand-indigo text-base sm:text-lg">Order Assistance & Claims Desk</h4>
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
              <li><a href="<?php echo shreeji_e($site . 'refund-policy/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-indigo text-white shadow-sm"><i class="fa-solid fa-rotate-left text-brand-sky w-4 text-center"></i><span>Refund & Cancellation</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'shipping-return/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-truck-fast text-brand-sky w-4 text-center"></i><span>Shipping & Dispatch</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'terms-condition/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-file-contract text-brand-sky w-4 text-center"></i><span>Terms & Conditions</span></a></li>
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
                <div class="text-[10px] uppercase tracking-widest text-sky-300 font-bold">Plant Support Desk</div>
                <div class="font-heading font-extrabold text-base truncate"><?php echo shreeji_e($policy_founder); ?></div>
                <div class="text-xs text-slate-300 truncate"><?php echo shreeji_e($policy_company); ?></div>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Need clarification on a running production batch or want physical samples before bulk booking?</p>
            <div class="space-y-2.5 pt-1">
              <button type="button" onclick="openQuoteModal('Contact Plant Desk')" class="w-full bg-brand-red hover:bg-brand-redHover text-white font-bold text-sm py-3 rounded-xl shadow transition">
                <i class="fa-solid fa-file-invoice mr-1.5"></i> Contact Plant Desk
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
