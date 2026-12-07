# Landing page — Imobiliário · Portugal

Landing de marketing imobiliário em **viriato.com.pt/imobiliario**, em PHP.
A mesma landing continua na Vercel (pré-visualização, `noindex`).

Começou como cópia de **viriato.com.pt/landing/pt** e de
**viriato.com.pt/landing/pt/renders-3d**, tirada a 24/11/2026.

## Páginas

| URL | Ficheiro |
|---|---|
| `/imobiliario/` | `imobiliario/index.php` — a landing |
| `/imobiliario/renders-3d`, `/identidade-e-impressao`, `/visitas-virtuais`, `/website-de-vendas`, `/lancamento-e-pos-lancamento`, `/video` | `imobiliario/servico.php` — página de serviços, com o serviço respetivo destacado no índice (`.htaccess` → `servico.php?s=…`) |

## Estrutura

```
imobiliario/          ← a pasta que vai por FTP para /imobiliario no servidor
  .htaccess           URLs dos serviços, bloqueia inc/, cache
  index.php           landing
  servico.php         página de serviços (6 URL)
  inc/
    config.php        nonce do CSP, URL público, endpoint do formulário, lista de serviços
    head.php          <head> (meta, canonical, CSS)
    nav.php           barra de navegação
    contacto.php      formulário de contacto
    faq.php           perguntas frequentes (texto em FAQS, config.php)
    footer.php        rodapé
    scripts.php       scripts do fim da página
    schema.php        dados estruturados (JSON-LD)
  assets/             styles/, scripts/, images/, video/, media/, fonts/, cookies-pt.html
vercel/               HTML estático gerado a partir do PHP, só para a Vercel
tools/
  build-vercel.php    gera vercel/*.html
  router.php          servidor local que imita o .htaccess
```

| Ficheiro | O que é |
|---|---|
| `assets/styles/mainnew.css` | a folha de estilos do site inteiro (igual à de produção) |
| `assets/styles/landing.css` | alterações da landing (hero, Thinking 360° Launch/Experience/Growth) por cima do `mainnew.css` |
| `assets/styles/fonts.css` + `assets/fonts/indivisible/` | Indivisible (Thin, Regular, Bold) — substitui a DM Sans de produção. O peso 300 usa a Regular: a Thin é demasiado fina em texto corrido |
| `assets/scripts/` | `main.js`, `forms.js`, `cookies.js`, jQuery, e os da landing (abaixo) |
| `assets/scripts/tiers.js` | Thinking 360°: imagens de cada pack que mudam sozinhas (5 s, param com o rato por cima; deslizar no telemóvel). No Launch, 12 imagens ao acaso das galerias dos empreendimentos (as do `galeria.js`), diferentes em cada visita e "Pedir proposta …", que pré-seleciona o pack no formulário. Só descarrega a imagem visível e a seguinte |
| `assets/scripts/projetos.js` | Projetos Selecionados: arrastar com o dedo para mudar de projeto (telemóvel e tablet). Usa o slider do `main.js` |
| `assets/scripts/galeria.js` | Popup de imagens dos Projetos Selecionados. As mesmas listas (`window.GALERIAS`, com o promotor) alimentam o slideshow do Launch. As listas vêm da galeria da Marketing Suite (`viriato.com.pt/aw/`); Evergreen Village vem de cópias leves em `assets/images/galerias/egv/` |
| `assets/video/{vshow,app,mkt}-*.mp4` | Vídeos do Experience (V-SHOW®, App interativa 3D, Marketing Suite): 1080p e 720p (telemóveis), sem som, e `<nome>.webp` (poster). Os de interface (`figure.fit`) aparecem inteiros sobre o poster desfocado. Só descarrega quando o slide está perto. O Experience (`data-tier-manual`) não roda sozinho: abrir uma linha de serviço com `data-media` mostra o slide com o mesmo `data-media`, e o vídeo fica em loop |
| `assets/images/growth/` | Growth (Serralves Garden, VA Properties): anúncios Meta (`ad-story`, `ad-feed`) e o carrossel do Instagram (`post-1…6`), em webp. As linhas de serviço do Growth são botões (`li.has-media`) que escolhem o que aparece; o gráfico de contactos (HubSpot, só totais por mês) está em HTML no `index.php` |
| `assets/images/tiers/` | Imagens do Thinking 360° em 640/1080/1600/2200 px (webp, `srcset`). Ao trocar uma imagem, gerar as mesmas larguras |
| `assets/cookies-pt.html` | o banner de cookies que o `cookies.js` vai buscar |

