/* IC2S 2027 — site scripts (vanilla JS, no dependencies) */
(function () {
  'use strict';

  /* ---------- Mobile navigation ---------- */
  var toggle = document.querySelector('.nav-toggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = document.body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.querySelectorAll('.main-nav a').forEach(function (a) {
      a.addEventListener('click', function () { document.body.classList.remove('nav-open'); });
    });
  }

  /* ---------- Active menu item (static template only; Laravel: use request()->routeIs()) ---------- */
  var page = document.body.getAttribute('data-page');
  if (page) {
    document.querySelectorAll('.main-nav a[data-nav="' + page + '"]').forEach(function (a) { a.classList.add('active'); });
  }

  /* ---------- Soft hero slider: slow crossfade + gentle zoom ---------- */
  var slider = document.querySelector('[data-slider]');
  if (slider) {
    var slides = slider.querySelectorAll('.hero-slide');
    var dotsWrap = document.querySelector('.hero-dots');
    var caption = document.querySelector('.hero-caption');
    var delay = parseInt(slider.getAttribute('data-interval'), 10) || 7000;
    var current = 0, timer = null, dots = [];
    document.documentElement.style.setProperty('--slide-ms', delay + 'ms');

    function show(i) {
      slides[current].classList.remove('is-active');
      if (dots[current]) dots[current].classList.remove('is-active');
      current = (i + slides.length) % slides.length;
      slides[current].classList.add('is-active');
      if (dots[current]) {
        // restart the progress animation
        dots[current].classList.remove('is-active'); void dots[current].offsetWidth;
        dots[current].classList.add('is-active');
      }
      if (caption) {
        caption.style.opacity = 0;
        setTimeout(function () { caption.textContent = slides[current].getAttribute('data-caption') || ''; caption.style.opacity = 1; }, 400);
      }
    }
    function play() { stop(); timer = setInterval(function () { show(current + 1); }, delay); }
    function stop() { if (timer) clearInterval(timer); }

    if (dotsWrap) {
      slides.forEach(function (s, i) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Show slide ' + (i + 1) + ': ' + (s.getAttribute('data-caption') || ''));
        b.addEventListener('click', function () { show(i); play(); });
        dotsWrap.appendChild(b); dots.push(b);
      });
    }
    show(0);
    if (slides.length > 1) {
      play();
      document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });
    }
  }

  /* ---------- Countdown ---------- */
  var cd = document.querySelector('[data-countdown]');
  if (cd) {
    var target = new Date(cd.getAttribute('data-countdown')).getTime();
    var els = {
      d: cd.querySelector('[data-cd="days"]'), h: cd.querySelector('[data-cd="hours"]'),
      m: cd.querySelector('[data-cd="minutes"]'), s: cd.querySelector('[data-cd="seconds"]')
    };
    var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
    var tick = function () {
      var diff = Math.max(0, target - Date.now());
      els.d.textContent = Math.floor(diff / 864e5);
      els.h.textContent = pad(Math.floor(diff / 36e5) % 24);
      els.m.textContent = pad(Math.floor(diff / 6e4) % 60);
      els.s.textContent = pad(Math.floor(diff / 1e3) % 60);
    };
    tick(); setInterval(tick, 1000);
  }

  /* ---------- Reveal on scroll ---------- */
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('visible'); });
  }

  /* ---------- Back to top ---------- */
  var btt = document.querySelector('.back-to-top');
  if (btt) {
    window.addEventListener('scroll', function () { btt.classList.toggle('show', window.scrollY > 600); }, { passive: true });
  }

  /* ---------- Footer year ---------- */
  document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
