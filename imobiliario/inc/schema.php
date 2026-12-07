<?php
/* Dados estruturados (schema.org) em JSON-LD, num só @graph.
 * Todas as páginas: organização, website, página e breadcrumb.
 * Na landing também: os packs Thinking 360° (Service), os Projetos
 * Selecionados (ItemList) e as Perguntas frequentes (FAQPage, de FAQS).
 * Os textos dos packs e dos projetos repetem os do index.php: ao mudar lá,
 * mudar aqui. Gerado com json_encode, por isso é sempre JSON válido. */

$org = 'https://viriato.com.pt/#organization';
$url = $pagina['url'];
$landing = !empty($pagina['landing']);
$portugal = ['@type' => 'Country', 'name' => 'Portugal'];

$graph = [];

$graph[] = [
    '@type' => ['Organization', 'ProfessionalService'],
    '@id' => $org,
    'name' => 'Viriato & Viriato',
    'legalName' => 'Viriato & Viriato S.A.',
    'alternateName' => ['Viriato', 'powered by VIRIATO'],
    'url' => 'https://viriato.com.pt/',
    'logo' => ['@type' => 'ImageObject', 'url' => 'https://viriato.com.pt/images/android-icon-192x192.png', 'width' => 192, 'height' => 192],
    'image' => 'https://viriato.com.pt/media/powered-by-VIRIATO.jpg',
    'slogan' => 'Iconic. And sold.',
    'description' => 'Agência de marketing imobiliário para novos empreendimentos. Uma só equipa define a estratégia da marca e de cada projeto e produz tudo o que é preciso para o promover e vender: identidade, renders 3D (CGI), visitas virtuais V-SHOW®, websites de vendas, vídeo e marketing de lançamento e pós-lançamento.',
    'email' => 'hello@viriato.com.pt',
    'telephone' => '+351 234 640 399',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Z.I. de Barrô - Biscato, Aptd. 63',
        'postalCode' => '3754-001',
        'addressLocality' => 'Barrô, Águeda',
        'addressRegion' => 'Aveiro',
        'addressCountry' => 'PT',
    ],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 40.536833, 'longitude' => -8.460117],
    'areaServed' => $portugal,
    'knowsAbout' => [
        'Marketing imobiliário', 'Lançamento de empreendimentos imobiliários',
        'Branding e identidade de marca imobiliária', 'Renders 3D e CGI arquitetónico',
        'Visitas virtuais 360°', 'Websites e landing pages de vendas imobiliárias',
        'Vídeo e filme imobiliário', 'Brochuras e materiais de venda imobiliários',
        'Campanhas de publicidade imobiliária',
    ],
    'sameAs' => [
        'https://www.instagram.com/viriatoeviriato/',
        'https://www.facebook.com/viriatoeviriato/',
        'https://www.youtube.com/channel/UCH5G0RJTgG5tnzRQPfaAtCg',
        'https://www.linkedin.com/company/viriatoeviriato',
    ],
    'contactPoint' => [[
        '@type' => 'ContactPoint',
        'contactType' => 'sales',
        'telephone' => '+351 234 640 399',
        'email' => 'hello@viriato.com.pt',
        'areaServed' => 'PT',
        'availableLanguage' => ['pt'],
        'contactOption' => ['HearingImpairedSupported'],
    ]],
    'employee' => [
        ['@type' => 'Person', 'name' => 'José Viriato', 'jobTitle' => 'CEO', 'worksFor' => ['@id' => $org]],
    ],
];

$graph[] = [
    '@type' => 'WebSite',
    '@id' => 'https://viriato.com.pt/#website',
    'url' => 'https://viriato.com.pt/',
    'name' => 'Viriato',
    'alternateName' => 'powered by VIRIATO',
    'publisher' => ['@id' => $org],
    'inLanguage' => 'pt-PT',
];

