<?php /* Scripts do fim da página e dados estruturados. */ ?>
<style nonce="<?= NONCE ?>">.grecaptcha-badge{ visibility: hidden !important; }</style>
<script src="<?= asset('scripts/jquery-3.6.4.min.js') ?>" nonce="<?= NONCE ?>"></script>
<script nonce="<?= NONCE ?>">
    window.evento = 'geral';
    window.produto = 'geral';
    window.origem = 'geral';
</script>
<link nonce="<?= NONCE ?>" rel="stylesheet" href="https://unpkg.com/lenis@1.3.26/dist/lenis.css">
<script nonce="<?= NONCE ?>" src="https://unpkg.com/lenis@1.3.26/dist/lenis.min.js"></script>
<script nonce="<?= NONCE ?>">new Lenis({ autoRaf: true, autoToggle: true, anchors: true, allowNestedScroll: true, naiveDimensions: true, stopInertiaOnNavigate: true })</script>
<script src="<?= asset('scripts/main.js') ?>" nonce="<?= NONCE ?>"></script>
<?php if (!empty($pagina['landing'])): ?>
<?php foreach (['galeria', 'vshow', 'nav', 'tiers', 'projetos'] as $js): ?>
<script src="<?= asset("scripts/$js.js") ?>" nonce="<?= NONCE ?>"></script>
<?php endforeach; ?>
<?php endif; ?>
<script src="<?= asset('scripts/forms.js') ?>" nonce="<?= NONCE ?>"></script>

<script type="application/ld+json" nonce="<?= NONCE ?>">
    { "@context" : "http://schema.org",
      "@type" : "Organization",
      "name" : "powered by VIRIATO",
      "url" : "https://viriato.com.pt/",
      "logo": "https://viriato.com.pt/images/android-icon-192x192.png",
      "contactPoint" : [
      { "@type" : "ContactPoint",
        "contactType" : "customer service",
        "contactOption" : ["HearingImpairedSupported"] ,
        "areaServed" : "PT"
      }  ]
    }
</script>

<script type="application/ld+json" nonce="<?= NONCE ?>">
    {  "@context" : "http://schema.org",
       "@type" : "WebSite",
       "name" : "powered by VIRIATO",
       "alternateName" : "powered by VIRIATO",
       "url" : "https://viriato.com.pt/"
    }
</script>

<script type="application/ld+json" nonce="<?= NONCE ?>">
    {
      "@context": "http://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "item": { "@id": "https://viriato.com.pt/", "name": "powered by VIRIATO" } },
        { "@type": "ListItem", "position": 2, "item": { "@id": "<?= SITE_URL ?>", "name": "Imobiliário" } }
      ]
    }
</script>

</body>

</html>
