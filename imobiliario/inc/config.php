<?php
/* Configuração partilhada por todas as páginas de /imobiliario. */

// Nonce fixo do Content-Security-Policy de viriato.com.pt. Vai em todos os
// <script> e <style>: o resto do site exige-o e assim a página continua a
// funcionar se a mesma política vier a ser aplicada a esta pasta.
const NONCE = '230230d3d82ce796c18a761f8cfb29315182a8d9125f60a1017bffdf47462b07';

// URL público da página (canonical, og:url, links partilhados).
const SITE_URL = 'https://viriato.com.pt/imobiliario/';

// Endpoint do formulário de contacto (o do site principal).
const FORM_ACTION = 'https://viriato.com.pt/pt/email';

// Serviços: slug => nome. Cada um tem a sua URL (/imobiliario/<slug>), que
// abre a página de serviços com esse serviço destacado no índice.
const SERVICOS = [
    'renders-3d'                  => 'Renders 3D',
    'identidade-e-impressao'      => 'Identidade e impressão',
    'visitas-virtuais'            => 'Visitas virtuais',
    'website-de-vendas'           => 'Website de vendas',
    'lancamento-e-pos-lancamento' => 'Lançamento e pós-lançamento',
    'video'                       => 'Vídeo',
];

// Caminho onde a pasta está publicada, ex. "/imobiliario/" ou
// "/imobiliario-teste/". Calculado, para a mesma pasta funcionar com outro nome.
if (!defined('BASE')) {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/imobiliario/index.php'));
    define('BASE', rtrim($dir, '/') . '/');
}

// Fora de /imobiliario/ (ex. pasta de teste) a página não é indexada.
define('INDEXAVEL', BASE === '/imobiliario/');