Todos os caminhos são relativos ao `<base href>`, que o PHP calcula a partir da
pasta: a mesma pasta funciona como `/imobiliario/` ou `/imobiliario-teste/`.
Fora de `/imobiliario/` a página leva `noindex`.

## Testar localmente

```bash
php -S localhost:8000 tools/router.php
```

Abrir http://localhost:8000/imobiliario/

## Publicar

### viriato.com.pt (FTP)

1. Carregar o **conteúdo** de `imobiliario/` (incluindo `.htaccess`) para
   `/imobiliario` no servidor. `tools/` e `vercel/` não vão.
2. Apagar do servidor o `index.html` de teste ("HELLO world") se ainda lá estiver.
3. Numa alteração, basta carregar os ficheiros alterados. CSS e JS levam
   `?v=<hash>` gerado pelo PHP, por isso os browsers vão buscar a versão nova.

### Vercel

A Vercel não corre PHP. Depois de alterar um `.php`, gerar o HTML e fazer commit:

```bash
php tools/build-vercel.php
```

`vercel.json` serve `vercel/*.html` em `/imobiliario/...` e os ficheiros de
`imobiliario/assets/` diretamente. `/` e `/landing/pt/...` redirecionam para
`/imobiliario/...`. `.vercelignore` deixa o PHP de fora.

## Dados estruturados e perguntas frequentes

- **Perguntas frequentes** (`#faq`, depois do formulário, só na landing): as 8 de viriato.com.pt/landing/pt e mais 8 com respostas tiradas do orçamento-tipo (serviços, entregas, fatores de preço e condições, sem preços nem clientes), com o markup de produção (`ul.areas.new.closable`, aberto/fechado pelo `main.js`). O texto está em `FAQS` (`inc/config.php`). Uma resposta `null` fica fora da página e do JSON-LD (pergunta à espera de resposta).
- **JSON-LD** (`inc/schema.php`), um só `@graph` gerado com `json_encode`:
  - todas as páginas: `Organization`/`ProfessionalService`, `WebSite`, `WebPage`, `BreadcrumbList` (nos serviços com 3 níveis: Viriato › Marketing imobiliário › serviço);
  - landing: também Launch/Experience/Growth como `Service` (com os serviços de cada pack), os Projetos Selecionados (`ItemList`) e o `FAQPage`.
- O `FAQPage` lê o mesmo `FAQS` que a secção visível: não há texto duplicado. Os textos dos packs e dos projetos repetem os do `index.php`: ao mudar lá, mudar no `schema.php`.
- Saiu o microdata `LocalBusiness` do rodapé (tinha `priceRange "0€ - 0€"`); o JSON-LD tem a morada, telefone e coordenadas.

## O que difere da produção (/landing/pt)

- **Caminhos:** tudo em `/imobiliario/assets/`; não toca em `/styles`,
  `/scripts`, `/images` do site principal.
- **Scripts:** todos levam o `nonce` do CSP do site (`inc/config.php`).
- **Formulário:** envia para `https://viriato.com.pt/pt/email` — o mesmo
  domínio em produção, por isso sem problemas de CORS. O campo `wasSent` é
  gerado a cada visita.
- **Banner de cookies:** as categorias opcionais começam desmarcadas (RGPD),
  "Aceitar" passou a "Aceitar seleção", texto em português de Portugal. Só é
  montado depois de o jQuery carregar (antes podia não aparecer).
- **Páginas de serviço:** usam o formulário da landing (campos obrigatórios
  marcados, `autocomplete`).
- **Favicons:** só os que existem (antes o JS pedia vários que davam 404).
- **SEO:** canonical e `og:url` em `viriato.com.pt/imobiliario/…`; saíram os
  `hreflang` para outras páginas e a meta `keywords`.

## Mantido tal como em produção

- Google Tag Manager (`GTM-MZC6CVJ`), consentimento, reCAPTCHA, WhatsApp.
- `lenis` por CDN (unpkg).
- `assets/video/hero.webp` (poster dos vídeos das páginas de serviço) já dá 404
  em produção.

## Pendente fora desta pasta

- **Redirecionar `/landing/pt` → `/imobiliario/`** no site principal. Sem
  acesso ao resto do servidor, pode fazer-se no Cloudflare (Rules → Redirect
  Rules, 301): `/landing/pt` → `/imobiliario/` e `/landing/pt/<serviço>` →
  `/imobiliario/<serviço>`.
- Acrescentar `/imobiliario/` ao sitemap (`viriato.com.pt/sitemap`).
