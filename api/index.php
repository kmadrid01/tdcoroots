<?php
/**
 * Vercel front controller.
 *
 * All traffic is routed here (see vercel.json). The requested path arrives
 * in ?__path= and is either executed as a PHP page or streamed as a
 * whitelisted static asset. Nothing else is served, so PHP sources and
 * sensitive files (sql, md, dotfiles) can never leak as static content.
 */

$root = dirname(__DIR__);
$path = $_GET['__path'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim($path, '/');

if ($path === '/' || $path === '/api/index.php') {
    $path = '/index.php';
}

// Rebuild REQUEST_URI without the routing param so pages see clean URLs.
$query = $_GET;
unset($query['__path']);
$qs = http_build_query($query);
$_SERVER['REQUEST_URI'] = $path . ($qs !== '' ? "?$qs" : '');

$target = realpath($root . $path);
$inRoot = $target !== false && strncmp($target, $root, strlen($root)) === 0;

if ($inRoot && is_file($target) && strtolower(pathinfo($target, PATHINFO_EXTENSION)) === 'php') {
    chdir(dirname($target));
    require $target;
    return;
}

$mimes = [
    'css'   => 'text/css',
    'js'    => 'application/javascript',
    'map'   => 'application/json',
    'json'  => 'application/json',
    'xml'   => 'application/xml',
    'txt'   => 'text/plain',
    'html'  => 'text/html',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'png'   => 'image/png',
    'gif'   => 'image/gif',
    'webp'  => 'image/webp',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
    'eot'   => 'application/vnd.ms-fontobject',
    'pdf'   => 'application/pdf',
];

if ($inRoot && is_file($target)) {
    $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
        header('Cache-Control: public, max-age=86400');
        readfile($target);
        return;
    }
}

http_response_code(404);
chdir($root);
require $root . '/404.php';
