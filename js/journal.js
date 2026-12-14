// ============================================================
// GROTTA JOURNAL — nested-path nav, staged entrances, photo
// reveals, sticky pillar indicator, reading progress.
// Motion classes are added only here, so without JS (or with
// reduced motion) every element is visible and static.
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Nested pages (blog/*.html) set <body data-root="../">. The shared nav/footer use
  // root-relative links, so mark Journal as current and prefix those links here.
  const root = document.body.dataset.root;
  if (root) {
    document.querySelectorAll('.nav-links a[href="blog.html"]').forEach(a => a.classList.add('active'));
    document.querySelectorAll('#nav-holder a[href], #footer-holder a[href]').forEach(a => {
      const href = a.getAttribute('href');
      if (!/^([a-z][a-z0-9+.-]*:|#|\/)/i.test(href)) a.setAttribute('href', root + href);
    });
  }

  const hasIO = 'IntersectionObserver' in window;

  if (!reduce && hasIO) {
    document.documentElement.classList.add('gj-motion');

    // Opening: masthead / article headline stage in once, after first paint
    document.querySelectorAll('.gj-enter').forEach(el =>
      requestAnimationFrame(() => requestAnimationFrame(() => el.classList.add('is-in'))));

    // Once-only reveals: photographs open like a shutter, section heads rise, chapter rules draw
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (!e.isIntersecting) return;
        // A fully clipped lazy image is never fetched by the browser, so promote it before opening
        e.target.querySelectorAll('img[loading="lazy"]').forEach(i => { i.loading = 'eager'; });
        e.target.classList.add('is-in');
        if (e.target.matches('.gj-wipe') && e.target.closest('.gj-cover')) e.target.closest('.gj-cover').classList.add('is-in');
        io.unobserve(e.target);
      });
    }, { threshold: 0.01, rootMargin: '0px 0px 15% 0px' });
    document.querySelectorAll('.gj-wipe, .gj-rise, .gj-chapter').forEach(el => io.observe(el));
  }

  // Sticky pillar bar: highlight the pillar in view and slide the indicator under it
  const bar = document.querySelector('.gj-railbar');
  if (bar && hasIO) {
    const links = [...bar.querySelectorAll('a[data-pillar]')];
    const ink = bar.querySelector('.gj-railbar-ink');
    const setActive = id => {
      links.forEach(a => {
        const on = a.dataset.pillar === id;
        a.classList.toggle('is-active', on);
        if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
        if (on && ink) {
          const r = a.getBoundingClientRect(), br = bar.getBoundingClientRect();
          const b = a.querySelector('b');
          const w = r.width - (parseFloat(getComputedStyle(a).paddingRight) || 0);
          ink.style.width = `${Math.max(w, b ? b.offsetWidth : 0)}px`;
          ink.style.transform = `translateX(${r.left - br.left}px)`;
        }
      });
    };
    const seen = new Map();
    const wo = new IntersectionObserver(entries => {
      entries.forEach(e => seen.set(e.target.id, e.isIntersecting ? e.intersectionRatio : 0));
      let best = null, max = 0;
      seen.forEach((v, k) => { if (v > max) { max = v; best = k; } });
      if (best) setActive(best);
    }, { threshold: [0, .15, .3, .5, .7], rootMargin: '-120px 0px -35% 0px' });
    document.querySelectorAll('.gj-world').forEach(s => wo.observe(s));
    addEventListener('resize', () => { const a = bar.querySelector('a.is-active'); if (a) setActive(a.dataset.pillar); }, { passive: true });
  }

  // Pillar anchors: land under the sticky bars and move focus to the section
  const land = id => {
    const t = id && document.getElementById(id);
    if (t && t.classList.contains('gj-world')) t.focus({ preventScroll: true });
  };
  document.querySelectorAll('a[href^="#"]').forEach(a =>
    a.addEventListener('click', () => setTimeout(() => land(a.hash.slice(1)), reduce ? 0 : 500)));
  if (location.hash) land(location.hash.slice(1));

  // Reading progress (articles). Informational, so it also runs under reduced motion.
  const prog = document.querySelector('.gj-progress');
  const article = document.querySelector('.gj-article');
  if (prog && article) {
    let ticking = false;
    const update = () => {
      const r = article.getBoundingClientRect();
      const total = r.height - innerHeight;
      prog.style.transform = `scaleX(${total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 1})`;
      ticking = false;
    };
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  }
});
