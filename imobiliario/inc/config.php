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
