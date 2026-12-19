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

<?php if (!empty($pagina['landing']) && !defined('VERCEL')) require __DIR__ . '/tracking.php'; ?>

<?php require __DIR__ . '/schema.php'; ?>

</body>

</html>
