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

// Perguntas frequentes da landing (as de viriato.com.pt/landing/pt). Uma só
// fonte para a secção visível (inc/faq.php) e para o FAQPage do JSON-LD
// (inc/schema.php): os dois mostram sempre o mesmo texto.
const FAQS = [
    'Que serviços podemos contratar?'
        => 'Desenvolvemos renders 3D, identidade e materiais impressos, visitas virtuais, websites de vendas, vídeo e soluções de lançamento e pós-lançamento para projetos imobiliários.',
    'Podemos contratar apenas um serviço ou uma solução completa?'
        => 'Sim. Podemos desenvolver um serviço específico ou combinar várias áreas numa solução integrada. A proposta é adaptada aos objetivos, à fase e às necessidades de cada projeto.',
    'O que precisam para preparar uma proposta?'
        => 'Depende do serviço pretendido. Começamos por compreender o projeto, os objetivos, os materiais já disponíveis e os prazos. A partir dessa informação, identificamos o que é necessário e preparamos uma proposta adequada.',
    'Em que fase do projeto devem entrar?'
        => 'Podemos entrar em diferentes fases, desde a definição da identidade e preparação do lançamento até à produção de materiais ou ao acompanhamento após a entrada no mercado. Quanto mais cedo participarmos, mais fácil será assegurar coerência entre todas as peças.',
    'Conseguem trabalhar com uma data de lançamento já definida?'
        => 'Sim, desde que o âmbito e o calendário sejam viáveis. Antes de avançarmos, analisamos os materiais disponíveis, as entregas necessárias e a data prevista. Depois, definimos um plano de trabalho com etapas e prazos claros.',
    'Como funcionam as revisões e aprovações?'
        => 'As etapas de revisão e aprovação são definidas na proposta, de acordo com os serviços e a dimensão do projeto. Desta forma, todas as partes sabem o que está incluído e quando devem dar feedback.',
    'Quanto custa um projeto?'
        => 'O investimento depende dos serviços, da complexidade, do número de peças e dos prazos. Depois de conhecermos o projeto, enviamos uma proposta detalhada com o âmbito, as entregas e as condições.',
    'Trabalham com clientes fora de Portugal?'
        => 'Sim. Trabalhamos remotamente com clientes e equipas noutros mercados. Quando o projeto exige captação de imagem, visitas ao local ou acompanhamento presencial, avaliamos a melhor solução em conjunto.',
];
