/* Thinking 360° — Launch / Experience / Growth, in the layout of the
   viriato.com.pt homepage services (V-SHOW®): images beside a card.

   - Images change on their own every 5 s (crossfade), only while the tier is
     on screen; they pause under the mouse, and don't move
     for visitors who ask for reduced motion. Swipe changes them on phones.
     Only the image on show and the next one are downloaded (phones on mobile
     data), in the size the screen needs (srcset in images/tiers/).
   - Services with a description open like a dropdown (one at a time).
   - Launch (data-tier-random="12") shows random images from the
     developments' galleries (window.GALERIAS, galeria.js), a new mix on every
     visit; the slides in the HTML are only the fallback without JS.
   - "Pedir proposta …" preselects the pack in the contact form. */
(function () {
  var DELAY = 5000;
  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  function shuffle(a) {
    for (var k = a.length - 1; k > 0; k--) {
      var j = Math.floor(Math.random() * (k + 1)), t = a[k]; a[k] = a[j]; a[j] = t;
    }
    return a;
  }

  // n random images, taken in turns from each development (in random order)
  // so two images of the same one never follow each other
  function randomSlides(slider) {
    var g = window.GALERIAS, n = parseInt(slider.getAttribute('data-tier-random'), 10) || 12;
    var box = slider.querySelector('.tier-slides');
    if (!g || !box) return;
    var decks = shuffle(Object.keys(g)).map(function (key) {
      return { p: g[key], imgs: shuffle(g[key].images.slice()) };
    });
    var picks = [];
    for (var round = 0; picks.length < n; round++) {
      var added = false;
      decks.forEach(function (d) {
        if (picks.length < n && d.imgs[round]) { picks.push({ p: d.p, src: d.imgs[round] }); added = true; }
      });
      if (!added) break;
    }
    if (picks.length < 2) return;
    box.innerHTML = '';
    picks.forEach(function (s, k) {
      var fig = document.createElement('figure');
      fig.setAttribute('aria-roledescription', 'slide');
      fig.setAttribute('aria-label', (k + 1) + ' de ' + picks.length);
      if (k === 0) fig.className = 'active'; else fig.setAttribute('aria-hidden', 'true');
      var img = document.createElement('img');
      img.alt = s.p.title;
      img.decoding = 'async';
      img.loading = 'lazy';
      if (k === 0) img.src = s.src; else img.dataset.src = s.src;
      var cap = document.createElement('figcaption');
      var p = document.createElement('p');
      p.className = 'tier-proj';
      p.innerHTML = '<span class="dot" aria-hidden="true"></span><span class="sep" aria-hidden="true">•</span><small></small>';
      p.insertBefore(document.createTextNode(s.p.title), p.querySelector('.sep'));
      p.querySelector('small').textContent = s.p.promotor || '';
      if (!s.p.promotor) p.removeChild(p.querySelector('.sep'));
      cap.appendChild(p);
      fig.appendChild(img);
      fig.appendChild(cap);
      box.appendChild(fig);
    });
  }
  document.querySelectorAll('[data-tier-random]').forEach(randomSlides);

  document.querySelectorAll('[data-tier-slider]').forEach(function (slider) {
    var slides = slider.querySelectorAll('.tier-slides > figure');
    var i = 0, timer = null, visible = false, held = false;
    if (slides.length < 2) return;

    // hidden slides carry their image in data-src/data-srcset: it is only
    // downloaded once that slide is next in line
    function load(n) {
      var img = slides[(n + slides.length) % slides.length].querySelector('img');
      if (!img || !img.dataset.src) return;
      if (img.dataset.srcset) img.srcset = img.dataset.srcset;
      img.src = img.dataset.src;
      img.loading = 'eager';
      img.removeAttribute('data-srcset');
      img.removeAttribute('data-src');
    }
    function go(n) {
      slides[i].classList.remove('active');
      slides[i].setAttribute('aria-hidden', 'true');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('active');
      slides[i].removeAttribute('aria-hidden');
      load(i + 1);
    }
    function run() {
      clearInterval(timer); timer = null;
      if (!still && visible && !held) timer = setInterval(function () { go(i + 1); }, DELAY);
    }
    function hold(on) { held = on; run(); }

    // only rotate while on screen; fetch the next image once it is close
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) load(i + 1);
      }, { rootMargin: '400px 0px' }).observe(slider);
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting; run();
      }, { threshold: 0.3 }).observe(slider);
    } else { load(i + 1); visible = true; run(); }

    // pause while the mouse is over the images (not the card: reading it
    // shouldn't stop them). Mouse only: a tap would otherwise "enter" and
    // never leave, stopping the images for good on phones.
    slider.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hold(true); });
    slider.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hold(false); });

    // swipe (touch)
    var x0 = null, y0 = null;
    slider.addEventListener('touchstart', function (e) {
      x0 = e.touches[0].clientX; y0 = e.touches[0].clientY;
    }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) { go(dx < 0 ? i + 1 : i - 1); run(); }
      x0 = null;
    }, { passive: true });
  });

  // services dropdowns: one open per tier; opening and closing slide (the
  // height) with the text fading in. Done here rather than in CSS so it moves
  // in every browser (Safari has no ::details-content). On phones they all
  // start closed, so the list reads at a glance.
  var phone = window.matchMedia && matchMedia('(max-width: 799px)').matches;
  var EASE = 'cubic-bezier(.22, .61, .36, 1)';

  function setOpen(d, open, animate) {
    var li = d.parentElement;
    var summary = d.querySelector('summary');
    var text = d.querySelector('p');
    if (d._open === open) return;
    d._open = open;
    li.classList.toggle('is-open', open);
    var from = d.getBoundingClientRect().height; // mid-animation too: no jump
    if (d._anim) d._anim.cancel();
    if (!animate || still || !d.animate) { d.open = open; return; }

    d.open = true; // the text must be laid out to measure / animate it
    var to = open ? d.offsetHeight : summary.offsetHeight;
    d.style.overflow = 'hidden';
    var anim = d._anim = d.animate({ height: [from + 'px', to + 'px'] },
      { duration: open ? 420 : 320, easing: EASE });
    if (text) {
      text.animate(open
        ? [{ opacity: 0, transform: 'translateY(-8px)' }, { opacity: 1, transform: 'none' }]
        : [{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'translateY(-4px)' }],
        { duration: open ? 360 : 200, delay: open ? 80 : 0, easing: EASE, fill: 'both' })
        .onfinish = function () { this.cancel(); };
    }
    function done() {
      if (d._anim !== anim) return;
      d._anim = null;
      d.style.overflow = '';
      d.open = d._open;
    }
    anim.onfinish = done;
    anim.oncancel = function () { if (d._anim === anim) d._anim = null; d.style.overflow = ''; };
  }

  document.querySelectorAll('.tier-services').forEach(function (list) {
    var items = Array.prototype.slice.call(list.querySelectorAll('details'));
    items.forEach(function (d) {
      d._open = d.open;
      if (phone) setOpen(d, false, false);
      d.querySelector('summary').addEventListener('click', function (e) {
        e.preventDefault(); // the native toggle has no motion
        var open = !d._open;
        if (open) items.forEach(function (o) { if (o !== d) setOpen(o, false, true); });
        setOpen(d, open, true);
      });
    });
  });

  var select = document.getElementById('services');
  document.querySelectorAll('.tier-cta[data-pack]').forEach(function (a) {
    a.addEventListener('click', function () {
      if (select) select.value = a.getAttribute('data-pack');
    });
  });
})();
