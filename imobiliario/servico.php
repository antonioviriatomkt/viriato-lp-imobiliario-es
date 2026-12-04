<?php
/* Página de serviços: viriato.com.pt/imobiliario/<servico>
 * (.htaccess: /imobiliario/renders-3d -> servico.php?s=renders-3d).
 * É a mesma página para os 6 serviços; muda só o serviço destacado no índice. */
require __DIR__ . '/inc/config.php';
$servico = $_GET['s'] ?? '';
if (!isset(SERVICOS[$servico])) {
    header('Location: ' . BASE, true, 301);
    exit;
}
$pagina = ['url' => SITE_URL . $servico, 'landing' => false];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/nav.php';
?>
<main id="maincontent" role="main"><header class="policy">
    <p>O que produzimos</p>
    <h1>Serviços</h1>
    <p>A Viriato integra imagem, identidade, tecnologia e comunicação para transformar projetos em ferramentas comerciais mais claras, desejáveis e eficazes.        <small></small></p>
</header>
<section class="aside">
    <aside>
        <h3>Indice</h3>
        <nav>
            <ul>
<?php foreach (SERVICOS as $slug => $nome): ?>
                <li><a href="#<?= $slug ?>" data-href="#<?= $slug ?>" class="goto landing<?= $slug === $servico ? ' focus' : '' ?>" data-evento="servico_<?= $slug ?>" data-origem="servicos_servicos"><?= e($nome) ?></a></li>
