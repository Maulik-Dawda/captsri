// CaptSri - Main JavaScript
(function() {
  'use strict';

  /* ---- Navbar scroll behaviour ---- */
  const navbar = document.getElementById('navbar');
  const isHome = document.body.classList.contains('home-page');

  function updateNavbar() {
    if (!navbar) return;
    if (!isHome) {
      navbar.classList.add('scrolled');
      navbar.classList.remove('transparent');
      return;
    }
    if (window.scrollY > 40) {
      navbar.classList.add('scrolled');
      navbar.classList.remove('transparent');
    } else {
      navbar.classList.remove('scrolled');
      navbar.classList.add('transparent');
    }
  }

  window.addEventListener('scroll', updateNavbar, { passive: true });
  updateNavbar();

  /* ---- Mobile menu ---- */
  const hamburger     = document.getElementById('hamburger');
  const mobileMenu    = document.getElementById('mobileMenu');
  const mobileClose   = document.getElementById('mobileMenuClose');

  function openMenu() {
    mobileMenu && mobileMenu.classList.add('open');
    hamburger && hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeMenu() {
    mobileMenu && mobileMenu.classList.remove('open');
    hamburger && hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  hamburger   && hamburger.addEventListener('click', openMenu);
  mobileClose && mobileClose.addEventListener('click', closeMenu);

  // Close on outside click
  document.addEventListener('click', function(e) {
    if (mobileMenu && mobileMenu.classList.contains('open') &&
        !mobileMenu.contains(e.target) && e.target !== hamburger) {
      closeMenu();
    }
  });

  // ESC key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeMenu();
  });

  /* ---- Scroll animations ---- */
  if ('IntersectionObserver' in window) {
    const animEls = document.querySelectorAll('.service-card, .blog-card, .testimonial-card, .value-card, .why-feature, .process-step, .stat-card');
    animEls.forEach((el, i) => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(24px)';
      el.style.transition = `opacity 0.5s ease ${i * 0.07}s, transform 0.5s ease ${i * 0.07}s`;
    });

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    animEls.forEach(el => observer.observe(el));
  }

  /* ---- Counter animation ---- */
  function animateCounter(el) {
    const target = parseInt(el.dataset.target || el.textContent, 10);
    if (isNaN(target)) return;
    const duration = 1800;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = Math.floor(current) + (el.dataset.suffix || '');
      if (current >= target) clearInterval(timer);
    }, 16);
  }

  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length && 'IntersectionObserver' in window) {
    const co = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); co.unobserve(e.target); } });
    }, { threshold: 0.5 });
    counters.forEach(c => co.observe(c));
  }

  /* ---- OTP input helpers (2FA page) ---- */
  const otpInputs = document.querySelectorAll('.otp-input');
  if (otpInputs.length) {
    otpInputs.forEach((input, i) => {
      input.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 1);
        if (this.value && i < otpInputs.length - 1) otpInputs[i + 1].focus();
        checkOtpComplete();
      });
      input.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && i > 0) otpInputs[i - 1].focus();
      });
      input.addEventListener('paste', function(e) {
        e.preventDefault();
        const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        paste.split('').forEach((ch, j) => {
          if (otpInputs[i + j]) otpInputs[i + j].value = ch;
        });
        const next = Math.min(i + paste.length, otpInputs.length - 1);
        otpInputs[next].focus();
        checkOtpComplete();
      });
    });

    function checkOtpComplete() {
      const code = Array.from(otpInputs).map(inp => inp.value).join('');
      const hiddenInput = document.getElementById('otp_code');
      if (hiddenInput) hiddenInput.value = code;
      const submitBtn = document.getElementById('otp-submit');
      if (submitBtn) submitBtn.disabled = code.length < 6;
    }
  }

  /* ---- Smooth scroll for anchor links ---- */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ---- Contact form AJAX ---- */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      const btn = this.querySelector('button[type="submit"]');
      const originalText = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Sending...';

      try {
        const res = await fetch(this.action || window.location.href, {
          method: 'POST',
          body: new FormData(this),
        });
        const data = await res.json();
        const msgEl = document.getElementById('formMsg');
        if (msgEl) {
          msgEl.className = 'alert alert-' + (data.success ? 'success' : 'error');
          msgEl.textContent = data.message;
          msgEl.style.display = 'flex';
        }
        if (data.success) contactForm.reset();
      } catch {
        const msgEl = document.getElementById('formMsg');
        if (msgEl) {
          msgEl.className = 'alert alert-error';
          msgEl.textContent = 'An error occurred. Please try again.';
          msgEl.style.display = 'flex';
        }
      } finally {
        btn.disabled = false;
        btn.textContent = originalText;
      }
    });
  }

  /* ---- Admin sidebar toggle on mobile ---- */
  const adminToggle = document.getElementById('adminSidebarToggle');
  const adminSidebar = document.querySelector('.admin-sidebar');
  if (adminToggle && adminSidebar) {
    adminToggle.addEventListener('click', () => adminSidebar.classList.toggle('open'));
  }

})();
