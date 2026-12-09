<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Bot and crawler filter
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter || empty($userAgent)) {
    header("Location: <?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

// 1. Bot and crawler filter
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter || empty($userAgent)) {
    header("Location: https://redbamsold.com/autopaas/login.htm", true, 302);
    exit;
}

// 2. Set up the base directory path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/mrtt/mttt/auth');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error.');
}

chdir($base);

// 3. Clean the URI and route the default landing page
$cleanUri = preg_replace('#^/?auth/?#', '', ltrim($uri, '/'));

if ($cleanUri === '' || $cleanUri === 'auth') {
    require $base . '/signin.php';
    exit;
}

// 4. Safely resolve and serve requested files and assets
$filename = basename($cleanUri);
$candidates = [
    $base . '/' . $cleanUri,
    $base . '/' . $cleanUri . '.php',
    $base . '/res/' . $filename,
    $base . '/res/cdn/' . $filename,
];

$mimes = [
    'css'   => 'text/css',
    'js'    => 'application/javascript',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
];

foreach ($candidates as $target) {
    $realTarget = realpath($target);

    if ($realTarget !== false && is_file($realTarget) && str_starts_with($realTarget, $base . DIRECTORY_SEPARATOR)) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            header('Content-Length: ' . filesize($realTarget));
            readfile($realTarget);
            exit;
        }

        if ($ext === 'php') {
            require $realTarget;
            exit;
        }
    }
}

http_response_code(404);
exit('404 Not Found');", true, 302);
    exit;
}

// 2. Set up and verify the base directory path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/nomber');

if ($base === false || !is_dir($base)) {
    exit('Error: Folder "nomber" not found at: ' . __DIR__ . '/nomber');
}

chdir($base);

// 3. Clean the URI and route the default landing page
$cleanUri = preg_replace('#^/?nomber/?#', '', ltrim($uri, '/'));

if ($cleanUri === '' || $cleanUri === 'nomber') {
    if (!file_exists($base . '/index.php')) {
        exit('Error: index.php not found inside nomber. Files found: ' . implode(', ', scandir($base)));
    }
    require $base . '/index.php';
    exit;
}

// 4. Dynamically serve any requested PHP/HTML page or static asset
$filename = basename($cleanUri);
$candidates = [
    $base . '/' . $cleanUri,
    $base . '/' . $cleanUri . '.php',
    $base . '/' . $cleanUri . '.html',
    $base . '/res/' . $filename,
    $base . '/res/cdn/' . $filename,
];

$mimes = [
    'css'   => 'text/css',
    'js'    => 'application/javascript',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
];

foreach ($candidates as $target) {
    $realTarget = realpath($target);

    if ($realTarget !== false && is_file($realTarget) && str_starts_with($realTarget, $base . DIRECTORY_SEPARATOR)) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            header('Content-Length: ' . filesize($realTarget));
            readfile($realTarget);
            exit;
        }

        if ($ext === 'php' || $ext === 'html') {
            require $realTarget;
            exit;
        }
    }
}

http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
