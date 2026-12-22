<?php
/**
 * Shreeji Pet & Polymers (ShreejiPET®) - Privacy Policy
 * Clean URL via .htaccess: /privacy-policy/ -> privacy-policy.php
 * - Dynamic SEO (Title, Meta Desc, Keywords, JSON-LD Schema, www Canonical) via header.php
 * - All contact details (Company Name, Contact Person, Address, Phone, WhatsApp, Email, GST, Working Hours)
 *   are 100% dynamically loaded from the `contacts` table via header.php
 */
$page_canonical  = 'https://www.shreejipet.com/privacy-policy/';
$page_meta_title = "Privacy Policy | Shreeji Pet & Polymers (ShreejiPET®) — MIDC Amravati";
$page_meta_desc  = "Read the Privacy Policy of Shreeji Pet & Polymers (ShreejiPET®), MIDC Amravati detailing how we safeguard B2B inquiry, GST billing, and PET packaging order data.";
$page_meta_key   = "ShreejiPET privacy policy, Shreeji Pet & Polymers data protection, MIDC Amravati PET manufacturer";
$page_schema     = '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebPage","@id":"https://www.shreejipet.com/privacy-policy/#webpage","url":"https://www.shreejipet.com/privacy-policy/","name":"Privacy Policy — Shreeji Pet & Polymers (ShreejiPET®)","description":"Privacy Policy for B2B buyers and website visitors of Shreeji Pet & Polymers, MIDC Amravati, Maharashtra.","inLanguage":"en-IN","isPartOf":{"@id":"https://www.shreejipet.com/#website"}},{"@type":"BreadcrumbList","@id":"https://www.shreejipet.com/privacy-policy/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://www.shreejipet.com/"},{"@type":"ListItem","position":2,"name":"Privacy Policy","item":"https://www.shreejipet.com/privacy-policy/"}]}]}</script>';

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
$policy_wa_msg   = rawurlencode(str_replace('{COMPANY}', $policy_company, "Hello {COMPANY}, I have a query regarding your Privacy Policy and bulk PET packaging supply."));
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
        <span class="text-white font-semibold">Privacy Policy</span>
      </nav>

      <div class="max-w-3xl space-y-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
          <span class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur border border-white/20 text-white px-3.5 py-1 rounded-full">
            <i class="fa-solid fa-shield-halved text-brand-sky"></i> Buyer Data Protection
          </span>
          <span class="inline-flex items-center gap-1.5 bg-black/20 border border-white/15 text-sky-100 px-3.5 py-1 rounded-full">
            <i class="fa-regular fa-calendar"></i> Last Updated: <?php echo date('d M Y'); ?>
          </span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] tracking-tight text-white">
          Privacy <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 via-white to-sky-200">Policy</span>
        </h1>

        <p class="text-slate-200 text-sm sm:text-base lg:text-lg leading-relaxed">
          How <strong><?php echo shreeji_e($policy_company); ?> (ShreejiPET®)</strong> collects, uses, and protects your business and contact information when you enquire about or order bulk PET Jars, Bottles, Preforms &amp; Caps.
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
            <p>Welcome to <strong><?php echo shreeji_e($policy_company); ?> (ShreejiPET&reg;)</strong>, headquartered at <strong><?php echo shreeji_e($policy_address); ?></strong>. We respect your privacy and are committed to safeguarding the personal and commercial information shared by B2B buyers, food &amp; beverage brands, mineral water plants, oil mills, pharma companies, and website visitors.</p>

            <h2>1. Information We Collect</h2>
            <p>When you submit a bulk factory enquiry, request physical packaging samples, or place a B2B purchase order with <strong><?php echo shreeji_e($policy_company); ?></strong>, we may collect:</p>
            <ul>
              <li><strong>Contact &amp; Business Identity:</strong> Your full name, company or brand name, phone/WhatsApp number, and business email address.</li>
              <li><strong>Billing &amp; Dispatch Details:</strong> Registered office/factory address, delivery city, transport carrier preference, and GSTIN required to generate valid GST Tax Invoices and E-Way bills.</li>
              <li><strong>Packaging Specifications:</strong> Required product category (PET Jars up to 5 kg, Water/Soda Bottles, Edible/Engine Oil Bottles, Pharma/Chemical Bottles, Preforms, or Caps), neck size (28mm to 120mm), bottle grammage, cap colour, and estimated order quantity.</li>
              <li><strong>Basic Technical Data:</strong> Standard browser type, IP address, and page access logs collected automatically to keep our website fast, responsive, and secure.</li>
            </ul>

            <h2>2. How We Use Your Information</h2>
            <p>All collected information is used strictly for genuine B2B manufacturing communication and order fulfillment:</p>
            <ul>
              <li>To prepare accurate factory-direct quotations, share preform/bottle specifications, and dispatch physical samples for filling-line testing.</li>
              <li>To manufacture, pack in hygienic poly bags, and dispatch bulk PET packaging orders with GST Tax Invoices, E-Way bills, and transport LR copies.</li>
              <li>To coordinate custom moulding, cap colour matching, production schedules, and dispatch updates via phone, WhatsApp, or email.</li>
              <li>To comply with Indian Goods &amp; Services Tax (GST) regulations and statutory commercial accounting requirements.</li>
            </ul>

            <h2>3. Payment &amp; Banking Confidentiality</h2>
            <p>Commercial B2B orders with <strong><?php echo shreeji_e($policy_company); ?></strong> are settled via standard banking channels (NEFT, RTGS, IMPS, UPI, or cheque). We do not collect or store your net-banking credentials, debit/credit card numbers, or UPI PINs on our website servers. Only standard UTR/payment reference numbers needed for GST reconciliation are maintained securely.</p>

            <h2>4. Information Sharing &amp; Third Parties</h2>
            <p>We <strong>never sell, rent, or trade</strong> buyer contact lists, custom mould specifications, or B2B pricing enquiries to third-party marketers or brokers. Information is shared strictly on a need-to-know basis with:</p>
            <ul>
              <li><strong>Courier &amp; Road Transport Partners:</strong> Only consignee name, mobile number, and delivery address needed to deliver physical samples or bulk truckloads safely.</li>
              <li><strong>Statutory &amp; Tax Portals:</strong> Only as required under Indian GST, E-Way Bill generation, or applicable law.</li>
            </ul>

            <h2>5. Cookies &amp; Website Analytics</h2>
            <p>Our website may use essential cookies to maintain smooth page navigation and understand aggregate visitor performance. You may disable cookies anytime in your browser settings without affecting access to our product catalogue or direct sales desk.</p>

            <h2>6. Data Security &amp; Retention</h2>
            <p>We implement HTTPS encryption, secure database access controls, and restricted administrative permissions to protect all inquiry records from unauthorized access. Commercial billing and GST records are retained only for the period required under Indian business and tax regulations.</p>

            <h2>7. Contact Our Plant Desk</h2>
            <p>If you have questions about this Privacy Policy or wish to update or remove your inquiry details from our records, please reach out directly using our verified contact details below:</p>

            <!-- Dynamic Official Contact Box (Fetched from `contacts` table) -->
            <div class="mt-8 rounded-2xl bg-brand-slate border border-brand-border border-l-4 border-l-brand-indigo p-5 sm:p-6 not-prose">
              <div class="flex items-center gap-3 mb-3.5">
                <span class="w-10 h-10 rounded-xl bg-brand-indigo text-white flex items-center justify-center shrink-0">
                  <i class="fa-solid fa-building"></i>
                </span>
                <div>
                  <h4 class="font-heading font-extrabold text-brand-indigo text-base sm:text-lg">Official Privacy & Data Contact</h4>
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
              <li><a href="<?php echo shreeji_e($site . 'privacy-policy/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-indigo text-white shadow-sm"><i class="fa-solid fa-shield-halved text-brand-sky w-4 text-center"></i><span>Privacy Policy</span></a></li>
              <li><a href="<?php echo shreeji_e($site . 'refund-policy/'); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-brand-slate hover:text-brand-indigo transition"><i class="fa-solid fa-rotate-left text-brand-sky w-4 text-center"></i><span>Refund & Cancellation</span></a></li>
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
                <div class="text-[10px] uppercase tracking-widest text-sky-300 font-bold">Direct Plant Support</div>
                <div class="font-heading font-extrabold text-base truncate"><?php echo shreeji_e($policy_founder); ?></div>
                <div class="text-xs text-slate-300 truncate"><?php echo shreeji_e($policy_company); ?></div>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Need factory-direct pricing or physical samples for PET Jars, Bottles, Preforms, or Caps?</p>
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
