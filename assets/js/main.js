(function () {
  var t = document.querySelector('.nav-toggle'), n = document.getElementById('nav');
  if (t && n) {
    t.addEventListener('click', function () {
      var o = n.classList.toggle('open');
      t.setAttribute('aria-expanded', o ? 'true' : 'false');
    });
    document.querySelectorAll('.has-sub > a').forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (a.classList.contains('more-l')) e.preventDefault();
        if (window.innerWidth <= 900 && !a.parentNode.classList.contains('sub-open')) {
          e.preventDefault();
          a.parentNode.classList.add('sub-open');
        }
      });
    });
  }
})();

/* scroll reveal, header shadow, gallery lightbox */
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window && !reduce) {
    document.documentElement.classList.add('js-rv');
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting || e.boundingClientRect.top < 0) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.rv').forEach(function (el) { io.observe(el); });
  }
  var h = document.querySelector('.site-header');
  if (h) { var f = function () { h.classList.toggle('scrolled', window.scrollY > 8); }; f(); window.addEventListener('scroll', f, { passive: true }); }
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('[data-lb]');
    if (a) {
      e.preventDefault();
      var d = document.createElement('div'); d.className = 'lb';
      var i = document.createElement('img'); i.src = a.getAttribute('href'); d.appendChild(i);
      var close = function () { d.remove(); document.removeEventListener('keydown', k); };
      var k = function (ev) { if (ev.key === 'Escape') close(); };
      d.addEventListener('click', close); document.addEventListener('keydown', k); document.body.appendChild(d);
    }
  });
})();

/* v3: back-to-top, animated counters hook, hero video safety, parallax tilt */
(function () {
  var up = document.querySelector('.fab-up');
  if (up) {
    var f = function () { up.classList.toggle('show', window.scrollY > 600); };
    f(); window.addEventListener('scroll', f, { passive: true });
    up.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }
  var v = document.querySelector('.hero-bg');
  if (v && v.tagName === 'VIDEO') {
    v.muted = true;
    var p = v.play && v.play(); if (p && p.catch) p.catch(function () {});
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) v.pause();
  }
  /* subtle hero video parallax on scroll (desktop only) */
  var hero = document.querySelector('.hero2');
  if (hero && v && window.innerWidth > 900 && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (ticking) return; ticking = true;
      requestAnimationFrame(function () { var y = Math.min(window.scrollY, 700); v.style.transform = 'translateY(' + (y * 0.18) + 'px) scale(1.06)'; ticking = false; });
    }, { passive: true });
  }
  /* 3D tilt on cards */
  if (window.matchMedia && window.matchMedia('(hover:hover)').matches) {
    document.querySelectorAll('.fx, .rate').forEach(function (c) {
      c.addEventListener('mousemove', function (e) {
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        c.style.transform = 'translateY(-8px) perspective(800px) rotateX(' + (-y * 4) + 'deg) rotateY(' + (x * 5) + 'deg)';
      });
      c.addEventListener('mouseleave', function () { c.style.transform = ''; });
    });
  }
})();