<?php endforeach; ?>
                                <li class="sep-li"><span class="sep"></span></li>
                <li><a href="#contactoForm" class="goto contact">Contacto</a></li>
            </ul>
        </nav>
    </aside>
    <button class="showfilters" type="button"><span>Serviço:</span> <small></small> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M480-371.69 267.69-584 296-612.31l184 184 184-184L692.31-584 480-371.69Z"/></svg>
    </button>
    <div>
                <section id="renders-3d">
            <header>
                <h2>Renders 3D</h2>
                <p>Um render não serve apenas para mostrar um espaço. Deve comunicar a intenção do projeto, valorizar a arquitetura e ajudar o público a imaginá-lo antes de existir.<br><br>Produzimos imagens 3D com rigor técnico e direção visual, pensadas para apresentações, concursos, promoção imobiliária, catálogos, websites e campanhas.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#renders-3d">
                                                    <picture><img  src="assets/media/projetos/vanguard-comporta/cards/16x9.jpg" alt="Clux Comporta" loading="lazy" decoding="async"></picture>
                                                <header><div class="caption"><span></span><h3>Clux Comporta<br><small>Comporta · Vanguard Properties</small></h3></div></header>
                                            </a>
                                        <a class="goto" href="#renders-3d">
                                                    <picture><img  src="assets/media/projetos/natura-village/cards/16x9.jpg" alt="Natura Village" loading="lazy" decoding="async"></picture>
                                                <header><div class="caption"><span></span><h3>Natura Village<br><small>Cristelo · Farimóvel</small></h3></div></header>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Leitura</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Começamos por interpretar o projeto, os desenhos, os materiais e as referências disponíveis. Procuramos compreender o que deve ser comunicado, a quem e em que contexto, antes de definir qualquer imagem.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Enquadramento</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Definimos os pontos de vista, a composição, a luz e a atmosfera mais adequados. Cada enquadramento é escolhido para evidenciar a arquitetura e conduzir a atenção para os elementos essenciais.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Produção</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Construímos e aperfeiçoamos modelos, materiais, iluminação e envolvente. O rigor técnico é conjugado com direção artística para criar imagens credíveis, expressivas e coerentes entre si.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Revisão e entrega</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Reunimos o feedback, aplicamos os ajustes finais e preparamos cada imagem para os suportes onde será utilizada. A entrega é adaptada a apresentações, impressão, digital, publicidade ou grande formato.</p></div>
                </li>
                            </ul>
                    </section>
                <section id="identidade-e-impressao">
            <header>
                <h2>Identidade e impressão</h2>
                <p>Uma identidade forte dá ao projeto uma presença reconhecível antes mesmo do primeiro contacto comercial. Cria coerência, transmite confiança e torna cada comunicação parte da mesma história.<br><br>Desenvolvemos marcas e sistemas gráficos preparados para funcionar em todos os pontos de contacto, do nome às peças impressas e digitais.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#identidade-e-impressao">
                                                    <div class="video"><video playsinline="playsinline" loop="loop" autoplay="autoplay" muted="muted" aria-label="Natura Village" preload="metadata" poster="assets/video/identidade.webp"><source src="assets/video/identidade.mp4" type="video/mp4; codecs=&quot;avc1.640028&quot;"></video></div>
                                                <header><div class="caption"><span></span><h3>Natura Village<br><small>Cristelo · Farimóvel</small></h3></div></header>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Nome e posicionamento</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Analisamos o projeto, o mercado, o público e a concorrência para encontrar um território próprio. A partir daí, definimos o nome, a proposta central, a narrativa e o tom da marca.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Sistema gráfico</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Criamos o logótipo, a tipografia, a paleta cromática e os elementos gráficos que formam a linguagem visual. O sistema é pensado para ser distintivo, consistente e fácil de aplicar.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Peças</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Aplicamos a identidade aos suportes necessários para comunicar e vender: brochuras, apresentações, estacionário, sinalética, materiais comerciais, publicidade e conteúdos digitais.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Arte-final</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Revemos conteúdos, formatos, margens, cores e especificações técnicas antes da produção. Cada peça é preparada para assegurar consistência visual e uma reprodução correta em impressão ou em suportes digitais.</p></div>
                </li>
                            </ul>
                    </section>
                <section id="visitas-virtuais">
            <header>
                <h2>Visitas virtuais</h2>
                <p>Uma visita virtual permite explorar um espaço antes de este estar construído ou sem ser necessário deslocar-se até ele. Transforma a visualização numa experiência ativa e ajuda a compreender melhor ambientes, percursos e soluções.<br><br>Criamos experiências interativas para websites, apresentações comerciais, showrooms e dispositivos digitais.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#visitas-virtuais">
                                                    <div class="video"><video playsinline="playsinline" loop="loop" autoplay="autoplay" muted="muted" aria-label="Villa Heaven" preload="metadata" poster="assets/video/visita.webp"><source src="assets/video/visita.mp4" type="video/mp4; codecs=&quot;avc1.640028&quot;"></video></div>
                                                <header><div class="caption"><span></span><h3>Villa Heaven<br><small>Vale do Lobo, Algarve · VA Properties</small></h3></div></header>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Cena</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Preparamos os espaços, materiais, iluminação e pontos de observação que formam a experiência. Cada cena é construída para representar o projeto com clareza e coerência visual.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Percurso</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Definimos a sequência de navegação e a relação entre os diferentes espaços. O utilizador deve saber onde está, para onde pode ir e o que pode descobrir em cada momento.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Interação</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Integramos os elementos que tornam a experiência útil: pontos informativos, plantas, escolha de acabamentos, comparação de opções ou conteúdos adicionais, de acordo com as necessidades do projeto.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Publicação</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Testamos o desempenho, a navegação e a adaptação aos diferentes ecrãs. A experiência é preparada para ser integrada no website, utilizada num showroom ou partilhada pela equipa comercial.</p></div>
                </li>
                            </ul>
                    </section>
                <section id="website-de-vendas">
            <header>
                <h2>Website de vendas</h2>
                <p>Um website de vendas deve fazer mais do que apresentar o projeto. Deve organizar a informação, responder às dúvidas certas e conduzir o visitante até ao contacto.<br><br>Criamos websites que combinam narrativa, imagem e funcionalidade para apoiar o processo comercial e transformar interesse em oportunidades.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#website-de-vendas">
                                                    <picture><img  src="assets/images/website-card-servicos.webp" alt="VA Properties" loading="lazy" decoding="async"></picture>
                                                <header><div class="caption"><span></span><h3>VA Properties<br><small>Website</small></h3></div></header>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Estrutura</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Organizamos as páginas, os conteúdos e os percursos de navegação. A arquitetura do website é definida em função do público, da informação disponível e dos objetivos de conversão.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Design</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Desenhamos uma interface coerente com a identidade do projeto, com hierarquia clara, utilização cuidada da imagem e atenção ao detalhe. Cada elemento deve facilitar a leitura e reforçar a perceção de valor.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Desenvolvimento</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Transformamos o design num website responsivo, rápido e fácil de utilizar em todos os dispositivos. Integramos formulários, conteúdos e as funcionalidades necessárias ao processo comercial.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Lançamento</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Antes da publicação, testamos páginas, formulários, desempenho e visualização nos principais dispositivos. Preparamos também a medição, o SEO essencial e as integrações previstas para que o website possa começar a trabalhar desde o primeiro dia.</p></div>
                </li>
                            </ul>
                    </section>
                <section id="lancamento-e-pos-lancamento">
            <header>
                <h2>Lançamento e pós-lançamento</h2>
                <p>Um empreendimento não entra e sai do mercado num único momento. O trabalho começa antes da comunicação pública e continua depois das primeiras reservas.<br><br>Ligamos dois serviços com contratos e ritmos diferentes: o lançamento, até ao dia 90, e o pós-lançamento, que pode continuar autonomamente até à entrega das chaves.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#lancamento-e-pos-lancamento">
                                                    <picture><img style="object-position: 0% 0%; -o-object-position: 0% 0%;" src="assets/images/pt-servicos-lancamento.webp" alt="Dashboard" loading="lazy" decoding="async"></picture>
                                                <header><div class="caption"><span></span><h3>Dashboard<br><small>Software Viriato</small></h3></div></header>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Fundação</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Organizamos a informação sobre frações, preços e disponibilidade, validamos as alegações e definimos o comprador, a concorrência e o posicionamento. O projeto fica preparado para comunicar sem contradições.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Acumulação</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Criamos um registo de interessados utilizando campanhas de anúncios e uma sequência de conteúdos para conhecer a procura antes da abertura. Imagens, plantas, filme e visita virtual são apresentados progressivamente, permitindo qualificar o interesse por tipologia, orçamento e prazo.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Abertura</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Planeamos que frações são apresentadas, a que preço, a quem e em que momento. Acompanhamos contactos, visitas e reservas, com leituras aos dias 30, 60 e 90 para decidir quando manter, ajustar ou libertar mais inventário.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Absorção e acompanhamento</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Depois do lançamento, diagnosticamos o que impede a venda das frações restantes e adaptamos o preço, a apresentação ou o público. Em paralelo, mantemos os compradores informados durante a obra, acompanhamos a entrega e registamos aprendizagens para o lançamento seguinte.</p></div>
                </li>
                            </ul>
                    </section>
                <section id="video">
            <header>
                <h2>Vídeo</h2>
                <p>O vídeo dá ritmo, ambiente e emoção a uma história. Permite apresentar espaços, produtos e ideias de uma forma que a imagem estática não consegue reproduzir.<br><br>Criamos vídeos pensados para comunicar com clareza e funcionar nos diferentes momentos da apresentação, do lançamento e da campanha.</p>
            </header>
                        <section class="work grid landing">
                <div class="projects">
                                        <a class="goto" href="#video">
                                                    <div class="video"><video playsinline="playsinline" loop="loop" autoplay="autoplay" muted="muted" aria-label="Película de apertura" preload="metadata" poster="assets/video/hero.webp"><source src="assets/video/hero.mp4" type="video/mp4; codecs=&quot;avc1.640028&quot;"></video></div>
                                            </a>
                                    </div>
            </section>
                                    <ul class="areas new closable noscroll">
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Conceito</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Definimos o objetivo, o público, a mensagem e o tom do vídeo. A ideia orienta a narrativa e garante que cada escolha criativa contribui para o resultado pretendido.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Luz e câmara</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Planeamos os enquadramentos, os movimentos, a iluminação e a atmosfera de cada cena. Aa direção visual é construída para valorizar o projeto.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Montagem</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Organizamos imagem, ritmo, som, texto e transições numa narrativa coerente. A montagem transforma o material produzido numa peça clara, envolvente e alinhada com a identidade.</p></div>
                </li>
                                <li>
                    <button type="button">
                        <picture class="hidden"></picture><span>Formatos</span> <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fff"><path d="M450-450H220v-60h230v-230h60v230h230v60H510v230h-60v-230Z"/></svg></button>
                    <div><p>Adaptamos o vídeo aos diferentes canais e contextos: website, apresentações, redes sociais, publicidade ou ecrãs físicos. Cada versão é preparada com a duração, proporção e resolução adequadas.</p></div>
                </li>
                            </ul>
                    </section>
            </div>
