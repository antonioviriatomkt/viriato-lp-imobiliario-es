<?php
/* Servidor local que imita o .htaccess de /imobiliario:
 *   php -S localhost:8000 tools/router.php
 * e abrir http://localhost:8000/imobiliario/ */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = dirname(__DIR__);

if ($path === '/' || $path === '/imobiliario') {
    header('Location: /imobiliario/');
    return true;
}
if (preg_match('#^/imobiliario/inc(/|$)#', $path)) {
    http_response_code(403);
    return true;
}
if (preg_match('#^/imobiliario/([a-z0-9-]+)/?$#', $path, $m) && !is_file("$root/imobiliario/$m[1]")) {
    $_GET['s'] = $m[1];
    $_SERVER['SCRIPT_NAME'] = '/imobiliario/servico.php';
    chdir("$root/imobiliario");
    require "$root/imobiliario/servico.php";
    return true;
}
if ($path === '/imobiliario/') {
    $_SERVER['SCRIPT_NAME'] = '/imobiliario/index.php';
    chdir("$root/imobiliario");
    require "$root/imobiliario/index.php";
    return true;
}
return false; // ficheiros estáticos
