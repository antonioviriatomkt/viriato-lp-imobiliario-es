<?php
/* Thinking 360° — quadro de marca (Launch): a foto do projeto com o logótipo
   por cima e a paleta ao lado. Um quadro por serviço: aparece no espaço da
   imagem quando a linha do serviço (li[data-media="<key>"]) está aberta.
   Layout e animação em styles/landing.css (.brand-board), troca em
   scripts/tiers.js.

   Para um quadro novo, acrescentar uma entrada a BOARDS com:
     key      o mesmo valor do data-media da linha do serviço
     photo    nome base da foto em images/tiers/: <photo>-<largura>.webp
     widths   larguras geradas da foto (webp), da menor para a maior
     focus    (opcional) object-position da foto, para o recorte; ex. '50% 58%'
     logo     SVG (branco) em images/tiers/
     logo_alt texto alternativo do logótipo (nome do projeto e assinatura)
     colors   as 3 cores da paleta, em hex
     project, client   a legenda, como nas outras imagens
   O primeiro é o que aparece sem nenhuma linha aberta. */

const BOARDS = [
    [
        'key'      => 'branding',
        'photo'    => 'villa-heaven-board',
        'widths'   => [640, 1080, 1565],
        'focus'    => '50% 58%',
        'logo'     => 'villa-heaven-logo.svg',
        'logo_alt' => 'Villa Heaven — A perfect living',
        'colors'   => ['#8EBDD1', '#EEE7E7', '#C2946F'],
        'project'  => 'Villa Heaven',
        'client'   => 'VA Properties',
    ],
];

function brand_board(array $b, bool $active): void
{
    $dir = 'assets/images/tiers/';
    $srcset = implode(', ', array_map(
        fn ($w) => $dir . $b['photo'] . '-' . $w . '.webp ' . $w . 'w', $b['widths']));
    $src = $dir . $b['photo'] . '-' . ($b['widths'][1] ?? $b['widths'][0]) . '.webp';
    $focus = isset($b['focus']) ? ' style="object-position: ' . e($b['focus']) . '"' : '';
    // only the board on show is downloaded with the page; the others when
    // their service is opened (scripts/tiers.js)
    $s = $active ? '' : 'data-';
    ?>
                <div class="svc-media brand-board<?= $active ? ' active' : '' ?>" data-svc-media="<?= e($b['key']) ?>"<?= $active ? '' : ' aria-hidden="true"' ?>>
                    <div class="bb">
                        <figure class="bb-photo">
                            <img <?= $s ?>src="<?= e($src) ?>" <?= $s ?>srcset="<?= e($srcset) ?>" sizes="(max-width: 799px) calc(100vw - 40px), (max-width: 1099px) calc(50vw - 36px), 48vw" alt=""<?= $focus ?> loading="lazy" decoding="async">
                            <img class="bb-logo" <?= $s ?>src="<?= e($dir . $b['logo']) ?>" alt="<?= e($b['logo_alt']) ?>" loading="lazy" decoding="async">
                            <figcaption>
                                <p class="tier-proj"><span class="dot" aria-hidden="true"></span><?= e($b['project']) ?><span class="sep" aria-hidden="true">•</span><small><?= e($b['client']) ?></small></p>
                            </figcaption>
                        </figure>
                        <ul class="bb-palette" aria-label="Paleta de cores <?= e($b['project']) ?>">
<?php foreach ($b['colors'] as $c): ?>
                            <li style="--sw: <?= e($c) ?>"><span class="visually-hidden"><?= e(strtoupper($c)) ?></span></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                </div>
<?php
}