</section>

<?php require __DIR__ . '/inc/contacto.php'; ?>

    <section class="cta">
        <header>
            <h2>Tem algum projeto em pipeline?</h2>
            <ul class="actions">
                <li><a class="primary gwhatsapp" data-origem="cta" target="_blank" href="https://wa.me/351936159750?text="><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3.516 3.516c4.686-4.686 12.284-4.686 16.97 0s4.686 12.283 0 16.97a12 12 0 0 1-13.754 2.299l-5.814.735a.392.392 0 0 1-.438-.44l.748-5.788A12 12 0 0 1 3.517 3.517zm3.61 17.043.3.158a9.85 9.85 0 0 0 11.534-1.758c3.843-3.843 3.843-10.074 0-13.918s-10.075-3.843-13.918 0a9.85 9.85 0 0 0-1.747 11.554l.16.303-.51 3.942a.196.196 0 0 0 .219.22zm6.534-7.003-.933 1.164a9.84 9.84 0 0 1-3.497-3.495l1.166-.933a.79.79 0 0 0 .23-.94L9.561 6.96a.79.79 0 0 0-.924-.445l-2.023.524a.797.797 0 0 0-.588.88 11.754 11.754 0 0 0 10.005 10.005.797.797 0 0 0 .88-.587l.525-2.023a.79.79 0 0 0-.445-.923L14.6 13.327a.79.79 0 0 0-.94.23z"></path></svg><span>WhatsApp</span></a></li>
                <li><a class="goto primary landing" data-evento="click_contacto" data-origem="cta" href="#contactoForm"><span>Entre em contacto</span></a></li>
            </ul>
        </header>
    </section>

<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/scripts.php'; ?>