$webpage = [
    '@type' => 'WebPage',
    '@id' => $url . '#webpage',
    'url' => $url,
    'name' => $titulo,
    'description' => $descricao,
    'inLanguage' => 'pt-PT',
    'isPartOf' => ['@id' => 'https://viriato.com.pt/#website'],
    'about' => ['@id' => $org],
    'publisher' => ['@id' => $org],
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $imagem],
    'breadcrumb' => ['@id' => $url . '#breadcrumb'],
];

$crumbs = [
    ['Viriato', 'https://viriato.com.pt/'],
    ['Marketing imobiliário', SITE_URL],
];
if (!$landing && isset($servico, SERVICOS[$servico])) {
    $crumbs[] = [SERVICOS[$servico], $url];
}

if ($landing) {
    $oferta = function (string $nome, ?string $descricao = null): array {
        $s = ['@type' => 'Service', 'name' => $nome];
        if ($descricao) $s['description'] = $descricao;
        return ['@type' => 'Offer', 'itemOffered' => $s];
    };
    $pack = function (string $id, string $nome, string $tipo, string $descricao, array $servicos) use ($url, $org, $portugal): array {
        return [
            '@type' => 'Service',
            '@id' => $url . '#' . $id,
            'url' => $url . '#' . $id,
            'name' => $nome,
            'alternateName' => 'Thinking 360° ' . $nome,
            'serviceType' => $tipo,
            'description' => $descricao,
            'provider' => ['@id' => $org],
            'areaServed' => $portugal,
            'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Serviços ' . $nome, 'itemListElement' => $servicos],
        ];
    };

    $packs = [
        $pack('launch', 'Launch', 'Marketing imobiliário de lançamento',
            'Para empreendimentos em planta: posicionamento assente no mercado local, identidade que sustenta o preço por metro quadrado, renders, mapa de acabamentos e dossier comercial que transformam uma promessa em planta numa reserva assinada.', [
            $oferta('Branding e identidade', 'Uma identidade que liga a intenção arquitetónica ao posicionamento no mercado e dá ao empreendimento uma voz e uma presença visual próprias.'),
            $oferta('Renders 3D', 'Imagens CGI de alta resolução, com correção de cor incluída. Interiores à medida, pensados para o público e o segmento do projeto, com todas as marcas, produtos e modelos especificados.'),
            $oferta('Brochura', 'Uma brochura promocional digital que conta a história do empreendimento, da localização às tipologias, com a identidade e os renders criados para o projeto.'),
            $oferta('Mapa de acabamentos e materiais', 'Um documento que apresenta, divisão a divisão, os acabamentos, materiais e marcas especificados, para que o comprador saiba exatamente o que está a reservar.'),
            $oferta('Dossier comercial', 'O kit da equipa comercial e dos mediadores parceiros: plantas, áreas, tipologias e argumentos de venda, reunidos num só documento.'),
            $oferta('Filme promocional', 'Um vídeo cinematográfico com storytelling. Direção criativa, storyboard e guião, animação 3D, sound design, voz off e pós-produção.'),
            $oferta('Site do empreendimento', 'Um site construído à volta da história do projeto, pensado para o seu público e otimizado para levar os contactos gerados pelas campanhas de publicidade diretamente até ao CRM.'),
        ]),
        $pack('experience', 'Experience', 'Plataformas de vendas interativas para imobiliário',
            'Uma plataforma de vendas interativa que reúne plantas, imagens 3D e disponibilidades em tempo real num único espaço, onde o interesse do comprador se transforma em convicção.', [
            $oferta('V-SHOW® · Visita virtual 3D', 'Visita virtual guiada por pontos de interação, para cada tipologia. Imagens 3D esféricas em alta resolução, análise de tráfego e integração com CRM.'),
            $oferta('App interativa 3D', 'Um gémeo digital do empreendimento, para percorrer em voo, com interface e imagem de marca personalizáveis e integração com CRM.'),
            $oferta('Marketing Suite', 'Um espaço com a marca do promotor que reúne todas as brochuras, renders e materiais de venda, de um projeto ou de todo o portefólio.'),
            $oferta('Eventos de lançamento', 'Convites, apresentações e materiais de apoio no local, para eventos de lançamento e sessões com mediadores.'),
        ]),
        $pack('growth', 'Growth', 'Produção de conteúdos e marketing pós-lançamento',
            'O estúdio de conteúdos do empreendimento: tudo o que as equipas comerciais e de marketing precisam para anúncios, imprensa, newsletters, eventos e redes sociais, com a mesma história e as mesmas imagens criadas no Launch, até à última fração vendida.', [
            $oferta('Campanhas de publicidade', 'Campanhas de lançamento e de geração de procura no Meta Ads e no Google Ads, com integração com CRM, relatório mensal de KPI e otimização contínua.'),
            $oferta('Comunicados de imprensa', 'Comunicados de imprensa e anúncios dos marcos do projeto, do lançamento à conclusão da obra, para manter o empreendimento presente nos meios certos.'),
            $oferta('Newsletters', 'Quatro newsletters por ano para leads e compradores, que mantêm o interesse vivo e acompanham cada fase do projeto.'),
            $oferta('Redes sociais', 'Um plano anual para Instagram e LinkedIn, do institucional ao diário de obra, sempre com a mesma narrativa.'),
            $oferta('Atualizações comerciais', 'Novos renders, fotografias e filme do avanço da obra, e atualizações para mediadores, para que a comunicação acompanhe o projeto até à última fração vendida.'),
        ]),
    ];

    $graph[0]['hasOfferCatalog'] = [
        '@type' => 'OfferCatalog',
        '@id' => $url . '#metodo',
        'name' => 'Thinking 360°',
        'itemListElement' => array_map(fn($p) => ['@type' => 'Offer', 'itemOffered' => ['@id' => $p['@id']]], $packs),
    ];

    $webpage['mainEntity'] = ['@id' => $url . '#metodo'];
    $webpage['hasPart'] = [['@id' => $url . '#faq'], ['@id' => $url . '#projetos']];
    $graph[] = $webpage;
    array_push($graph, ...$packs);

    $projetos = [
        ['Villa Heaven', 'Vale do Lobo, Loulé', 'VA Properties'],
        ['Natura Village', 'Cristelo', 'Farimóvel'],
        ['Evergreen Village', 'Fermentelos, Águeda', 'UP Investments'],
        ['Evergreen Pure', 'Santa Joana, Aveiro', 'UP Investments'],
        ['Torre', 'Comporta', 'Vanguard Properties'],
    ];
    $graph[] = [
        '@type' => 'ItemList',
        '@id' => $url . '#projetos',
        'name' => 'Projetos Selecionados',
        'itemListElement' => array_map(fn($p, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'item' => [
                '@type' => 'CreativeWork',
                'name' => $p[0],
                'description' => "Marketing imobiliário para o empreendimento {$p[0]} ({$p[1]}), promovido por {$p[2]}.",
                'creator' => ['@id' => $org],
                'contentLocation' => ['@type' => 'Place', 'name' => $p[1], 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $p[1], 'addressCountry' => 'PT']],
            ],
        ], $projetos, array_keys($projetos)),
    ];

    $faq = [];
    foreach (array_filter(FAQS) as $pergunta => $resposta) {
        $faq[] = ['@type' => 'Question', 'name' => $pergunta, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $resposta]];
    }
    $graph[] = [
        '@type' => 'FAQPage',
        '@id' => $url . '#faq',
        'url' => $url . '#faq',
        'name' => 'Perguntas frequentes',
        'inLanguage' => 'pt-PT',
        'isPartOf' => ['@id' => $url . '#webpage'],
        'mainEntity' => $faq,
    ];
} else {
    $graph[] = $webpage;
}

$graph[] = [
    '@type' => 'BreadcrumbList',
    '@id' => $url . '#breadcrumb',
    'itemListElement' => array_map(fn($c, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
    ], $crumbs, array_keys($crumbs)),
];

$json = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $graph],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG
);
?>
<script type="application/ld+json" nonce="<?= NONCE ?>">
<?= $json ?>

</script>
