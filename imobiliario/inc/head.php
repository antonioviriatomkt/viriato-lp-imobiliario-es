<?php
/* <head> e abertura do <body>. Espera $pagina = [
 *   'url'     => URL público da página (canonical / og:url),
 *   'landing' => true na landing (carrega landing.css),
 * ] */
$titulo = 'Marketing imobiliário para novos empreendimentos | Viriato';
$descricao = 'Renders 3D, identidade, visitas virtuais, websites, vídeo e marketing para apresentar, lançar e vender projetos imobiliários. Fale-nos do seu projeto.';
$imagem = 'https://viriato.com.pt/media/powered-by-VIRIATO.jpg';
?><!DOCTYPE html>
<html class="no-js landing" lang="pt">

<head>

    <script nonce="<?= NONCE ?>">
        // Define dataLayer and the gtag function.
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        // Set default consent to 'denied' as a placeholder
        // Determine actual values based on your own requirements
        gtag('set', 'ads_data_redaction', true);
        gtag('set', 'url_passthrough', true);
        gtag('consent', 'default', {
            'ad_storage': 'denied',
            'ad_user_data': 'denied',
            'ad_personalization': 'denied',
            'analytics_storage': 'denied',
            'functionality_storage': 'denied',
            'personalization_storage': 'denied',
            'security_storage': 'granted',
            'wait_for_update': 500
        });
    </script>
    <!-- Google Tag Manager -->
    <script nonce="<?= NONCE ?>">(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-MZC6CVJ');</script>
    <!-- End Google Tag Manager -->

    <meta charset="UTF-8">
    <meta name="description" content="<?= e($descricao) ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($titulo) ?></title>
<?php if (!INDEXAVEL): ?>
    <meta name="robots" content="noindex, nofollow">
<?php endif; ?>

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Security-Policy" content="base-uri 'self'; form-action 'self';">
    <meta name="language" content="pt">
    <meta name="author" content="Viriato & Viriato">

    <meta name="twitter:card" content="photo">
    <meta name="twitter:title" content="<?= e($titulo) ?>">
    <meta name="twitter:description" content="<?= e($descricao) ?>">
    <meta name="twitter:image:src" content="<?= $imagem ?>">

    <meta itemprop="name" content="<?= e($titulo) ?>">
    <meta itemprop="description" content="<?= e($descricao) ?>">
    <meta itemprop="image" content="<?= $imagem ?>">
    <meta property="fb:app_id" content="327330260792833">
    <meta property="og:title" content="<?= e($titulo) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($pagina['url']) ?>">
    <meta property="og:image" content="<?= $imagem ?>">
    <meta property="og:image:url" content="<?= $imagem ?>">
    <meta property="og:description" content="<?= e($descricao) ?>">
    <meta property="og:site_name" content="powered by VIRIATO">
    <meta name="google" content="notranslate">
    <meta name="msapplication-TileColor" content="#FFFFFF">
    <meta name="theme-color" content="#FFFFFF">
    <base href="<?= e(BASE) ?>" />
    <link rel="sitemap" type="application/xml" title="Sitemap" href="https://viriato.com.pt/sitemap" />

    <link rel="canonical" href="<?= e($pagina['url']) ?>"/>
    <link rel="alternate" href="<?= e($pagina['url']) ?>" hreflang="pt" />

    <link rel="preload" href="assets/fonts/indivisible/Indivisible-Regular.woff2" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="<?= asset('styles/mainnew.css') ?>" nonce="<?= NONCE ?>">
    <link rel="stylesheet" href="<?= asset('styles/fonts.css') ?>">
<?php if (!empty($pagina['landing'])): ?>
    <link rel="stylesheet" href="<?= asset('styles/landing.css') ?>">
<?php endif; ?>

    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/images/new/android-icon-96x96.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/images/new/android-icon-192x192.png">
    <link rel="shortcut icon" href="assets/images/new/favicon.ico">
    <meta name="msapplication-TileImage" content="https://viriato.com.pt/imobiliario/assets/images/new/ms-icon-144x144.png">
    <style nonce="<?= NONCE ?>">
                :root {
            --mouse-x: 0;
            --mouse-y: 0;
            --c--1: 11,18,32;
            --c--2: 51,73,93;
            --c--3: 20,42,68;
            --c--4: 77,51,104;
            --color-1:    rgb(var(--c--1));
            --color-1-0:  rgba(var(--c--1),0);
            --color-1-5:  rgba(var(--c--1),.05);
            --color-1-10: rgba(var(--c--1),.1);
            --color-1-15: rgba(var(--c--1),.15);
            --color-1-20: rgba(var(--c--1),.2);
            --color-1-25: rgba(var(--c--1),.25);
            --color-1-30: rgba(var(--c--1),.3);
            --color-1-35: rgba(var(--c--1),.35);
            --color-1-40: rgba(var(--c--1),.4);
            --color-1-45: rgba(var(--c--1),.45);
            --color-1-50: rgba(var(--c--1),.5);
            --color-1-55: rgba(var(--c--1),.55);
            --color-1-60: rgba(var(--c--1),.6);
            --color-1-65: rgba(var(--c--1),.65);
            --color-1-70: rgba(var(--c--1),.7);
            --color-1-75: rgba(var(--c--1),.75);
            --color-1-80: rgba(var(--c--1),.8);
            --color-1-85: rgba(var(--c--1),.85);
            --color-1-90: rgba(var(--c--1),.9);
            --color-1-95: rgba(var(--c--1),.95);

            --color-2:     rgb(var(--c--2));
            --color-2-0:  rgba(var(--c--2),0);
            --color-2-5:  rgba(var(--c--2),.05);
            --color-2-10: rgba(var(--c--2),.1);
            --color-2-15: rgba(var(--c--2),.15);
            --color-2-20: rgba(var(--c--2),.2);
            --color-2-25: rgba(var(--c--2),.25);
            --color-2-30: rgba(var(--c--2),.3);
            --color-2-35: rgba(var(--c--2),.35);
            --color-2-40: rgba(var(--c--2),.4);
            --color-2-45: rgba(var(--c--2),.45);
            --color-2-50: rgba(var(--c--2),.5);
            --color-2-55: rgba(var(--c--2),.55);
            --color-2-60: rgba(var(--c--2),.6);
            --color-2-65: rgba(var(--c--2),.65);
            --color-2-70: rgba(var(--c--2),.7);
            --color-2-75: rgba(var(--c--2),.75);
            --color-2-80: rgba(var(--c--2),.8);
            --color-2-85: rgba(var(--c--2),.85);
            --color-2-90: rgba(var(--c--2),.9);
            --color-2-95: rgba(var(--c--2),.95);
            --grad-principal: radial-gradient(120% 92% at 84% 16%, rgba(66, 95, 109, .72) 0%, rgba(38, 76, 97, .30) 40%, transparent 74%), radial-gradient(96% 74% at 26% 66%, rgba(38, 76, 97, .34) 0%, transparent 68%), linear-gradient(158deg, #101f33 0%, rgb(var(--c--4)) 56%, #070d18 100%);
            --grad-orbes: radial-gradient(58% 112% at 32% 58%, rgba(77, 51, 104, .88) 0%, rgba(77, 51, 104, 0) 66%), radial-gradient(50% 98% at 70% 34%, rgba(51, 73, 93, .82) 0%, rgba(51, 73, 93, 0) 64%), linear-gradient(96deg, rgb(var(--c--3)) 0%, #0b1320 66%);
            --grad-claro: radial-gradient(66% 78% at 24% 32%, #ffffff 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(86% 96% at 6% 98%, #a2e5eb 0%, rgba(162, 229, 235, 0) 64%), radial-gradient(92% 100% at 97% 76%, #bfbadb 0%, rgba(191, 186, 219, 0) 66%), linear-gradient(112deg, #eaf7fa 0%, #e6e6f5 100%);
        }
            </style>

    <script nonce="<?= NONCE ?>">
        window.cookies = {
            'name' : "ViriatoSiteCookies",
            'url' : "assets/cookies-pt.html",
            'footer' : "main",
            'refreshed' : "As tuas preferências foram alteradas. \nGostarias de atualizar a página?"
        }
        window.form = {
            'title' : 'Formulário de contacto',
            'close' : 'Fechar',
            'sending' : 'A enviar',
            'ok' : 'Formulário enviado com sucesso.',
            'error' : 'Ocorreu um erro ao enviar a sua mensagem, por favor volte a tentar novamente mais tarde.',
        };
    </script>
    <script src="<?= asset('scripts/cookies.js') ?>" nonce="<?= NONCE ?>"></script>
</head><body data-locale="pt-PT"  class=" new">
<a class="jump" rel="noopener noreferrer" href="#maincontent">Jump to content</a>
