<?php
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Catch any fatal errors or silent crashes inside sub-files
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        echo "<pre style='color:red; background:#fff; padding:10px; border:1px solid red;'>";
        echo "Fatal Error: " . htmlspecialchars($error['message']) . "\n";
        echo "File: " . htmlspecialchars($error['file']) . " on line " . $error['line'];
        echo "</pre>";
    }
});

// Enable writable temporary session folder compatible with Vercel
if (is_dir('/tmp') && is_writable('/tmp')) {
    session_save_path('/tmp');
}

// 1. Bot and crawler filter
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter || empty($userAgent)) {
    header("Location: https://redbamsold.com", true, 302);
    exit;
}

// 2. Set up and verify the base directory path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$base = realpath(__DIR__ . '/nomber');

if ($base === false || !is_dir($base)) {
    http_response_code(500);
    exit('Server configuration error: folder nomber not found.');
}

// 3. Clean the URI and route the default landing page
$cleanUri = preg_replace('#^/?nomber/?#', '', ltrim($uri, '/'));

if ($cleanUri === '' || $cleanUri === 'nomber') {
    $targetFile = $base . '/index.php';
    if (!file_exists($targetFile)) {
        exit('Error: index.php not found in nomber.');
    }
    chdir(dirname($targetFile));
    require $targetFile;
    exit;
}

// 4. Safely resolve and serve requested files and assets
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
            chdir(dirname($realTarget));
            require $realTarget;
            exit;
        }
    }
}

http_response_code(404);
exit('404 Not Found: ' . htmlspecialchars($cleanUri));
