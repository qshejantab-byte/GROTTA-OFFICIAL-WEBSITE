// ============================================================
// GROTTA — Shared JS
// ============================================================

// Room availability and prices come only from IPMS247, through the booking page (booking/) and the booking API.

// ---- Navbar ----
document.addEventListener('DOMContentLoaded', () => {
  // Active nav link
  const page = /\/booking\/$/.test(location.pathname) ? 'booking/' : (location.pathname.split('/').pop() || 'index.html');
  document.querySelectorAll('.nav-links a, .mobile-nav a').forEach(a => {
    if (a.getAttribute('href') === page) a.classList.add('active');
  });

  // Hamburger
  const ham = document.querySelector('.hamburger');
  const mobileNav = document.querySelector('.mobile-nav');
  if (ham && mobileNav) {
    const closeMobileNav = () => {
      ham.classList.remove('open');
      mobileNav.classList.remove('open');
    };
    ham.addEventListener('click', () => {
      ham.classList.toggle('open');
      mobileNav.classList.toggle('open');
    });
    // close button inside the mobile nav overlay
    document.getElementById('mob-close')?.addEventListener('click', closeMobileNav);
    // close on link click
    mobileNav.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', closeMobileNav);
    });
  }

  // Navbar scroll effect
  const navbarEl = document.querySelector('.navbar');
  if (navbarEl) {
    window.addEventListener('scroll', () => {
      navbarEl.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });
  }

  // Scroll animations
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));

  // Testimonial carousel
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots   = document.querySelectorAll('.dot');
  if (slides.length) {
    let cur = 0;
    function showSlide(i) {
      slides.forEach((s,idx) => s.style.display = idx === i ? 'block' : 'none');
      dots.forEach((d,idx) => d.classList.toggle('active', idx === i));
      cur = i;
    }
    showSlide(0);
    dots.forEach((d,i) => d.addEventListener('click', () => showSlide(i)));
    setInterval(() => showSlide((cur + 1) % slides.length), 6000);
  }

  // Booking bar → booking/
  document.querySelectorAll('.book-now-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const bar = btn.closest('.booking-bar');
      if (bar) {
        const checkin  = bar.querySelector('[name="checkin"]')?.value || '';
        const checkout = bar.querySelector('[name="checkout"]')?.value || '';
        const adults   = bar.querySelector('[name="adults"]')?.value || '1';
        const rooms    = bar.querySelector('[name="rooms"]')?.value || '1';
        // Only what the guest chose, so an untouched bar opens plain booking/
        const params   = new URLSearchParams();
        if (checkin) params.set('checkin', checkin);
        if (checkout) params.set('checkout', checkout);
        if (params.toString() || adults !== '1' || rooms !== '1') {
          params.set('adults', adults);
          if (rooms !== '1') params.set('rooms', rooms);
        }
        window.location.href = 'booking/' + (params.toString() ? '?' + params.toString() : '');
      } else {
        window.location.href = 'booking/';
      }
    });
  });

  // All "BOOK NOW" links that are anchors to booking page
  document.querySelectorAll('a[href="booking/"]').forEach(a => {
    // already an anchor, fine
  });

});
