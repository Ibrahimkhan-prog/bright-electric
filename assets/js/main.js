/* ============================================================
   Bright-Electric – Main JS
   Handles: sticky header, mobile nav, popup, cookie,
            contact form AJAX, scroll animations
   ============================================================ */

// Skeleton loader — hide when page fully loaded
window.addEventListener('load', function () {
  var skeleton = document.getElementById('skeletonOverlay');
  if (skeleton) {
    skeleton.classList.add('hide');
    setTimeout(function () { skeleton.remove(); }, 450);
  }
});

(function () {
  'use strict';

  /* ── Sticky header shadow ─────────────────────────────────── */
  const header = document.getElementById('site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });
  }

  /* ── Mobile nav ───────────────────────────────────────────── */
  const hamburger   = document.getElementById('hamburger');
  const siteNav     = document.getElementById('siteNav');
  const navBackdrop = document.getElementById('navBackdrop');

  function openNav() {
    siteNav.classList.add('is-open');
    navBackdrop.classList.add('show');
    hamburger.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeNav() {
    siteNav.classList.remove('is-open');
    navBackdrop.classList.remove('show');
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (hamburger) hamburger.addEventListener('click', () => {
    siteNav.classList.contains('is-open') ? closeNav() : openNav();
  });
  if (navBackdrop) navBackdrop.addEventListener('click', closeNav);

  // Mobile sub-menu toggles
  if (siteNav) {
    siteNav.querySelectorAll('.has-sub > .nav-link').forEach(link => {
      link.addEventListener('click', function (e) {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          const parent = this.closest('.has-sub');
          parent.classList.toggle('sub-open');
        }
      });
    });
  }

  /* ── Highlight current nav link ──────────────────────────── */
  const path = window.location.pathname;
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href') || '';
    if (href && href !== '#' && path.endsWith(href.replace(/^.*\//, '/'))) {
      link.classList.add('is-active');
    }
  });

  /* ── Spring Offer Popup ───────────────────────────────────── */
  const popupOverlay = document.getElementById('springPopup');
  const popupClose   = document.getElementById('popupClose');
  const popupSkip    = document.getElementById('popupSkip');
  const popupCta     = document.getElementById('popupCta');

  function openPopup()  { if (popupOverlay) popupOverlay.classList.add('is-open'); }
  function closePopup() { if (popupOverlay) popupOverlay.classList.remove('is-open'); }

  if (popupOverlay) {
    const dismissed = sessionStorage.getItem('brightelectric_popup_dismissed');
    if (!dismissed) setTimeout(openPopup, 900);
  }

  if (popupClose)  popupClose.addEventListener('click', () => { closePopup(); sessionStorage.setItem('brightelectric_popup_dismissed','1'); });
  if (popupSkip)   popupSkip.addEventListener('click',  e => { e.preventDefault(); closePopup(); sessionStorage.setItem('brightelectric_popup_dismissed','1'); });
  if (popupCta)    popupCta.addEventListener('click',   e => {
    e.preventDefault();
    closePopup();
    const contactSection = document.getElementById('contact');
    if (contactSection) contactSection.scrollIntoView({ behavior: 'smooth' });
  });
  if (popupOverlay) popupOverlay.addEventListener('click', e => {
    if (e.target === popupOverlay) { closePopup(); sessionStorage.setItem('brightelectric_popup_dismissed','1'); }
  });

  document.querySelectorAll('a[href="#spring-offer-popup"]').forEach(el => {
    el.addEventListener('click', e => { e.preventDefault(); openPopup(); });
  });

  /* ── Cookie Banner ────────────────────────────────────────── */
  const cookieBar = document.getElementById('cookieBar');
  const cookieOk  = document.getElementById('cookieOk');
  const cookieNo  = document.getElementById('cookieNo');

  function hideCookie() {
    if (cookieBar) {
      cookieBar.classList.add('is-hidden');
      setTimeout(() => cookieBar?.remove(), 500);
    }
  }

  if (localStorage.getItem('brightelectric_cookie')) hideCookie();
  if (cookieOk) cookieOk.addEventListener('click', () => { localStorage.setItem('brightelectric_cookie', 'ok'); hideCookie(); });
  if (cookieNo) cookieNo.addEventListener('click', () => { localStorage.setItem('brightelectric_cookie', 'no'); hideCookie(); });

  /* ── Contact Form ─────────────────────────────────────────── */
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      clearFormErrors();

      const name    = q('#f-name')?.value.trim()    || '';
      const email   = q('#f-email')?.value.trim()   || '';
      const phone   = q('#f-phone')?.value.trim()   || '';
      const message = q('#f-message')?.value.trim() || '';
      const services = [...form.querySelectorAll('input[name="services"]:checked')].map(c => c.value);

      let ok = true;
      if (!name)                                           { setError('e-name',    'Name is required.');                    ok = false; }
      if (!email || !/^[^@]+@[^@]+\.[^@]+$/.test(email)) { setError('e-email',   'A valid email is required.');           ok = false; }
      if (phone && !/^[\d\s\+\-\(\)]{7,20}$/.test(phone)){ setError('e-phone',   'Please enter a valid phone number.');   ok = false; }
      if (!message)                                        { setError('e-message', 'Please enter a message.');              ok = false; }
      if (!ok) return;

      const btn     = q('#submitBtn');
      const btnText = q('#submitText');
      const spinner = q('#submitSpinner');
      btn.disabled          = true;
      btnText.style.display = 'none';
      spinner.style.display = 'inline';

      try {
        const res  = await fetch('/submit.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name, email, phone, services, message }),
        });
        const data = await res.json();

        if (data.success) {
          showSuccess('Thank you! We\'ll get back to you promptly.');
          form.reset();
        } else if (data.errors) {
          Object.entries(data.errors).forEach(([field, msg]) => setError('e-' + field, msg));
        } else {
          showSuccess('Something went wrong. Please call (514) 768-7778.', false);
        }
      } catch (_) {
        showSuccess('Network error. Please call (514) 768-7778.', false);
      } finally {
        btn.disabled          = false;
        btnText.style.display = 'inline';
        spinner.style.display = 'none';
      }
    });
  }

  function q(sel) { return document.querySelector(sel); }

  function setError(errId, msg) {
    const el = document.getElementById(errId);
    if (el) el.textContent = msg;
    const fieldId = errId.replace('e-', 'f-');
    const field   = document.getElementById(fieldId);
    if (field) field.classList.add('is-error');
  }

  function clearFormErrors() {
    document.querySelectorAll('.form-error-msg').forEach(el => el.textContent = '');
    document.querySelectorAll('.is-error').forEach(el => el.classList.remove('is-error'));
    const box = document.getElementById('formSuccess');
    if (box) box.style.display = 'none';
  }

  function showSuccess(msg, success = true) {
    const box = document.getElementById('formSuccess');
    const txt = document.getElementById('formSuccessMsg');
    if (!box || !txt) return;
    txt.textContent   = msg;
    box.style.display = 'flex';
    if (!success) box.style.background = '#fef2f2';
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  /* ── Smooth anchor scroll ─────────────────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
      const id     = this.getAttribute('href').slice(1);
      const target = document.getElementById(id);
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

  /* ── Scroll-reveal animations ─────────────────────────────── */
  if ('IntersectionObserver' in window) {
    const revealEls = document.querySelectorAll(
      '.trust-item, .plan-card, .benefit-card, .maint-group'
    );
    revealEls.forEach((el, i) => {
      el.style.cssText += `opacity:0;transform:translateY(22px);transition:opacity .5s ease ${i * 0.06}s,transform .5s ease ${i * 0.06}s`;
    });

    const io = new IntersectionObserver(entries => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          en.target.style.opacity   = '1';
          en.target.style.transform = 'translateY(0)';
          io.unobserve(en.target);
        }
      });
    }, { threshold: 0.12 });

    revealEls.forEach(el => io.observe(el));
  }

})();