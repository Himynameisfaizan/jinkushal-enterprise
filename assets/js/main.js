document.addEventListener('DOMContentLoaded', () => {
  /* 1. Sticky Header Elevation */
  const header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('is-scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  /* 2. Mobile Navigation Drawer */
  const menuBtn = document.getElementById('mobileMenuToggle');
  const drawer = document.getElementById('mobileDrawer');
  const backdrop = document.getElementById('mobileBackdrop');
  const closeDrawerBtn = document.getElementById('mobileDrawerClose');

  function setDrawer(open) {
    if (!drawer || !backdrop) return;
    drawer.classList.toggle('open', open);
    backdrop.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (menuBtn) menuBtn.addEventListener('click', () => setDrawer(true));
  if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', () => setDrawer(false));
  if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));

  /* 3. Dynamic Hero Banner Slider */
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.hero-dot'));
  const prevBtn = document.getElementById('heroPrev');
  const nextBtn = document.getElementById('heroNext');
  let activeIndex = 0;
  let slideTimer = null;

  function showSlide(index) {
    if (slides.length <= 1) return;
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle('is-active', i === activeIndex));
    dots.forEach((d, i) => d.classList.toggle('is-active', i === activeIndex));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    stopAutoSlide();
    slideTimer = setInterval(() => showSlide(activeIndex + 1), 6500);
  }

  function stopAutoSlide() {
    if (slideTimer) clearInterval(slideTimer);
  }

  if (slides.length > 1) {
    if (prevBtn) prevBtn.addEventListener('click', () => { showSlide(activeIndex - 1); startAutoSlide(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { showSlide(activeIndex + 1); startAutoSlide(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { showSlide(i); startAutoSlide(); }));
    const heroEl = document.querySelector('.hero-section');
    if (heroEl) {
      heroEl.addEventListener('mouseenter', stopAutoSlide);
      heroEl.addEventListener('mouseleave', startAutoSlide);
    }
    startAutoSlide();
  }

  /* 4. Product Category Filter Tabs on Homepage */
  const filterTabs = document.querySelectorAll('.filter-tab');
  const productCards = document.querySelectorAll('.product-card[data-cat]');
  filterTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const cat = tab.getAttribute('data-filter');
      filterTabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');

      productCards.forEach((card) => {
        const cardCat = card.getAttribute('data-cat');
        const show = cat === 'all' || cardCat === cat;
        card.classList.toggle('is-hidden', !show);
      });
    });
  });

  /* 5. Gallery Lightbox Modal */
  const lightbox = document.getElementById('galleryLightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxClose = document.getElementById('lightboxClose');

  document.querySelectorAll('[data-lightbox-src]').forEach((item) => {
    item.addEventListener('click', () => {
      if (!lightbox || !lightboxImg) return;
      lightboxImg.src = item.getAttribute('data-lightbox-src');
      if (lightboxCaption) {
        lightboxCaption.textContent = item.getAttribute('data-lightbox-caption') || '';
      }
      lightbox.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  });

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
  }
  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightbox) {
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }

  /* 6. Quick Quote Modal */
  const quoteModal = document.getElementById('quoteModal');
  const quoteClose = document.getElementById('quoteModalClose');
  const quoteProductInput = document.getElementById('modalProductSubject');

  document.querySelectorAll('[data-open-quote]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!quoteModal) return;
      const prod = btn.getAttribute('data-product') || 'Calamine Lotion Bulk Inquiry';
      if (quoteProductInput) quoteProductInput.value = prod;
      quoteModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  });

  function closeQuote() {
    if (!quoteModal) return;
    quoteModal.classList.remove('is-open');
    document.body.style.overflow = '';
  }
  if (quoteClose) quoteClose.addEventListener('click', closeQuote);
  if (quoteModal) {
    quoteModal.addEventListener('click', (e) => {
      if (e.target === quoteModal) closeQuote();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeLightbox();
      closeQuote();
      setDrawer(false);
    }
  });

  /* 7. AJAX Inquiry Form Submissions */
  document.querySelectorAll('.js-inquiry-form').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const feedback = form.querySelector('.form-feedback');
      const originalText = btn ? btn.innerHTML : 'Submit';

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="ri-loader-4-line"></i> Sending...';
      }
      if (feedback) {
        feedback.className = 'form-feedback';
        feedback.textContent = '';
      }

      try {
        const res = await fetch(form.getAttribute('action'), {
          method: 'POST',
          body: new FormData(form),
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (feedback) {
          feedback.textContent = data.message || 'Thank you! Your inquiry has been received.';
          feedback.classList.add(data.success ? 'is-success' : 'is-error');
        }
        if (data.success) {
          form.reset();
        }
      } catch (err) {
        if (feedback) {
          feedback.textContent = 'Network error. Please call or WhatsApp us directly.';
          feedback.classList.add('is-error');
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalText;
        }
      }
    });
  });

  /* 8. Scroll Reveal Animations */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }
});
