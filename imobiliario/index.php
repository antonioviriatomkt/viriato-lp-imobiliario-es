<?php
/* Landing: viriato.com.pt/imobiliario/ */
require __DIR__ . '/inc/config.php';
$pagina = ['url' => SITE_URL, 'landing' => true];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/nav.php';
?>
<main id="maincontent" role="main">
    <header class="hero" data-auto="true" data-time="5">
        <section class="slides">
            <section class="active" data-index="0">
                <div class="video new">
                    <video playsinline="playsinline" loop="loop" autoplay="autoplay" muted="muted" poster="assets/video/hero-poster.webp"><source src="assets/video/hero.mp4" type="video/mp4"></video>
                </div>
                <header>
                    <h1>Iconic. <strong>And sold.</strong></h1>
                    <p class="lead">Na Viriato juntamos tudo numa só equipa: definimos a estratégia da marca e de cada projeto, e produzimos tudo o que é preciso para promover e vender.</p>
                    <ul class="actions">
                        <li><a class="goto" href="#contactoForm"><span>Entre em contacto</span></a></li>
                    </ul>
                </header>
            </section>
        </section>
    </header>
    <section class="hero new" data-auto="true" data-time="5">
        <header>
            <h3>Projetos Selecionados</h3>
        </header>
        <section class="slidercontainer">
            <section class="slides">
                <section class="active" data-index="0" data-gallery="vh">
                    <picture>
                        <img src="assets/images/villa-heaven.webp" alt="Viriato">
                    </picture>
                    <header>
                        <div class="caption">
                            <span></span>
                            <h3>Villa Heaven <br><small>Vale do Lobo, Loulé · VA Properties</small></h3>
                        </div>
                    </header>
                    <span class="timer"></span>
                </section>
                <section class="next" data-index="1" data-gallery="natv">
                    <picture>
                        <img src="assets/images/natura-village.webp" alt="Viriato">
                    </picture>
                    <header>
                        <div class="caption">
                            <span></span>
                            <h3>Natura Village <br>
                                <small>Cristelo · Farimóvel</small></h3>
                            <!--                <a class="tag" href="services.html?filter=virtual">Virtual solutions</a>-->
                        </div>
                    </header>
                    <span class="timer"></span>
                </section>
                <section class="" data-index="2" data-gallery="egv">
                    <picture>
                        <img src="assets/images/evergreen-village.webp" alt="Viriato">
                    </picture>
                    <header>
                        <div class="caption">
                            <span></span>
                            <h3>Evergreen Village <br>
                                <small>Fermentelos, Águeda · UP Investments</small>
                            </h3>
                            <!--                <a class="tag" href="services.html?filter=digital">Digital</a>-->
                        </div>
                    </header>
                    <span class="timer"></span>
                </section>
                <section class="" data-index="3" data-gallery="ep">
                    <picture>
                        <img src="assets/images/evergreen-pure.webp" alt="Viriato">
                    </picture>
                    <header>
                        <div class="caption">
                            <span></span>
                            <h3>Evergreen Pure <br>
                                <small>Santa Joana, Aveiro · UP Investments</small></h3>
                            <!--                <a class="tag" href="services.html?filter=virtual">Virtual solutions</a>-->
                        </div>
                    </header>
                    <span class="timer"></span>
                </section>
                <section class="" data-index="4" data-gallery="torre">
                    <picture>
                        <img src="assets/images/Torre-Master-Suite-2000.webp" alt="Viriato">
                    </picture>
                    <header>
                        <div class="caption">
                            <span></span>
                            <h3>Torre <br>
                                <small>Comporta · Vanguard Properties</small>
                            </h3>
                            <!--                <a class="tag" href="vshow.html">V-SHOW ®</a>-->
                            <!--                <a class="tag" href="projects.html?filter=website">Website</a>-->
                            <!--                <a class="tag" href="projects.html?filter=interior-design">Interior Design</a>-->
                        </div>
                    </header>
                    <span class="timer"></span>
                </section>
            </section>
            <section class="nav">
                <button type="button" title="Anterior" class="nav prev"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M373.85-226.92 120-480.77l253.85-253.85 27.53 27.54-206.07 206.31h645.46v40H196.08l206.3 206.31-28.53 27.54Z"/></svg></button>
                <button type="button" title="Siguiente" class="nav next"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></button>
            </section>
        </section>
    </section>
    <section class="tabs new tiers" id="metodo">
        <header>
            <h2>O nosso método</h2>
            <h3>Thinking&nbsp;360°</h3>
        </header>
        <div class="tiers-list">
        <article class="tier tier-card media-left" id="launch">
            <!-- data-tier-random: tiers.js swaps these for random images from the
                 developments' galleries (galeria.js); these five stay without JS -->
            <div class="tier-media tier-slider" data-tier-slider data-tier-random="12" aria-roledescription="carrossel" aria-label="Imagens Launch">
                <div class="tier-slides">
                    <figure class="active" aria-roledescription="slide" aria-label="1 de 5">
                        <img src="assets/images/tiers/villa-heaven-1080.webp" srcset="assets/images/tiers/villa-heaven-640.webp 640w, assets/images/tiers/villa-heaven-1080.webp 1080w, assets/images/tiers/villa-heaven-1600.webp 1600w, assets/images/tiers/villa-heaven-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Villa Heaven" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Villa Heaven<span class="sep" aria-hidden="true">•</span><small>VA Properties</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="2 de 5" aria-hidden="true">
                        <img data-src="assets/images/tiers/natura-village-identidade-1080.webp" data-srcset="assets/images/tiers/natura-village-identidade-640.webp 640w, assets/images/tiers/natura-village-identidade-1080.webp 1080w, assets/images/tiers/natura-village-identidade-1600.webp 1600w, assets/images/tiers/natura-village-identidade-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Natura Village" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Natura Village<span class="sep" aria-hidden="true">•</span><small>Farimóvel</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="3 de 5" aria-hidden="true">
                        <img data-src="assets/images/tiers/natura-village-1080.webp" data-srcset="assets/images/tiers/natura-village-640.webp 640w, assets/images/tiers/natura-village-1080.webp 1080w, assets/images/tiers/natura-village-1600.webp 1600w, assets/images/tiers/natura-village-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Natura Village" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Natura Village<span class="sep" aria-hidden="true">•</span><small>Farimóvel</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="4 de 5" aria-hidden="true">
                        <img data-src="assets/images/tiers/evergreen-pure-1080.webp" data-srcset="assets/images/tiers/evergreen-pure-640.webp 640w, assets/images/tiers/evergreen-pure-1080.webp 1080w, assets/images/tiers/evergreen-pure-1600.webp 1600w, assets/images/tiers/evergreen-pure-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Evergreen Pure" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Evergreen Pure<span class="sep" aria-hidden="true">•</span><small>UP Investments</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="5 de 5" aria-hidden="true">
                        <img data-src="assets/images/tiers/torre-1080.webp" data-srcset="assets/images/tiers/torre-640.webp 640w, assets/images/tiers/torre-1080.webp 1080w, assets/images/tiers/torre-1600.webp 1600w, assets/images/tiers/torre-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Torre" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Torre<span class="sep" aria-hidden="true">•</span><small>Vanguard Properties</small></p>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="tier-panel">
                <h4>Launch</h4>
                <p>Em planta, o comprador não compra metros quadrados. Compra convicção.</p>
                <p>O Launch constrói-a: um posicionamento assente no mercado local, uma identidade que sustenta o preço por metro quadrado, e os renders, o mapa de acabamentos e o dossier comercial que transformam uma promessa em planta numa reserva assinada.</p>
                <ul class="tier-services">
                    <li class="has-more is-open">
                        <details open>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M740-616.16 697.69-710l-93.84-42.31 93.84-42.3L740-888.46l42.31 93.85 93.84 42.3L782.31-710 740-616.16Zm0 544.62-42.31-93.85-93.84-42.3L697.69-250 740-343.84 782.31-250l93.84 42.31-93.84 42.3L740-71.54ZM355.38-208.47l-84.61-186.92L83.85-480l186.92-84.61 84.61-186.92L440-564.61 626.92-480 440-395.39l-84.62 186.92Zm0-145.53 40-86 86-40-86-40-40-86-40 86-86 40 86 40 40 86Zm0-126Z"/></svg><span>Branding e identidade</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Uma identidade que liga a intenção arquitetónica ao posicionamento no mercado e dá ao seu empreendimento uma voz e uma presença visual próprias.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M212.31-140Q182-140 161-161q-21-21-21-51.31v-535.38Q140-778 161-799q21-21 51.31-21h535.38Q778-820 799-799q21 21 21 51.31v535.38Q820-182 799-161q-21 21-51.31 21H212.31Zm0-60h535.38q4.62 0 8.46-3.85 3.85-3.84 3.85-8.46v-535.38q0-4.62-3.85-8.46-3.84-3.85-8.46-3.85H212.31q-4.62 0-8.46 3.85-3.85 3.84-3.85 8.46v535.38q0 4.62 3.85 8.46 3.84 3.85 8.46 3.85ZM270-290h423.07L561.54-465.38 449.23-319.23l-80-102.31L270-290Zm-70 90v-560 560Z"/></svg><span>Renders 3D</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>As nossas imagens CGI de alta resolução, com correção de cor incluída. Interiores à medida, pensados para o público e o segmento do projeto, com todas as marcas, produtos e modelos especificados.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M557.69-570.15v-52.62q32.62-15.15 68.27-22.73 35.66-7.58 74.04-7.58 24.08 0 46.77 3.43 22.69 3.42 45.54 9.04v50.15q-22.46-7.85-44.66-11.39-22.19-3.54-47.65-3.54-38.38 0-74.35 9.12-35.96 9.12-67.96 26.12Zm0 219.23v-53.39q31.85-15.15 68.08-22.73 36.23-7.57 74.23-7.57 24.08 0 46.77 3.42 22.69 3.42 45.54 9.04V-372q-22.46-7.85-44.66-11.39-22.19-3.53-47.65-3.53-38.38 0-74.35 9.19-35.96 9.19-67.96 26.81Zm0-109.23v-53.39q32.62-15.15 68.27-22.73 35.66-7.58 74.04-7.58 24.08 0 46.77 3.43 22.69 3.42 45.54 9.04v50.15q-22.46-7.85-44.66-11.39-22.19-3.53-47.65-3.53-38.38 0-74.35 9.5-35.96 9.5-67.96 26.5ZM260-319.23q49.69 0 96.69 11.27T450-272.61v-393.24q-42.15-27.46-91.23-41.19-49.08-13.73-98.77-13.73-36 0-67.27 5.65-31.27 5.66-64.27 18.5-4.61 1.54-6.54 4.43-1.92 2.88-1.92 6.34v378.31q0 5.39 3.85 7.89 3.84 2.5 8.46.57 28.46-9.69 60.07-14.92 31.62-5.23 67.62-5.23Zm250 46.62q46.31-24.08 93.31-35.35 47-11.27 96.69-11.27 36 0 67.62 5.23 31.61 5.23 60.07 14.92 4.62 1.93 8.46-.57 3.85-2.5 3.85-7.89v-378.31q0-3.46-1.92-6.15-1.93-2.69-6.54-4.62-33-12.84-64.27-18.5-31.27-5.65-67.27-5.65-49.69 0-98.77 13.73T510-665.85v393.24Zm-30 87.99q-48.38-35.69-104.38-55.15-56-19.46-115.62-19.46-36.61 0-71.92 8.11Q152.77-243 120-227.23q-21.38 9.84-40.69-3.12T60-267.08v-434.3q0-12.93 6.66-24.27Q73.31-737 85.85-742q40.61-19.77 84.65-29.27 44.04-9.5 89.5-9.5 58.38 0 114.08 15.96 55.69 15.97 105.92 47.12 50.23-31.15 105.92-47.12 55.7-15.96 114.08-15.96 45.46 0 89.5 9.5T874.15-742q12.54 5 19.19 16.35 6.66 11.34 6.66 24.27v434.3q0 23.77-20.08 36.35-20.08 12.57-42.23 2.73-32.38-15.39-67.11-23.31-34.73-7.92-70.58-7.92-59.62 0-115.62 19.46-56 19.46-104.38 55.15ZM285-496.69Z"/></svg><span>Brochura</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Uma brochura promocional digital que conta a história do empreendimento, da localização às tipologias, com a identidade e os renders criados para o projeto.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M287.69-535.39 480-850.77l192.31 315.38H287.69ZM700-95.39q-68.85 0-116.73-47.88-47.88-47.88-47.88-116.73t47.88-116.73q47.88-47.88 116.73-47.88t116.73 47.88q47.88 47.88 47.88 116.73t-47.88 116.73Q768.85-95.39 700-95.39Zm-564.61-20v-289.22h289.22v289.22H135.39Zm564.6-39.99q43.93 0 74.28-30.34t30.35-74.27q0-43.93-30.34-74.28t-74.27-30.35q-43.93 0-74.28 30.34t-30.35 74.27q0 43.93 30.34 74.28t74.27 30.35Zm-504.61-20h169.24v-169.24H195.38v169.24Zm198.16-420h172.92L480-734.46l-86.46 139.08Zm86.46 0ZM364.62-344.62ZM700-260Z"/></svg><span>Mapa de acabamentos e materiais</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um documento que apresenta, divisão a divisão, os acabamentos, materiais e marcas especificados, para que o comprador saiba exatamente o que está a reservar.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M170-180q-29.15 0-49.58-20.42Q100-220.85 100-250v-457.69q0-29.15 21.58-50.73T172.31-780h219.61l80 80h315.77q26.85 0 46.31 17.35 19.46 17.34 22.54 42.65H447.38l-80-80H172.31q-5.39 0-8.85 3.46t-3.46 8.85v455.38q0 4.23 2.12 6.92 2.11 2.7 5.57 4.62L261-552.31h666.31l-96.85 322.62q-6.85 22.53-25.65 36.11Q786-180 763.08-180H170Zm60.54-60h540.23l75.46-252.31H306L230.54-240Zm0 0L306-492.31 230.54-240ZM160-640V-720v80Z"/></svg><span>Dossier comercial</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>O kit da sua equipa comercial e dos mediadores parceiros: plantas, áreas, tipologias e argumentos de venda, reunidos num só documento.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="m172.31-780 70 140h120l-70-140h80l70 140h120l-70-140h80l70 140h120l-70-140h95.38Q818-780 839-759q21 21 21 51.31v455.38Q860-222 839-201q-21 21-51.31 21H172.31Q142-180 121-201q-21-21-21-51.31v-455.38Q100-738 121-759q21-21 51.31-21ZM160-580v327.69q0 5.39 3.46 8.85t8.85 3.46h615.38q5.39 0 8.85-3.46t3.46-8.85V-580H160Zm0 0v340-340Z"/></svg><span>Filme promocional</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um vídeo cinematográfico com storytelling. Direção criativa, storyboard e guião, animação 3D, sound design, voz off e pós-produção.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M172.31-180Q142-180 121-201q-21-21-21-51.31v-455.38Q100-738 121-759q21-21 51.31-21h615.38Q818-780 839-759q21 21 21 51.31v455.38Q860-222 839-201q-21 21-51.31 21H172.31Zm0-60H590v-147.69H160v135.38q0 4.62 3.85 8.46 3.84 3.85 8.46 3.85ZM650-240h137.69q4.62 0 8.46-3.85 3.85-3.84 3.85-8.46v-343.07H650V-240ZM160-447.69h430v-147.69H160v147.69Z"/></svg><span>Site do empreendimento</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um site construído à volta da história do projeto, pensado para o seu público e otimizado para levar os contactos gerados pelas campanhas de publicidade diretamente até ao CRM.</p>
                        </details>
                    </li>
                </ul>
                <a class="tier-cta goto" href="#contactoForm" data-pack="Launch"><span class="tier-cta-label"><span class="orb" aria-hidden="true"></span>Pedir proposta Launch</span> <svg viewBox="0 -960 960 960" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></a>
            </div>
        </article>
        <article class="tier tier-card media-right" id="experience" data-media-in-slot>
            <!-- data-tier-manual: no rotation; the service rows (data-media) choose what shows here -->
            <div class="tier-media tier-slider" data-tier-slider data-tier-manual aria-roledescription="carrossel" aria-label="Imagens Experience">
                <div class="tier-slides">
                    <figure class="active" aria-roledescription="slide" aria-label="1 de 3" data-media="vshow">
                        <!-- tiers.js sets the sources when the video is close, plays it
                             while on screen and moves on when it ends -->
                        <video muted playsinline preload="none" poster="assets/video/vshow.webp" aria-label="V-SHOW® — visita virtual 3D">
                            <source data-src="assets/video/vshow-720.mp4" media="(max-width: 799px)" type="video/mp4">
                            <source data-src="assets/video/vshow-1080.mp4" type="video/mp4">
                        </video>
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>V-SHOW®<span class="sep" aria-hidden="true">•</span><small>Visita virtual 3D</small></p>
                        </figcaption>
                    </figure>
                    <figure class="fit" aria-roledescription="slide" aria-label="2 de 3" aria-hidden="true" data-media="app">
                        <!-- interface recording: shown whole (contain) over a blurred copy of its poster -->
                        <img class="tier-bg" data-src="assets/video/app.webp" alt="" loading="lazy" decoding="async">
                        <video muted playsinline preload="none" poster="assets/video/app.webp" aria-label="App interativa 3D">
                            <source data-src="assets/video/app-720.mp4" media="(max-width: 799px)" type="video/mp4">
                            <source data-src="assets/video/app-1080.mp4" type="video/mp4">
                        </video>
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>App interativa 3D<span class="sep" aria-hidden="true">•</span><small>Gémeo digital</small></p>
                        </figcaption>
                    </figure>
                    <figure class="fit" aria-roledescription="slide" aria-label="3 de 3" aria-hidden="true" data-media="mkt">
                        <!-- interface recording: shown whole (contain) over a blurred copy of its poster -->
                        <img class="tier-bg" data-src="assets/video/mkt.webp" alt="" loading="lazy" decoding="async">
                        <video muted playsinline preload="none" poster="assets/video/mkt.webp" aria-label="Marketing Suite">
                            <source data-src="assets/video/mkt-720.mp4" media="(max-width: 799px)" type="video/mp4">
                            <source data-src="assets/video/mkt-1080.mp4" type="video/mp4">
                        </video>
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Marketing Suite<span class="sep" aria-hidden="true">•</span><small>Materiais de venda</small></p>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="tier-panel">
                <h4>Experience</h4>
                <p>Os compradores não deviam ter de imaginar o seu projeto. Deviam poder explorá-lo. Uma plataforma de vendas interativa reúne plantas, imagens 3D e disponibilidades em tempo real num único espaço interativo, onde o interesse se transforma em convicção.</p>
                <ul class="tier-services">
                    <li class="has-more is-open" data-media="vshow">
                        <details open>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="m443.85-187.92-197.7-114.23q-17.07-9.85-26.61-26.31T210-364.62v-228.46q0-19.69 9.54-36.15 9.54-16.46 26.61-26.31l197.7-114.23q17.07-9.84 36.15-9.84t36.15 9.84l197.7 114.23q17.07 9.85 26.61 26.31t9.54 36.15v228.46q0 19.7-9.54 36.16-9.54 16.46-26.61 26.31l-197.7 114.23q-17.07 9.84-36.15 9.84t-36.15-9.84Zm6.15-65.46V-462L270-565.39v200.77q0 3.08 1.54 5.77 1.54 2.7 4.61 4.62L450-253.38Zm60 0 173.85-100.85q3.07-1.92 4.61-4.62 1.54-2.69 1.54-5.77v-200.77L510-462v208.62ZM100-680v-107.69q0-29.92 21.19-51.12Q142.39-860 172.31-860H280v60H172.31q-5.39 0-8.85 3.46t-3.46 8.85V-680h-60Zm180 580H172.31q-29.92 0-51.12-21.19Q100-142.39 100-172.31V-280h60v107.69q0 5.39 3.46 8.85t8.85 3.46H280v60Zm400 0v-60h107.69q5.39 0 8.85-3.46t3.46-8.85V-280h60v107.69q0 29.92-21.19 51.12Q817.61-100 787.69-100H680Zm120-580v-107.69q0-5.39-3.46-8.85t-8.85-3.46H680v-60h107.69q29.92 0 51.12 21.19Q860-817.61 860-787.69V-680h-60ZM480-513.69l178.77-104.16-172.62-99.46q-3.07-1.92-6.15-1.92-3.08 0-6.15 1.92l-172.62 99.46L480-513.69Zm0 33.07Zm0-33.07ZM510-462Zm-60 0Z"/></svg><span>V-SHOW® · Visita virtual 3D</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Uma visita virtual guiada por pontos de interação, para cada tipologia. Imagens 3D esféricas em alta resolução, análise de tráfego e integração com CRM.</p>
                        </details>
                    </li>
                    <li class="has-more" data-media="app">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M292.31-60q-29.92 0-51.12-21.19Q220-102.39 220-132.31v-695.38Q220-858 241-879q21-21 51.31-21h376.92q29.92 0 51.11 21.19 21.2 21.2 21.2 51.12v126.31q16.46 4.3 27.46 17.19 11 12.88 11 29.96v75.38q0 17.08-11 29.97-11 12.88-27.46 17.19v399.38q0 29.92-21.2 51.12Q699.15-60 669.23-60H292.31Zm0-60h376.92q5.38 0 8.85-3.46 3.46-3.46 3.46-8.85v-695.38q0-5.39-3.46-8.85-3.47-3.46-8.85-3.46H292.31q-5.39 0-8.85 3.46t-3.46 8.85v695.38q0 5.39 3.46 8.85t8.85 3.46ZM280-120v-720 720Zm226-604q10.15-10.15 10.15-25.23T506-774.46q-10.15-10.15-25.23-10.15t-25.23 10.15q-10.15 10.15-10.15 25.23T455.54-724q10.15 10.15 25.23 10.15T506-724Z"/></svg><span>App interativa 3D</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um gémeo digital do empreendimento, para percorrer em voo, com interface e imagem de marca personalizáveis e integração com CRM.</p>
                        </details>
                    </li>
                    <li class="has-more" data-media="mkt">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M684.62-604.62h70.76v-70.76h-70.76v70.76Zm0 160h70.76v-70.76h-70.76v70.76Zm0 160h70.76v-70.76h-70.76v70.76ZM660-140v-60h180v-560H467.69v71.77l-60-43.38V-820H900v680H660Zm-600 0v-370l260-185.38L580-510v370H365.39v-190h-90.78v190H60Zm60-60h94.62v-190h210.76v190H520v-280L320-621.23 120-480v280Zm540-350ZM425.38-200v-190H214.62v190-190h210.76v190Z"/></svg><span>Marketing Suite</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um espaço com a sua marca que reúne todas as brochuras, renders e materiais de venda, de um projeto ou de todo o seu portefólio.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M20-248.46v-48.77q0-39.92 41.69-65.58 41.7-25.65 108.7-25.65 11.07 0 22.3.69t22.62 2.69q-11.69 18.7-17.35 38.81-5.65 20.12-5.65 41.27v56.54H20Zm240 0v-55q0-28.09 15.77-51.35 15.77-23.27 45.46-40.57 29.69-17.31 70.16-25.96 40.46-8.66 88.46-8.66 48.92 0 89.38 8.66 40.46 8.65 70.15 25.96 29.7 17.3 45.16 40.57Q700-331.55 700-303.46v55H260Zm507.69 0v-56.42q0-22.57-5.34-42.54-5.35-19.96-16.04-37.66 11.77-2 22.5-2.69t21.19-.69q67 0 108.5 25.35 41.5 25.34 41.5 65.88v48.77H767.69Zm-444.61-60h314.46v-4.23q-6.15-24.23-51.08-40.77Q541.54-370 480-370q-61.54 0-106.46 16.54-44.93 16.54-50.46 40.77v4.23Zm-152.8-118.85q-28.28 0-48.32-20.11t-20.04-48.35q0-28.61 20.12-48.34 20.11-19.73 48.35-19.73 28.61 0 48.53 19.73 19.93 19.73 19.93 48.46 0 27.88-19.72 48.11-19.71 20.23-48.85 20.23Zm619.72 0q-28 0-48.23-20.23-20.23-20.23-20.23-48.11 0-28.73 20.23-48.46t48.3-19.73q28.93 0 48.66 19.73 19.73 19.73 19.73 48.34 0 28.24-19.68 48.35-19.68 20.11-48.78 20.11ZM480.14-460q-43.22 0-73.6-30.29-30.38-30.28-30.38-73.55 0-44.14 30.28-73.99 30.29-29.86 73.56-29.86 44.13 0 73.99 29.82 29.85 29.81 29.85 73.89 0 43.21-29.81 73.6Q524.21-460 480.14-460Zm.05-60q18.35 0 31-12.84 12.66-12.85 12.66-31.2 0-18.34-12.61-31-12.61-12.65-31.24-12.65-18.15 0-31 12.61-12.85 12.6-12.85 31.24 0 18.15 12.85 31Q461.85-520 480.19-520Zm.43 211.54ZM480-563.84Z"/></svg><span>Eventos de lançamento</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Convites, apresentações e materiais de apoio no local, para eventos de lançamento e sessões com mediadores.</p>
                        </details>
                    </li>
                </ul>
                <a class="tier-cta goto" href="#contactoForm" data-pack="Experience"><span class="tier-cta-label"><span class="orb" aria-hidden="true"></span>Pedir proposta Experience</span> <svg viewBox="0 -960 960 960" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></a>
            </div>
        </article>
        <article class="tier tier-card media-left" id="growth" data-media-in-slot>
            <!-- data-tier-manual: the service rows (data-media) choose what shows here.
                 Serralves Garden (VA Properties): real ads and posts from the campaign -->
            <div class="tier-media tier-slider growth-media" data-tier-slider data-tier-manual aria-roledescription="carrossel" aria-label="Exemplos Growth — Serralves Garden">
                <div class="tier-slides">
                    <figure class="active stage" aria-roledescription="slide" aria-label="1 de 2" data-media="ads">
                        <div class="stage-ads">
                            <img class="ad-story" src="assets/images/growth/ad-story.webp" width="720" height="1280" alt="Anúncio story Serralves Garden: Boavista, 14 apartamentos T2 e T3, desde 770.000€" loading="lazy" decoding="async">
                            <img class="ad-feed" src="assets/images/growth/ad-feed.webp" width="864" height="1080" alt="Anúncio feed Serralves Garden: Boavista, T2 a T3, desde 770.000€" loading="lazy" decoding="async">
                        </div>
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Serralves Garden<span class="sep" aria-hidden="true">•</span><small>Anúncios Meta</small></p>
                        </figcaption>
                    </figure>
                    <figure class="stage" aria-roledescription="slide" aria-label="2 de 2" aria-hidden="true" data-media="social">
                        <div class="stage-post">
                            <div class="post-card">
                                <!-- a carousel post: the slides join into one image, so it scrolls
                                     like a swipe; the first one is repeated at the end for the loop.
                                     Plain src (not data-src, lazy or async): Safari showed them broken -->
                                <div class="post-track">
                                    <img src="assets/images/growth/post-1.webp" width="864" height="1080" alt="Publicação Serralves Garden: Discover the Boavista lifestyle in the heart of Porto">
                                    <img src="assets/images/growth/post-2.webp" width="864" height="1080" alt="Publicação Serralves Garden, slide 2: cozinha">
                                    <img src="assets/images/growth/post-3.webp" width="864" height="1080" alt="Publicação Serralves Garden, slide 3: sala">
                                    <img src="assets/images/growth/post-4.webp" width="864" height="1080" alt="Publicação Serralves Garden, slide 4: quarto">
                                    <img src="assets/images/growth/post-5.webp" width="864" height="1080" alt="Publicação Serralves Garden, slide 5: a place to live, dream and grow up in safety">
                                    <img src="assets/images/growth/post-6.webp" width="864" height="1080" alt="Publicação Serralves Garden, slide 6: serralvesgardenboavista.pt, VA Properties">
                                    <img src="assets/images/growth/post-1.webp" width="864" height="1080" alt="">
                                </div>
                            </div>
                            <div class="post-dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        </div>
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Serralves Garden<span class="sep" aria-hidden="true">•</span><small>Instagram</small></p>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="tier-panel">
                <h4>Growth</h4>
                <p>O Growth é o estúdio de conteúdos do seu projeto.</p>
                <p>Produzimos tudo o que as equipas comerciais e de marketing precisam, para anúncios, imprensa, newsletters, eventos e redes sociais, com a mesma história e as mesmas imagens criadas no Launch, até à última fração vendida.</p>
                <ul class="tier-services">
                    <li class="has-more is-open" data-media="ads">
                        <details open>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M718.46-450v-60h144.62v60H718.46Zm45.69 269.23-115.69-86.77 36.46-47.84 115.69 86.76-36.46 47.85Zm-80.77-465.38L646.92-694l115.69-86.77 36.47 47.85-115.7 86.77ZM210-220.77v-156.15h-40.77q-29.92 0-51.11-21.2-21.2-21.19-21.2-51.11v-61.54q0-29.92 21.2-51.11 21.19-21.2 51.11-21.2h154.62L503.08-690v420L323.85-376.92H270v156.15h-60Zm233.08-155.84v-206.78l-102.62 60.31H169.23q-4.61 0-8.46 3.85-3.85 3.85-3.85 8.46v61.54q0 4.61 3.85 8.46 3.85 3.85 8.46 3.85h171.23l102.62 60.31Zm115.38 21.38v-249.54q23.54 21.31 37.92 53.69 14.39 32.39 14.39 71.08t-14.39 71.08q-14.38 32.38-37.92 53.69ZM300-480Z"/></svg><span>Campanhas de publicidade</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Campanhas de lançamento e de geração de procura no Meta Ads e no Google Ads, com integração com CRM, relatório mensal de KPI e otimização contínua.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M162.31-130q-29.83 0-51.07-21.24Q90-172.48 90-202.31v-613.46l57 57 66-67 67 67 67-67 66 67 67-67 67 67 66-67 67 67 67-67 66 67 57-57v613.46q0 29.83-21.24 51.07Q827.52-130 797.69-130H162.31Zm0-60H450v-260H150v247.69q0 5.39 3.46 8.85t8.85 3.46ZM510-190h287.69q5.39 0 8.85-3.46t3.46-8.85V-290H510v100Zm0-160h300v-100H510v100ZM150-510h660v-143.85H150V-510Z"/></svg><span>Comunicados de imprensa</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Comunicados de imprensa e anúncios dos marcos do projeto, do lançamento à conclusão da obra, para manter o empreendimento presente nos meios certos.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M172.31-180Q142-180 121-201q-21-21-21-51.31v-455.38Q100-738 121-759q21-21 51.31-21h615.38Q818-780 839-759q21 21 21 51.31v455.38Q860-222 839-201q-21 21-51.31 21H172.31ZM480-457.69 160-662.31v410q0 5.39 3.46 8.85t8.85 3.46h615.38q5.39 0 8.85-3.46t3.46-8.85v-410L480-457.69Zm0-62.31 313.85-200h-627.7L480-520ZM160-662.31V-720v467.69q0 5.39 3.46 8.85t8.85 3.46H160v-422.31Z"/></svg><span>Newsletters</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Quatro newsletters por ano para leads e compradores, que mantêm o interesse vivo e acompanham cada fase do projeto.</p>
                        </details>
                    </li>
                    <li class="has-more" data-media="social">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M250-410h300v-60H250v60Zm0-120h460v-60H250v60Zm0-120h460v-60H250v60ZM100-118.46v-669.23Q100-818 121-839q21-21 51.31-21h615.38Q818-860 839-839q21 21 21 51.31v455.38Q860-302 839-281q-21 21-51.31 21H241.54L100-118.46ZM216-320h571.69q4.62 0 8.46-3.85 3.85-3.84 3.85-8.46v-455.38q0-4.62-3.85-8.46-3.84-3.85-8.46-3.85H172.31q-4.62 0-8.46 3.85-3.85 3.84-3.85 8.46v523.08L216-320Zm-56 0v-480 480Z"/></svg><span>Redes sociais</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Um plano anual para Instagram e LinkedIn, do institucional ao diário de obra, sempre com a mesma narrativa.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M640-180v-236.15h140V-180H640Zm-230 0v-600h140v600H410Zm-230 0v-403.84h140V-180H180Z"/></svg><span>Atualizações comerciais</span><svg class="tog" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></summary>
                            <p>Novos renders, fotografias e filme do avanço da obra, e atualizações para mediadores, para que a comunicação acompanhe o projeto até à última fração vendida.</p>
                        </details>
                    </li>
                </ul>
                <a class="tier-cta goto" href="#contactoForm" data-pack="Growth"><span class="tier-cta-label"><span class="orb" aria-hidden="true"></span>Pedir proposta Growth</span> <svg viewBox="0 -960 960 960" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></a>
            </div>
        </article>
        </div>
    </section>

    <section class="vshow-tour" id="vshow" aria-label="V-SHOW® — visita virtual Villa Heaven">
        <iframe data-src="https://villaheaven.vshow.pt/index.htm" title="V-SHOW® — visita virtual à Villa Heaven" allow="fullscreen; accelerometer; gyroscope; magnetometer; xr-spatial-tracking" allowfullscreen></iframe>
        <button type="button" class="vshow-start" style="background-image: url(assets/video/visita.webp)">
            <span class="vshow-label">V-SHOW<sup>®</sup> · Villa Heaven</span>
            <span class="vshow-cta"><svg viewBox="0 -960 960 960" width="22" height="22" fill="currentColor"><path d="M320-200v-560l440 280-440 280Z"/></svg>Explorar a visita virtual</span>
        </button>
        <a class="vshow-open" href="https://villaheaven.vshow.pt/index.htm" target="_blank" rel="noopener">Abrir em ecrã inteiro</a>
    </section>

<?php require __DIR__ . '/inc/contacto.php'; ?>
<?php require __DIR__ . '/inc/faq.php'; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/scripts.php'; ?>
