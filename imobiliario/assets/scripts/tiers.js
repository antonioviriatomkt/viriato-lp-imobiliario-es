/* Thinking 360° — Launch / Experience / Growth, in the layout of the
   viriato.com.pt homepage services (V-SHOW®): images beside a card.

   - Images change on their own every 5 s (crossfade), only while the tier is
     on screen; they pause under the mouse, and don't move
     for visitors who ask for reduced motion. Swipe changes them on phones.
     Only the image on show and the next two are downloaded (phones on mobile
     data), in the size the screen needs (srcset in images/tiers/). A slide
     only changes once the next image is downloaded and decoded (8 s at most),
     so the crossfade never shows an empty or half-drawn image.
   - A slide can be a video: it plays while on screen and the next slide
     comes when it ends; only loaded when it is next in line.
   - Experience (data-tier-manual) doesn't rotate: opening a service row
     shows its image or video, which loops.
   - Services with a description open like a dropdown (one at a time); a row
     with data-media="…" brings up the slide with the same data-media
     (Experience and Growth). Rows without a description can instead be
     buttons (li.has-media) that only pick the slide.
   - Launch (data-tier-random="12") shows random images from the
     developments' galleries (window.GALERIAS, galeria.js), a new mix on every
     visit; the slides in the HTML are only the fallback without JS.
   - Experience and Growth on phones (data-media-in-slot): the media opens
     inside the service row that shows it, not above the card.
   - "Pedir proposta …" preselects the pack in the contact form. */