/** URL de um ficheiro em assets/, com versão (hash do conteúdo) para CSS/JS. */
function asset(string $path): string
{
    $file = __DIR__ . '/../assets/' . $path;
    $v = is_file($file) ? substr(md5_file($file), 0, 8) : '';
    return 'assets/' . $path . ($v ? '?v=' . $v : '');
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Perguntas frequentes da landing. Uma só fonte para a secção visível
// (inc/faq.php) e para o FAQPage do JSON-LD (inc/schema.php): os dois mostram
// sempre o mesmo texto. Uma resposta null não aparece em nenhum dos dois
// (pergunta à espera de resposta).
// Respostas com base no orçamento-tipo da Viriato (serviços, entregas,
// fatores de preço e condições), sem preços nem dados de clientes.
const FAQS = [
    'Que serviços podemos contratar?'
        => 'Desenvolvemos renders 3D, identidade e materiais impressos, visitas virtuais, websites de vendas, vídeo e soluções de lançamento e pós-lançamento para projetos imobiliários.',
    'Fazem renders 3D para promotores imobiliários?'
        => 'Sim. Produzimos renders arquitetónicos (CGI) com direção de arte para promotores imobiliários: exteriores, interiores, vistas aéreas e plantas humanizadas em 2D e 3D. As imagens são entregues em alta resolução, com ajuste de cor, e os interiores são decorados à medida do público e do segmento do empreendimento, com todas as marcas, produtos e modelos especificados.',
    'O que é um showroom digital e como ajuda a vender em planta?'
        => 'É um espaço digital onde os compradores percorrem o empreendimento antes de estar construído: escolhem e exploram as frações, veem a vista e os acabamentos, enquanto a equipa comercial e os mediadores acompanham a disponibilidade e os preços em tempo real. Em planta, o comprador não pode visitar a casa; o showroom digital dá-lhe a convicção que normalmente só uma visita daria e transforma o interesse em reservas.',
    'Qual a diferença entre o V-SHOW®, a App interativa e a Marketing Suite?'
        => 'O V-SHOW® é uma visita virtual a cada tipologia, navegável por pontos de interação, com imagens 3D esféricas em alta resolução, análise de tráfego e integração com CRM. A App interativa é um gémeo digital de todo o empreendimento, para percorrer em voo, com interface e imagem de marca personalizáveis e integração com CRM. A Marketing Suite é uma plataforma com a marca do promotor que reúne todas as brochuras, renders e materiais de venda, de um projeto ou de todo o portefólio. O V-SHOW® e a App aproveitam o modelo 3D dos renders de interiores, por isso compensa encomendá-los em conjunto.',
    'Que materiais de marketing são precisos para lançar um empreendimento?'
        => 'Para um lançamento em planta, normalmente: estudo de mercado e posicionamento, naming, logótipo, narrativa e manual de normas gráficas; renders exteriores, interiores e aéreos; plantas humanizadas; brochura promocional digital; mapa de acabamentos; dossier comercial; filme promocional de 45 a 120 segundos; e uma landing page que leva os contactos das campanhas diretamente para o CRM. Depois do lançamento juntam-se campanhas de publicidade, redes sociais, newsletters, comunicados de imprensa e atualizações de venda.',
    'Tratam de tudo num só fornecedor?'
        => 'Sim. A mesma equipa define a estratégia e a identidade, produz os renders, o filme, a brochura e os restantes materiais de venda, desenvolve a landing page e as ferramentas interativas (V-SHOW®, App interativa, Marketing Suite) e gere as campanhas no Meta Ads e no Google Ads, as redes sociais, as newsletters e a imprensa, com relatório mensal de resultados. Tudo parte da mesma narrativa e das mesmas imagens, até à venda da última fração.',
    'Podemos contratar apenas um serviço ou uma solução completa?'
        => 'Sim. Podemos desenvolver um serviço específico ou combinar várias áreas numa solução integrada. A proposta é adaptada aos objetivos, à fase e às necessidades de cada projeto.',
    // TODO: resposta da Viriato. Fica fora da página e do JSON-LD até ser preenchida.
    'Os renders feitos com IA substituem um estúdio 3D?'
        => null,
    'O que precisam para preparar uma proposta?'
        => 'Depende do serviço pretendido. Começamos por compreender o projeto, os objetivos, os materiais já disponíveis e os prazos. A partir dessa informação, identificamos o que é necessário e preparamos uma proposta adequada.',
    'Em que fase do projeto devem entrar?'
        => 'Podemos entrar em diferentes fases, desde a definição da identidade e preparação do lançamento até à produção de materiais ou ao acompanhamento após a entrada no mercado. Quanto mais cedo participarmos, mais fácil será assegurar coerência entre todas as peças.',
    'Conseguem trabalhar com uma data de lançamento já definida?'
        => 'Sim, desde que o âmbito e o calendário sejam viáveis. Antes de avançarmos, analisamos os materiais disponíveis, as entregas necessárias e a data prevista. Depois, definimos um plano de trabalho com etapas e prazos claros.',
    'Como funcionam as revisões e aprovações?'
        => 'As etapas de revisão e aprovação são definidas na proposta, de acordo com os serviços e a dimensão do projeto. Por norma, cada peça inclui duas rondas de revisão. Desta forma, todas as partes sabem o que está incluído e quando devem dar feedback.',
    'Quanto custa um projeto?'
        => 'Depende do âmbito. Os principais fatores são: o número e o tipo de imagens (exteriores, interiores, aéreas, plantas humanizadas 2D ou 3D); o número de tipologias únicas; o nível de interatividade (visita virtual V-SHOW®, App interativa, Marketing Suite); o número de páginas da brochura, do mapa de acabamentos e do dossier comercial; a duração do filme; o número de empreendimentos; e o prazo. Campanhas e redes sociais têm um valor mensal. O investimento em publicidade, as deslocações e o IVA não estão incluídos. Depois de conhecermos o projeto, enviamos uma proposta detalhada com o âmbito, as entregas e as condições.',
    'Trabalham no Porto, em Lisboa e no Algarve?'
        => 'Sim. Trabalhamos com promotores em todo o país a partir da nossa sede em Águeda, no distrito de Aveiro, com projetos de Aveiro e Águeda à Comporta e a Vale do Lobo, no Algarve. A maior parte do trabalho faz-se à distância; quando é preciso ir ao local, para captação de imagem, visitas ou eventos, as deslocações são orçamentadas à parte.',
    'Trabalham com clientes fora de Portugal?'
        => 'Sim. Trabalhamos remotamente com clientes e equipas noutros mercados. Quando o projeto exige captação de imagem, visitas ao local ou acompanhamento presencial, avaliamos a melhor solução em conjunto.',
    'Preparam materiais em inglês para compradores estrangeiros?'
        => 'Sim. Preparamos os materiais de venda em inglês para compradores estrangeiros: brochuras, dossiers comerciais, landing pages, visitas virtuais e campanhas.',
];
