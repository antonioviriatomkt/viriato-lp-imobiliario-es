<?php
/* Gera as páginas estáticas para a Vercel (vercel/*.html) a partir do PHP de
 * imobiliario/. Correr depois de alterar qualquer ficheiro .php:
 *   php tools/build-vercel.php
 * A Vercel não corre PHP; serve estes HTML em /imobiliario/... (vercel.json). */
$root = dirname(__DIR__);
$out = "$root/vercel";
@mkdir($out);

function render(string $script, array $get, string $dest): void
{
    global $root;
    $html = shell_exec(sprintf(
        'cd %s && php -d display_errors=stderr -r %s',
        escapeshellarg("$root/imobiliario"),
        escapeshellarg(
            '$_GET = ' . var_export($get, true) . ';'
            . 'define("VERCEL", true);' // sem Meta Pixel/PostHog nas pré-visualizações
            . 'define("WAS_SENT", "' . md5('vercel') . '");' // fixo: builds iguais não mudam o HTML
            . '$_SERVER["SCRIPT_NAME"] = "/imobiliario/' . $script . '";'
            . 'require "' . $script . '";'
        )
    ));
    if (!$html || strpos($html, '</html>') === false) {
        fwrite(STDERR, "Falhou: $script " . json_encode($get) . "\n");
        exit(1);
    }
    file_put_contents($dest, $html);
    echo "vercel/" . basename($dest) . "\n";
}

render('index.php', [], "$out/index.html");
require "$root/imobiliario/inc/config.php";
foreach (array_keys(SERVICOS) as $slug) {
    render('servico.php', ['s' => $slug], "$out/$slug.html");
}