(function () {
  var DELAY = 5000;
  var WAIT = 8000; // longest a slide waits for the next image before moving on anyway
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
    var i = 0, timer = null, token = 0, visible = false, held = false;
    // data-tier-manual: nothing moves on its own, the service rows choose
    var manual = slider.hasAttribute('data-tier-manual');
    if (!slides.length || (slides.length < 2 && !slides[0].querySelector('video'))) return;

    function video(n) { return slides[n].querySelector('video'); }

    // hidden slides carry their image in data-src/data-srcset (videos: on
    // their <source>s): it is only downloaded once that slide is next in line
    function load(n) {
      var fig = slides[(n + slides.length) % slides.length];
      // every image of the slide (a slide can hold several: Growth)
      fig.querySelectorAll('img[data-src]').forEach(function (img) {
        // eager before the src: Safari otherwise keeps it waiting as lazy
        // (images out of view in a moving track never start)
        img.loading = 'eager';
        if (img.dataset.srcset) img.srcset = img.dataset.srcset;
        img.src = img.dataset.src;
        img.removeAttribute('data-srcset');
        img.removeAttribute('data-src');
      });
      var v = fig.querySelector('video');
      if (v && !v._loaded) {
        v._loaded = true;
        v.querySelectorAll('source[data-src]').forEach(function (src) {
          src.src = src.dataset.src;
          src.removeAttribute('data-src');
        });
        v.preload = 'auto';
        v.load();
      }
    }
    function go(n) {
      var v = video(i);
      if (v) v.pause();
      slides[i].classList.remove('active');
      slides[i].setAttribute('aria-hidden', 'true');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('active');
      slides[i].removeAttribute('aria-hidden');
      v = video(i);
      load(i);
      if (v) { try { v.currentTime = 0; } catch (e) {} }
      // manual: a slide only loads when chosen; otherwise the next two are
      // fetched ahead, so a slow image has ~10 s instead of 5 to arrive
      if (!manual) { load(i + 1); load(i + 2); }
    }
    // cb once every image of slide n is downloaded and decoded (or failed),
    // at most WAIT ms: the crossfade never reveals an empty or half-drawn image
    function ready(n, cb) {
      var imgs = slides[(n + slides.length) % slides.length].querySelectorAll('img');
      var left = imgs.length + 1, done = false;
      function one() { if (--left === 0 && !done) { done = true; clearTimeout(cap); cb(); } }
      var cap = setTimeout(function () { if (!done) { done = true; cb(); } }, WAIT);
      imgs.forEach(function (img) {
        function decoded() { if (img.decode) img.decode().then(one, one); else one(); }
        if (img.complete && img.naturalWidth) decoded();
        else if (img.complete && img.getAttribute('src')) one(); // broken: don't wait
        else {
          img.addEventListener('load', decoded, { once: true });
          img.addEventListener('error', one, { once: true });
        }
      });
      one();
    }
    // a video plays to the end and then hands over (or starts again while
    // the mouse is over it); images stay DELAY each
    // DELAY on each image, then on to the next as soon as it is ready
    function run() {
      clearTimeout(timer); timer = null; token++;
      var v = video(i);
      if (v) {
        if (!still && visible) { load(i); var p = v.play(); if (p && p.catch) p.catch(function () {}); }
        else v.pause();
        return;
      }
      if (manual || still || !visible || held) return;
      var t = token;
      timer = setTimeout(function () {
        load(i + 1);
        ready(i + 1, function () { if (t === token) { go(i + 1); run(); } });
      }, DELAY);
    }
    function hold(on) { held = on; run(); }

    slides.forEach(function (fig, n) {
      var v = fig.querySelector('video');
      if (!v) return;
      if (still) v.controls = true; // reduced motion: no autoplay, play on request
      if (manual || slides.length < 2) v.loop = true;
      v.addEventListener('ended', function () {
        if (n !== i) return;
        if (held || slides.length < 2) { v.currentTime = 0; run(); }
        else { go(i + 1); run(); }
      });
    });

    // opening a service row shows its image or video (data-media)
    slider._show = function (key) {
      for (var k = 0; k < slides.length; k++) {
        if (slides[k].getAttribute('data-media') === key) {
          if (k !== i) { go(k); run(); }
          return;
        }
      }
    };

    // only rotate while on screen; fetch the next image once it is close
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { load(i); if (!manual) { load(i + 1); load(i + 2); } }
      }, { rootMargin: '400px 0px' }).observe(slider);
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting; run();
      }, { threshold: 0.3 }).observe(slider);
    } else { load(i); if (!manual) { load(i + 1); load(i + 2); } visible = true; run(); }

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
      if (x0 === null || manual) return;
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

  // Experience and Growth on phones (data-media-in-slot): the images and
  // videos open inside the service row that shows them, below its text and
  // above the next row, rather than above the card, where a visitor who
  // opened a lower row wouldn't scroll back up to see them. Follows the
  // width as it changes (a resized window, a turned tablet).
  var small = window.matchMedia ? matchMedia('(max-width: 799px)') : null;
  function isSmall() { return !!(small && small.matches); }

  // moving the media out of a row above the one tapped would pull that row
  // up under the finger: scroll by the same amount so it stays put
  function keepPlace(el, change) {
    var top = el.getBoundingClientRect().top;
    change();
    var dy = el.getBoundingClientRect().top - top;
    if (dy) window.scrollBy({ top: dy, behavior: 'instant' }); // the page has smooth scrolling
  }
  function above(a, b) { return !!(a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING); }

  // where the media goes on phones: Growth's chosen row; in Experience the
  // open row, or else (hidden, closed) the first row with media
  var slotTiers = [];
  document.querySelectorAll('.tier[data-media-in-slot]').forEach(function (tier) {
    var media = tier.querySelector('.tier-media'), list = tier.querySelector('.tier-services');
    if (media && list) slotTiers.push({ tier: tier, media: media, list: list, home: media.parentElement, next: media.nextSibling });
  });
  function slotOf(tier) {
    for (var k = 0; k < slotTiers.length; k++) if (slotTiers[k].tier === tier) return slotTiers[k];
    return null;
  }
  function slotFor(t) {
    return t.list.querySelector('li.has-media.is-active')
      || t.list.querySelector('li[data-media].is-open > details')
      || t.list.querySelector('li[data-media] > details')
      || t.list.querySelector('li.has-media');
  }
  function placeAll() {
    slotTiers.forEach(function (t) {
      if (isSmall()) {
        var to = slotFor(t);
        if (to && t.media.parentElement !== to) to.appendChild(t.media);
      } else {
        if (t.media.parentElement !== t.home) t.home.insertBefore(t.media, t.next);
        // Growth closed on a phone, then widened: the row of what shows is chosen again
        var rows = Array.prototype.slice.call(t.list.querySelectorAll('li.has-media'));
        if (rows.length && !t.list.querySelector('li.has-media.is-active')) {
          var cur = t.media.querySelector('.tier-slides > figure.active');
          var key = cur && cur.getAttribute('data-media');
          setActive(rows, rows.filter(function (o) { return o.getAttribute('data-media') === key; })[0] || null);
        }
      }
    });
  }

  document.querySelectorAll('.tier-services').forEach(function (list) {
    var tier = list.closest('.tier');
    var slider = tier && tier.querySelector('[data-tier-slider]');
    var slot = slotOf(tier);
    var items = Array.prototype.slice.call(list.querySelectorAll('details'));
    items.forEach(function (d) {
      d._open = d.open;
      if (phone) setOpen(d, false, false);
      d.querySelector('summary').addEventListener('click', function (e) {
        e.preventDefault(); // the native toggle has no motion
        var open = !d._open;
        var key = d.parentElement.getAttribute('data-media');
        if (open && slot && key && isSmall()) {
          // rows above close at once (and the page keeps its place); rows
          // below still close smoothly
          keepPlace(d, function () {
            items.forEach(function (o) { if (o !== d) setOpen(o, false, !above(o, d)); });
            d.appendChild(slot.media);
          });
        } else if (open) items.forEach(function (o) { if (o !== d) setOpen(o, false, true); });
        if (open && key && slider && slider._show) slider._show(key);
        setOpen(d, open, true);
      });
    });
  });

  // Growth: rows without a description (li.has-media > button) pick what
  // shows beside them; the chosen one stays open. On phones the media opens
  // below the row, and the row opens and closes like Experience's (one at a
  // time; tapping the open one closes it).
  function setActive(rows, li) {
    rows.forEach(function (o) {
      o.classList.toggle('is-active', o === li);
      o.querySelector('button').setAttribute('aria-pressed', o === li ? 'true' : 'false');
    });
  }
  // slide an element's height from what it was before change() to after
  function slide(el, from) {
    var to = el.offsetHeight;
    if (still || !el.animate || from === to) return;
    el.style.overflow = 'hidden';
    var a = el.animate({ height: [from + 'px', to + 'px'] },
      { duration: to > from ? 420 : 320, easing: EASE });
    a.onfinish = a.oncancel = function () { el.style.overflow = ''; };
  }

  document.querySelectorAll('.tier-services').forEach(function (list) {
    var rows = Array.prototype.slice.call(list.querySelectorAll('li.has-media'));
    if (!rows.length) return;
    var tier = list.closest('.tier');
    var slider = tier && tier.querySelector('[data-tier-slider]');
    var slot = slotOf(tier);
    rows.forEach(function (li) {
      li.querySelector('button').addEventListener('click', function (e) {
        // main.js has a document-wide handler for "li button" that slides
        // down and scrolls to the div after the button: here, the media
        e.stopPropagation();
        if (!slot || !isSmall()) {
          setActive(rows, li);
          if (slider && slider._show) slider._show(li.getAttribute('data-media'));
          return;
        }
        var prev = list.querySelector('li.has-media.is-active');
        var h = li.offsetHeight, hp = prev && prev.offsetHeight;
        if (prev === li) { setActive(rows, null); slide(li, h); return; } // close
        if (slider && slider._show) slider._show(li.getAttribute('data-media'));
        // a row above closes at once and the page keeps its place; a row
        // below closes smoothly
        keepPlace(li, function () { setActive(rows, li); li.appendChild(slot.media); });
        slide(li, h);
        if (prev && !above(prev, li)) slide(prev, hp);
      });
    });
  });

  placeAll();
  if (small) {
    if (small.addEventListener) small.addEventListener('change', placeAll);
    else if (small.addListener) small.addListener(placeAll);
  }

  // Growth's stage sizes its content from the slot (--cw/--ch, landing.css)
  document.querySelectorAll('.growth-media').forEach(function (box) {
    function measure() {
      box.style.setProperty('--cw', box.clientWidth + 'px');
      box.style.setProperty('--ch', box.clientHeight + 'px');
    }
    measure();
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(box);
    else window.addEventListener('resize', measure);
  });

  var select = document.getElementById('services');
  document.querySelectorAll('.tier-cta[data-pack]').forEach(function (a) {
    a.addEventListener('click', function () {
      if (select) select.value = a.getAttribute('data-pack');
    });
  });
})();
