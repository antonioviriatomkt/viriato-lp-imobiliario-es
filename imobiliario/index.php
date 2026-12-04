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
            <div class="tier-media tier-slider" data-tier-slider aria-roledescription="carrossel" aria-label="Imagens Launch">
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
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/></svg><span>Estratégia e identidade de marca</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Uma identidade que liga a intenção arquitetónica ao posicionamento no mercado e dá ao seu empreendimento uma voz e uma presença visual próprias.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg><span>Renders arquitetónicos (CGI)</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>As nossas imagens CGI de alta resolução, com correção de cor incluída. Interiores à medida, pensados para o público e o segmento do projeto, com todas as marcas, produtos e modelos especificados.</p>
                        </details>
                    </li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5.5c2.5-1 5.5-1 9 1 3.5-2 6.5-2 9-1V19c-2.5-1-5.5-1-9 1-3.5-2-6.5-2-9-1z"/><path d="M12 6.5V20"/></svg><span>Brochura</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><circle cx="17" cy="17" r="4"/></svg><span>Mapa de acabamentos e materiais</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg><span>Dossier comercial</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M10 9.5v5l4.5-2.5z"/></svg><span>Filme</span></li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M6 6.5h.01M8.5 6.5h.01"/></svg><span>Landing page</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Uma landing page construída à volta da história do projeto, pensada para o seu público e otimizada para captar os contactos das campanhas de publicidade diretamente no CRM.</p>
                        </details>
                    </li>
                </ul>
                <a class="tier-cta goto" href="#contactoForm" data-pack="Launch"><span class="tier-cta-label"><span class="orb" aria-hidden="true"></span>Pedir proposta Launch</span> <svg viewBox="0 -960 960 960" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></a>
            </div>
        </article>
        <article class="tier tier-card media-right" id="experience">
            <div class="tier-media tier-slider" data-tier-slider aria-roledescription="carrossel" aria-label="Imagens Experience">
                <div class="tier-slides">
                    <figure class="active" aria-roledescription="slide" aria-label="1 de 2">
                        <img src="assets/images/tiers/villa-heaven-vshow-1080.webp" srcset="assets/images/tiers/villa-heaven-vshow-640.webp 640w, assets/images/tiers/villa-heaven-vshow-1080.webp 1080w, assets/images/tiers/villa-heaven-vshow-1600.webp 1600w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Villa Heaven" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Villa Heaven<span class="sep" aria-hidden="true">•</span><small>V-SHOW®</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="2 de 2" aria-hidden="true">
                        <img data-src="assets/images/tiers/aplicacao-vendas-1080.webp" data-srcset="assets/images/tiers/aplicacao-vendas-640.webp 640w, assets/images/tiers/aplicacao-vendas-1080.webp 1080w, assets/images/tiers/aplicacao-vendas-1544.webp 1544w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Aplicação de vendas" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Aplicação de vendas<span class="sep" aria-hidden="true">•</span><small>Disponibilidade e preços</small></p>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="tier-panel">
                <h4>Experience</h4>
                <p>Os compradores não deviam ter de imaginar o seu projeto. Deviam poder explorá-lo. Uma plataforma de vendas interativa reúne plantas, imagens 3D e disponibilidades em tempo real num único espaço interativo, onde o interesse se transforma em convicção.</p>
                <ul class="tier-services">
                    <li class="has-more is-open">
                        <details open>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/></svg><span>V-SHOW®</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Uma visita virtual guiada por pontos de interação, para cada tipologia. Imagens 3D esféricas em alta resolução, análise de tráfego e integração com CRM.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M10 18h4"/></svg><span>App Interativa</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Um gémeo digital do empreendimento, para percorrer em voo, com interface e imagem de marca personalizáveis e integração com CRM.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6M3 21h18"/></svg><span>Marketing Suite</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Um espaço com a sua marca que reúne todas as brochuras, renders e materiais de venda, de um projeto ou de todo o seu portefólio.</p>
                        </details>
                    </li>
                    <li class="has-more">
                        <details>
                            <summary><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2c2.8.3 5 2.6 5 5.8"/></svg><span>Eventos de lançamento</span><i class="tog" aria-hidden="true"></i></summary>
                            <p>Convites, apresentações e materiais para o local, para eventos de lançamento e para mediadores.</p>
                        </details>
                    </li>
                </ul>
                <a class="tier-cta goto" href="#contactoForm" data-pack="Experience"><span class="tier-cta-label"><span class="orb" aria-hidden="true"></span>Pedir proposta Experience</span> <svg viewBox="0 -960 960 960" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="m586.92-226.92-28.54-27.54 206.31-206.31H120v-40h645.46L559.38-707.08l27.54-27.54 253.85 253.85-253.85 253.85Z"/></svg></a>
            </div>
        </article>
        <article class="tier tier-card media-left" id="growth">
            <div class="tier-media tier-slider" data-tier-slider aria-roledescription="carrossel" aria-label="Imagens Growth">
                <div class="tier-slides">
                    <figure class="active" aria-roledescription="slide" aria-label="1 de 4">
                        <img src="assets/images/tiers/clux-comporta-1080.webp" srcset="assets/images/tiers/clux-comporta-640.webp 640w, assets/images/tiers/clux-comporta-1080.webp 1080w, assets/images/tiers/clux-comporta-1600.webp 1600w, assets/images/tiers/clux-comporta-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Clux Comporta" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Clux Comporta<span class="sep" aria-hidden="true">•</span><small>Vanguard Properties</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="2 de 4" aria-hidden="true">
                        <img data-src="assets/images/tiers/dashboard-vendas-1080.webp" data-srcset="assets/images/tiers/dashboard-vendas-640.webp 640w, assets/images/tiers/dashboard-vendas-1080.webp 1080w, assets/images/tiers/dashboard-vendas-1600.webp 1600w, assets/images/tiers/dashboard-vendas-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Dashboard de vendas" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Dashboard de vendas<span class="sep" aria-hidden="true">•</span><small>Pós-lançamento</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="3 de 4" aria-hidden="true">
                        <img data-src="assets/images/tiers/villa-breeze-website-1080.webp" data-srcset="assets/images/tiers/villa-breeze-website-640.webp 640w, assets/images/tiers/villa-breeze-website-1080.webp 1080w, assets/images/tiers/villa-breeze-website-1600.webp 1600w, assets/images/tiers/villa-breeze-website-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Villa Breeze" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Villa Breeze<span class="sep" aria-hidden="true">•</span><small>Website</small></p>
                        </figcaption>
                    </figure>
                    <figure class="" aria-roledescription="slide" aria-label="4 de 4" aria-hidden="true">
                        <img data-src="assets/images/tiers/evergreen-village-1080.webp" data-srcset="assets/images/tiers/evergreen-village-640.webp 640w, assets/images/tiers/evergreen-village-1080.webp 1080w, assets/images/tiers/evergreen-village-1600.webp 1600w, assets/images/tiers/evergreen-village-2200.webp 2200w" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 58vw" alt="Evergreen Village" loading="lazy" decoding="async">
                        <figcaption>
                            <p class="tier-proj"><span class="dot" aria-hidden="true"></span>Evergreen Village<span class="sep" aria-hidden="true">•</span><small>UP Investments</small></p>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="tier-panel">
                <h4>Growth</h4>
                <p>O Growth é o estúdio de conteúdos do seu projeto.</p>
                <p>Produzimos tudo o que as equipas comerciais e de marketing precisam, para anúncios, imprensa, newsletters, eventos e redes sociais, com a mesma história e as mesmas imagens criadas no Launch, até à última fração vendida.</p>
                <ul class="tier-services">
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10v4h3l8 4V6L7 10z"/><path d="M18 9.5a4 4 0 0 1 0 5"/></svg><span>Campanhas de publicidade</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="15" height="16" rx="2"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg><span>Comunicados de imprensa</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span>Newsletters</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg><span>Redes sociais</span></li>
                    <li><svg class="ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M3 20h18"/></svg><span>Atualizações de venda</span></li>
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

<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/scripts.php'; ?>
