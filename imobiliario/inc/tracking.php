<?php /* Meta Pixel + PostHog. Estava só no servidor (adicionado lá a 10/12/2026);
 * copiado do site ao vivo a 19/12/2026. Só na landing (como no site), e não sai nas páginas da Vercel. */ ?>
<!-- v3 2026-12-10. Meta Pixel (1176458278521845) + PostHog. PostHog counts visits cookieless until analytics consent; pixel only with social consent. -->
<script nonce="230230d3d82ce796c18a761f8cfb29315182a8d9125f60a1017bffdf47462b07">
(function () {
  var META_PIXEL_ID = '1176458278521845';
  var POSTHOG_KEY = 'phc_zRKdKXEJXCD5ykAYyqr4kotuffYtVFfmvkgFEcG7wGhf';

  function readCookie(name) {
    var m = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : '';
  }
  var c = readCookie('ViriatoSiteCookies');
  c = c ? c.split('&&') : [];
  var hasConsentCookie = document.cookie.indexOf('ViriatoSiteCookies=') !== -1;
  var hasSocial = c.indexOf('social') !== -1;
  var hasAnalytics = c.indexOf('analytics') !== -1;

  /* ---------- PostHog: always on; cookieless (memory) until analytics consent ---------- */
  !function(t,e){var o,n,p,r;e.__SV||(window.posthog=e,e._i=[],e.init=function(i,s,a){function g(t,e){var o=e.split(".");2==o.length&&(t=t[o[0]],e=o[1]),t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}}(p=t.createElement("script")).type="text/javascript",p.crossOrigin="anonymous",p.async=!0,p.src=s.api_host.replace(".i.posthog.com","-assets.i.posthog.com")+"/static/array.js",(r=t.getElementsByTagName("script")[0]).parentNode.insertBefore(p,r);var u=e;for(void 0!==a?u=e[a]=[]:a="posthog",u.people=u.people||[],u.toString=function(t){var e="posthog";return"posthog"!==a&&(e+="."+a),t||(e+=" (stub)"),e},u.people.toString=function(){return u.toString(1)+".people (stub)"},o="init capture register register_once unregister identify alias set_config reset opt_in_capturing opt_out_capturing has_opted_in_capturing has_opted_out_capturing get_distinct_id getFeatureFlag isFeatureEnabled onFeatureFlags reloadFeatureFlags group".split(" "),n=0;n<o.length;n++)g(u,o[n]);e._i.push([i,s,a])},e.__SV=1)}(document,window.posthog||[]);
  posthog.init(POSTHOG_KEY, {
    api_host: 'https://eu.i.posthog.com',
    defaults: '2025-05-24',
    person_profiles: 'identified_only',
    persistence: hasAnalytics ? 'localStorage+cookie' : 'memory',
    autocapture: hasAnalytics,
    disable_session_recording: !hasAnalytics,
    disable_surveys: !hasAnalytics
  });
  posthog.register({
    consent_state: hasConsentCookie ? (hasAnalytics ? 'analytics_granted' : 'analytics_denied') : 'no_choice_yet',
    consent_social: hasSocial
  });

  /* ---------- Meta Pixel: only with social/ads consent ---------- */
  if (hasSocial) {
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', META_PIXEL_ID);
    fbq('track', 'PageView', {}, { eventID: 'pv_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10) });
  }

  /* ---------- Consent choice event (accept and reject) ---------- */
  var lastButton = '';
  var consentSent = false;
  if (window.jQuery) {
    jQuery(document).on('pointerdown touchstart', 'section.cookies button', function () {
      lastButton = this.className.split(' ')[0];
    });
    jQuery(document).on('click', 'section.cookies button.save, section.cookies button.accept', function () {
      if (consentSent) return;
      consentSent = true;
      var chosen = [];
      jQuery('section.cookies.settings div.form input:checked').each(function () { chosen.push(this.value); });
      var a = chosen.indexOf('analytics') !== -1, s = chosen.indexOf('social') !== -1;
      posthog.capture('cookie_consent', {
        consent_choice: (a && s) ? 'accept_all' : (!a && !s ? 'reject_all' : 'custom'),
        consent_button: lastButton || this.className.split(' ')[0],
        consent_analytics: a,
        consent_social: s,
        consent_values: chosen.join(',')
      }, { send_instantly: true, transport: 'sendBeacon' });
    });
  }

  /* ---------- Map existing dataLayer events ---------- */
  /* whatsapp_click is only a tap. The lead ("whatsapp_opened") is counted when the visitor
     actually leaves the page for WhatsApp for 5s or more (filters out mis-taps). */
  var MAP = {
    generate_lead:   'Lead',
    whatsapp_opened: 'Contact',
    phone_click:     'Contact',
    email_click:     'Contact'
  };
  var WA_MIN_AWAY_MS = 5000;   // time away from the page that counts as a real WhatsApp open
  var WA_TAP_WINDOW_MS = 5000; // page must be left within this time after the tap
  var pendingWa = null;

  function track(name, props, opts) {
    var eventId = name + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
    var meta = MAP[name] || null;
    if (meta && hasSocial && window.fbq) fbq('track', meta, props, { eventID: eventId });
    var fbp = readCookie('_fbp'), fbc = readCookie('_fbc');
    posthog.capture(name, Object.assign({ event_id: eventId, meta_event: meta, fbp: fbp || null, fbc: fbc || null }, props), opts);
  }

  function handle(obj) {
    if (!obj || typeof obj !== 'object') return;
    if (obj.event !== 'whatsapp_click' && !MAP[obj.event]) return;
    var props = {
      content_name: 'imobiliario',
      content_category: obj.produto || 'geral',
      origem_cta: obj.origem_cta || ''
    };
    track(obj.event, props);
    if (obj.event === 'whatsapp_click') pendingWa = { tapAt: Date.now(), hiddenAt: 0, props: props };
  }

  function waOpened(awayMs, returned) {
    if (!pendingWa) return;
    var p = pendingWa; pendingWa = null;
    track('whatsapp_opened', Object.assign({
      time_away_seconds: Math.round(awayMs / 1000),
      returned_to_page: returned
    }, p.props), { send_instantly: true, transport: 'sendBeacon' });
  }

  document.addEventListener('visibilitychange', function () {
    if (!pendingWa) return;
    var now = Date.now();
    if (document.visibilityState === 'hidden') {
      if (!pendingWa.hiddenAt && now - pendingWa.tapAt <= WA_TAP_WINDOW_MS) pendingWa.hiddenAt = now;
      else if (!pendingWa.hiddenAt) pendingWa = null;
    } else if (pendingWa.hiddenAt) {
      var away = now - pendingWa.hiddenAt;
      if (away >= WA_MIN_AWAY_MS) waOpened(away, true);
      else pendingWa = null; // came straight back: mis-tap
    }
  });
  window.addEventListener('pagehide', function () {
    // left for WhatsApp and the page is closed/discarded without coming back
    if (pendingWa && pendingWa.hiddenAt) waOpened(Date.now() - pendingWa.hiddenAt, false);
  });

  window.dataLayer = window.dataLayer || [];
  var origPush = window.dataLayer.push;
  window.dataLayer.push = function () {
    var r = origPush.apply(window.dataLayer, arguments);
    for (var i = 0; i < arguments.length; i++) { try { handle(arguments[i]); } catch (e) {} }
    return r;
  };
})();
</script>
