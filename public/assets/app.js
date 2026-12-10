(() => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#site-navigation');
  if (toggle && nav) {
    const closeMenu = (restoreFocus = false) => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open menu');
      if (restoreFocus) toggle.focus();
    };
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      if (open) {
        const firstLink = nav.querySelector('a');
        if (window.matchMedia('(max-width: 720px)').matches && firstLink) firstLink.focus();
      }
    });
    nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => closeMenu()));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) closeMenu(true);
    });
    window.addEventListener('resize', () => {
      if (!window.matchMedia('(max-width: 720px)').matches) closeMenu();
    });
  }

  const modal = document.querySelector('#info-pack-modal');
  const triggers = document.querySelectorAll('.js-info-pack-trigger');
  if (modal && triggers.length) {
    const closeButtons = modal.querySelectorAll('[data-info-pack-close]');
    const dialog = modal.querySelector('.info-modal-dialog');
    let previousFocus = null;

    const focusable = () => [...modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')];
    const closeModal = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
    };
    const openModal = (event) => {
      event.preventDefault();
      previousFocus = document.activeElement;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      window.setTimeout(() => {
        const first = focusable()[0];
        if (first) first.focus();
        else if (dialog) dialog.focus();
      }, 30);
    };

    triggers.forEach((trigger) => trigger.addEventListener('click', openModal));
    closeButtons.forEach((button) => button.addEventListener('click', closeModal));
    document.addEventListener('keydown', (event) => {
      if (!modal.classList.contains('is-open')) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        closeModal();
        return;
      }
      if (event.key !== 'Tab') return;
      const items = focusable();
      if (!items.length) return;
      const first = items[0];
      const last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });
  }

  const analyticsId = typeof window.DMW_ANALYTICS_ID === 'string' ? window.DMW_ANALYTICS_ID : '';
  const consentKey = 'dmw-analytics-consent';
  const consentBanner = document.querySelector('#analytics-consent');
  const getConsent = () => {
    try { return window.localStorage.getItem(consentKey) || ''; } catch (_) { return ''; }
  };
  const setConsent = (value) => {
    try { window.localStorage.setItem(consentKey, value); } catch (_) { /* private browsing may block storage */ }
  };
  const startAnalytics = () => {
    if (!analyticsId || getConsent() !== 'granted' || typeof window.gtag !== 'function') return;
    window.gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
    window.gtag('config', analyticsId, { send_page_view: false, allow_google_signals: false, allow_ad_personalization_signals: false });
    window.gtag('event', 'page_view', { page_title: document.title, page_path: window.location.pathname });
  };
  const track = (eventName) => {
    if (!analyticsId || getConsent() !== 'granted' || typeof window.gtag !== 'function') return;
    window.gtag('event', eventName, { transport_type: 'beacon' });
  };

  if (consentBanner && analyticsId) {
    const stored = getConsent();
    if (stored === 'granted' || stored === 'denied') consentBanner.hidden = true;
    consentBanner.querySelector('[data-analytics-allow]')?.addEventListener('click', () => {
      setConsent('granted');
      consentBanner.hidden = true;
      startAnalytics();
    });
    consentBanner.querySelector('[data-analytics-deny]')?.addEventListener('click', () => {
      setConsent('denied');
      consentBanner.hidden = true;
    });
    if (stored === 'granted') startAnalytics();
  } else if (analyticsId && getConsent() === 'granted') {
    startAnalytics();
  }

  document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-analytics-event]');
    if (target) track(target.getAttribute('data-analytics-event'));
  });
  document.querySelectorAll('[data-analytics-form]').forEach((form) => {
    form.addEventListener('submit', () => track('form_submit'));
  });
  if (document.querySelector('.success-state')) track('generate_lead');

  document.querySelector('#form-error')?.focus();

  const carousel = document.querySelector('[data-review-carousel]');
  if (carousel) {
    const viewport = carousel.querySelector('.reviews-viewport');
    const cards = [...carousel.querySelectorAll('.review-card')];
    const previous = carousel.querySelector('[data-review-prev]');
    const next = carousel.querySelector('[data-review-next]');
    const status = carousel.querySelector('[data-review-status]');
    let autoTimer = null;
    let userPaused = false;
    const autoDelay = 6500;
    const step = () => {
      const card = cards[0];
      if (!card) return viewport.clientWidth;
      const gap = parseFloat(getComputedStyle(viewport.querySelector('.reviews-track')).gap || '0');
      return card.getBoundingClientRect().width + gap;
    };
    const visible = () => Math.max(1, Math.round(viewport.clientWidth / Math.max(1, cards[0]?.getBoundingClientRect().width || viewport.clientWidth)));
    const update = () => {
      if (!cards.length) return;
      const current = Math.round(viewport.scrollLeft / Math.max(1, step()));
      const count = visible();
      const shown = Math.min(count, cards.length);
      if (status) status.textContent = `Showing ${Math.min(current + 1, cards.length)}–${Math.min(current + shown, cards.length)} of ${cards.length}`;
      if (previous) previous.disabled = viewport.scrollLeft <= 2;
      if (next) next.disabled = viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 2;
    };
    const atEnd = () => viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 2;
    const scheduleAuto = () => {
      window.clearTimeout(autoTimer);
      if (reduceMotion.matches || userPaused || document.hidden) return;
      autoTimer = window.setTimeout(() => {
        if (atEnd()) {
          viewport.scrollTo({ left: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        } else {
          viewport.scrollBy({ left: step() * Math.max(1, visible() - 1), behavior: reduceMotion.matches ? 'auto' : 'smooth' });
        }
        window.setTimeout(update, reduceMotion.matches ? 0 : 350);
        scheduleAuto();
      }, autoDelay);
    };
    const move = (direction) => {
      viewport.scrollBy({ left: direction * step() * Math.max(1, visible() - 1), behavior: reduceMotion.matches ? 'auto' : 'smooth' });
      window.setTimeout(update, reduceMotion.matches ? 0 : 350);
      scheduleAuto();
    };
    previous?.addEventListener('click', () => move(-1));
    next?.addEventListener('click', () => move(1));
    viewport.addEventListener('scroll', update, { passive: true });
    carousel.addEventListener('mouseenter', () => { userPaused = true; window.clearTimeout(autoTimer); });
    carousel.addEventListener('mouseleave', () => { userPaused = false; scheduleAuto(); });
    carousel.addEventListener('focusin', () => { userPaused = true; window.clearTimeout(autoTimer); });
    carousel.addEventListener('focusout', (event) => {
      if (!carousel.contains(event.relatedTarget)) { userPaused = false; scheduleAuto(); }
    });
    carousel.addEventListener('touchstart', () => { userPaused = true; window.clearTimeout(autoTimer); }, { passive: true });
    carousel.addEventListener('touchend', () => {
      window.setTimeout(() => { userPaused = false; scheduleAuto(); }, 2500);
    }, { passive: true });
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) window.clearTimeout(autoTimer);
      else scheduleAuto();
    });
    window.addEventListener('resize', () => { update(); scheduleAuto(); });
    reduceMotion.addEventListener?.('change', () => { update(); scheduleAuto(); });
    window.requestAnimationFrame(() => {
      const maxStart = Math.max(0, cards.length - visible());
      viewport.scrollLeft = step() * Math.floor(Math.random() * (maxStart + 1));
      update();
      scheduleAuto();
    });
  }
})();
