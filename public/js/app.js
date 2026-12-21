(() => {
  const body = document.body;
  const toggle = document.querySelector('.menu-toggle');
  const mobileMenu = document.querySelector('.mobile-menu');
  const siteHeader = document.querySelector('.site-header');
  const hero = document.querySelector('.hero');

  const setMenu = (open) => {
    body.classList.toggle('menu-open', open);
    toggle?.setAttribute('aria-expanded', String(open));
    mobileMenu?.setAttribute('aria-hidden', String(!open));
  };

  let ticking = false;

  const aboutSection = document.querySelector('#about');
  const desktopNavLinks = document.querySelectorAll('.desktop-nav a');
  const sections = Array.from(desktopNavLinks).map(link => {
    const targetId = link.getAttribute('href');
    if (targetId && targetId.startsWith('#') && targetId.length > 1) {
      try {
        return document.querySelector(targetId);
      } catch (e) {
        return null;
      }
    }
    return null;
  }).filter(Boolean);

  const syncHeaderVisibility = () => {
    if (!siteHeader) return;

    // Subpages always display the header
    if (siteHeader.classList.contains('is-subpage') || !hero) {
      siteHeader.classList.add('is-visible');
      siteHeader.classList.remove('is-hidden');
      return;
    }

    const currentScrollY = window.scrollY;
    // Navbar appears when user reaches About Us (#about)
    const triggerOffset = aboutSection ? aboutSection.offsetTop : (hero ? hero.offsetHeight : window.innerHeight);
    const threshold = Math.max(triggerOffset - 120, 100);

    if (currentScrollY >= threshold) {
      siteHeader.classList.add('is-visible');
      siteHeader.classList.remove('is-hidden');
    } else {
      siteHeader.classList.add('is-hidden');
      siteHeader.classList.remove('is-visible');
    }
  };

  const updateActiveNavLink = () => {
    const currentScrollY = window.scrollY;
    let activeSection = null;

    // Find the section that matches current scroll position
    sections.forEach(section => {
      const offsetTop = section.offsetTop - 120; // 120px offset to switch active nav slightly early
      if (currentScrollY >= offsetTop) {
        activeSection = section;
      }
    });

    if (activeSection) {
      const activeId = activeSection.getAttribute('id');
      desktopNavLinks.forEach(link => {
        const isCurrent = link.getAttribute('href') === `#${activeId}`;
        link.classList.toggle('active', isCurrent);
      });
    }
  };

  const handleScroll = () => {
    syncHeaderVisibility();
    updateActiveNavLink();
  };

  toggle?.addEventListener('click', () => setMenu(!body.classList.contains('menu-open')));
  mobileMenu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenu(false);
  });

  /* ── Portfolio cards: staggered entrance when grid scrolls into view ── */
  const projects     = Array.from(document.querySelectorAll('.project-card'));
  const STAGGER      = 80; // ms delay between each card
  let portfolioTriggered = false;
  let pendingTimers = [];

  const clearPendingTimers = () => {
    pendingTimers.forEach((id) => clearTimeout(id));
    pendingTimers = [];
  };

  const animateCardsIn = (cards) => {
    clearPendingTimers();
    cards.forEach((card, i) => {
      card.classList.remove('card-visible', 'card-exit');
      void card.offsetWidth; // force reflow
      const id = setTimeout(() => card.classList.add('card-visible'), i * STAGGER);
      pendingTimers.push(id);
    });
  };

  /* ── Page-load: staggered entrance when grid scrolls into view ── */
  const portfolioGrid = document.querySelector('#portfolioGrid, #portfolioGalleryGrid');

  if (portfolioGrid && 'IntersectionObserver' in window) {
    const gridObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !portfolioTriggered) {
          portfolioTriggered = true;
          animateCardsIn(projects);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.05, rootMargin: '0px 0px -40px 0px' });

    gridObserver.observe(portfolioGrid);
  } else {
    projects.forEach((c) => c.classList.add('card-visible'));
  }


  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }

  /* Introduction and TOC scroll animations are handled dynamically in onScroll via applySectionScrollTransition */

  /* ── Contact Modal & Form Handling ── */
  const contactModal = document.querySelector('#contactModal');
  const openModalBtn = document.querySelector('#openContactModal');
  const closeModalBtn = document.querySelector('#closeContactModal');
  const triggerPrayerBtns = document.querySelectorAll('.trigger-contact-modal');
  const contactForm = document.querySelector('#contactForm');
  const formSuccessToast = document.querySelector('#formSuccessToast');

  const openModal = () => {
    if (!contactModal) return;
    if (typeof contactModal.showModal === 'function') {
      contactModal.showModal();
    } else {
      contactModal.setAttribute('open', '');
    }
  };

  const closeModal = () => {
    if (!contactModal) return;
    if (typeof contactModal.close === 'function') {
      contactModal.close();
    } else {
      contactModal.removeAttribute('open');
    }
  };

  openModalBtn?.addEventListener('click', openModal);
  closeModalBtn?.addEventListener('click', closeModal);
  triggerPrayerBtns.forEach((btn) => btn.addEventListener('click', (e) => {
    e.preventDefault();
    openModal();
  }));

  // Close when clicking on dialog backdrop
  contactModal?.addEventListener('click', (event) => {
    const rect = contactModal.getBoundingClientRect();
    const isInDialog = (
      rect.top <= event.clientY &&
      event.clientY <= rect.top + rect.height &&
      rect.left <= event.clientX &&
      event.clientX <= rect.left + rect.width
    );
    if (!isInDialog) {
      closeModal();
    }
  });

  /* ── Modal File Upload Label Sync ── */
  document.querySelectorAll('.modal-file-upload input[type="file"]').forEach((fileInput) => {
    const wrapper = fileInput.closest('.modal-file-upload');
    const titleEl = wrapper?.querySelector('.modal-file-title');
    const defaultTitle = titleEl?.textContent || 'Pilih foto inspirasi, denah, atau sketsa';
    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) {
        const f = fileInput.files[0];
        const sizeMB = (f.size / (1024 * 1024)).toFixed(2);
        if (titleEl) titleEl.textContent = `${f.name} (${sizeMB} MB)`;
        wrapper?.classList.add('has-file');
      } else {
        if (titleEl) titleEl.textContent = defaultTitle;
        wrapper?.classList.remove('has-file');
      }
    });
    fileInput.closest('form')?.addEventListener('reset', () => {
      if (titleEl) titleEl.textContent = defaultTitle;
      wrapper?.classList.remove('has-file');
    });
  });

  contactForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const submitBtn = contactForm.querySelector('.btn-modal-submit');
    const originalBtnText = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Mengirim Permintaan...</span>';
    }

    try {
      const formData = new FormData(contactForm);
      const response = await fetch(contactForm.action || '/consultation', {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
      const data = await response.json();
      if (response.ok && data.success) {
        if (data.whatsapp_link && !data.whatsapp_sent_auto) {
          window.open(data.whatsapp_link, '_blank', 'noopener,noreferrer');
        }
        if (formSuccessToast) {
          formSuccessToast.hidden = false;
          formSuccessToast.innerHTML = `
            <div style="display:flex; flex-direction:column; gap:8px; text-align:left;">
              <div style="display:flex; align-items:center; gap:8px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <strong style="font-size:14px;">Berhasil Terkirim! Tiket: #${data.ticket_code}</strong>
              </div>
              <p style="margin:0; font-size:12px; opacity:0.95; line-height:1.5;">Permintaan konsultasi Anda telah tersimpan di sistem Pratama Design Studio. Detail proyek juga diteruskan ke WhatsApp admin kami.</p>
              ${data.whatsapp_link ? `<a href="${data.whatsapp_link}" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; margin-top:4px; font-weight:600; color:#fff; text-decoration:underline;">Kirim / Chat Langsung via WhatsApp &rarr;</a>` : ''}
            </div>
          `;
          if (submitBtn) submitBtn.style.display = 'none';
          setTimeout(() => {
            contactForm.reset();
            formSuccessToast.hidden = true;
            if (submitBtn) {
              submitBtn.style.display = '';
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalBtnText;
            }
            closeModal();
          }, 6000);
        }
      } else {
        alert(data.message || 'Terjadi kesalahan saat mengirim. Silakan periksa kembali data Anda.');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnText;
        }
      }
    } catch (err) {
      console.error(err);
      alert('Gagal terhubung ke server. Silakan coba lagi atau hubungi kami langsung via WhatsApp.');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
    }
  });

  /* ── Back to Top Button & Chatbot Scroll Reveal ── */
  const backToTopBtn = document.querySelector('#backToTop');
  const chatbotWidget = document.querySelector('#pramaChatbotWidget');
  const syncBackToTop = () => {
    const isScrolled = window.scrollY > 400;
    if (backToTopBtn) {
      backToTopBtn.classList.toggle('is-visible', isScrolled);
    }
    if (chatbotWidget) {
      chatbotWidget.classList.toggle('is-visible', isScrolled);
    }
  };

  backToTopBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ══════════════════════════════════════════════════
     THEME MANAGER (Light / Dark Mode with Transition)
     ══════════════════════════════════════════════════ */
  const getStoredOrPreferredTheme = () => {
    try {
      const stored = localStorage.getItem('pratama_theme') || localStorage.getItem('pratama-theme');
      if (stored === 'dark' || stored === 'light') return stored;
    } catch (e) {}
    return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
  };

  const setTheme = (theme, animate = false) => {
    const isDark = theme === 'dark';
    const root = document.documentElement;
    const body = document.body;

    if (animate) {
      root.classList.add('theme-in-transition');
      
      // Trigger a luxury transition ripple effect
      const ripple = document.createElement('div');
      ripple.className = 'theme-transition-ripple';
      body.appendChild(ripple);
      
      requestAnimationFrame(() => {
        ripple.classList.add('is-active');
      });

      setTimeout(() => {
        ripple.remove();
        root.classList.remove('theme-in-transition');
      }, 550);
    }

    if (isDark) {
      root.setAttribute('data-theme', 'dark');
      root.classList.add('dark-theme');
      body.setAttribute('data-theme', 'dark');
      body.classList.add('dark-theme');
    } else {
      root.setAttribute('data-theme', 'light');
      root.classList.remove('dark-theme');
      body.setAttribute('data-theme', 'light');
      body.classList.remove('dark-theme');
    }

    try {
      localStorage.setItem('pratama_theme', theme);
      localStorage.setItem('pratama-theme', theme);
    } catch (e) {}

    const allButtons = document.querySelectorAll('.theme-toggle-btn');
    allButtons.forEach(btn => {
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('title', isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
      btn.classList.toggle('is-dark', isDark);
    });
  };

  window.toggleTheme = () => {
    const current = document.documentElement.getAttribute('data-theme') || 
                    (document.body.classList.contains('dark-theme') ? 'dark' : 'light');
    const target = current === 'dark' ? 'light' : 'dark';
    setTheme(target, true);
  };

  // Sync initial button states
  const currentTheme = getStoredOrPreferredTheme();
  setTheme(currentTheme, false);

  // Global event delegation for all theme toggle buttons
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.theme-toggle-btn');
    if (btn) {
      e.preventDefault();
      e.stopPropagation();
      window.toggleTheme();
    }
  });

  // Listen for system theme changes if user hasn't explicitly set preference
  if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
      if (!localStorage.getItem('pratama_theme')) {
        setTheme(e.matches ? 'dark' : 'light', true);
      }
    });
  }

  /* ── Hero Scroll Fade-Out Transition ── */
  const heroContentWrapper = hero?.querySelector('.hero-content-wrapper');
  const heroImageOverlay = hero?.querySelector('.hero-image-overlay');
  const heroImageEl = hero?.querySelector('.hero-image > img');

  const updateHeroScrollEffects = () => {
    if (!hero) return;
    const scrollY = window.scrollY;

    if (scrollY <= 0) {
      if (heroContentWrapper) {
        heroContentWrapper.style.opacity = '';
        heroContentWrapper.style.transform = '';
      }
      if (heroImageOverlay) {
        heroImageOverlay.style.opacity = '';
        heroImageOverlay.style.transform = '';
      }
      if (heroImageEl) {
        heroImageEl.style.opacity = '';
        heroImageEl.style.transform = '';
      }
      return;
    }

    const heroHeight = hero.offsetHeight || window.innerHeight;
    // Fade out smoothly across the first 60% of the hero scroll
    const fadeDistance = heroHeight * 0.6;
    const progress = Math.min(Math.max(scrollY / fadeDistance, 0), 1);

    const opacity = (1 - progress).toFixed(3);
    const translateY = (-(progress * 35)).toFixed(1);

    if (heroContentWrapper) {
      heroContentWrapper.style.opacity = opacity;
      heroContentWrapper.style.transform = `translateY(${translateY}px)`;
    }
    if (heroImageOverlay) {
      heroImageOverlay.style.opacity = opacity;
      heroImageOverlay.style.transform = `translateY(${translateY}px)`;
    }
    if (heroImageEl) {
      heroImageEl.style.opacity = opacity;
      heroImageEl.style.transform = `scale(${(1 + progress * 0.05).toFixed(3)}) translateY(${translateY}px)`;
    }
  };

  const onScroll = () => {
    handleScroll();
    syncBackToTop();
    updateHeroScrollEffects();
  };

  onScroll();
  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        onScroll();
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });
  window.addEventListener('resize', onScroll);
})();
