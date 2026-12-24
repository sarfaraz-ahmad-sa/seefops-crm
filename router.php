<?php
/**
 * Development-only router for the PHP built-in server (local preview).
 *
 * Emulates the Apache/Nginx rewrite setup EspoCRM expects:
 *   - real files (client assets, images, .well-known, ...) are served as-is
 *   - sensitive directories are blocked (mirrors the EspoCRM .htaccess rules)
 *   - everything else is dispatched to the nearest public/**\/index.php
 *
 * The document root must be the CRM directory:
 *   php -S 127.0.0.1:8080 -t /Users/imac/CRM_Eval/espocrm/EspoCRM-10.1.7 \
 *       /Users/imac/CRM_Eval/router.php
 *
 * EspoCRM entry points use relative includes ("../bootstrap.php"), so the working
 * directory has to match the entry point's directory, exactly like Apache does.
 *
 * This file lives OUTSIDE the CRM directory, so the original core code stays untouched.
 */

$crmRoot = __DIR__ . '/espocrm/EspoCRM-10.1.7';

$dispatch = function (string $indexFile): void {
    chdir(dirname($indexFile));
    require $indexFile;
};

$uri = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rawurldecode($uri);
$uri = str_replace("\0", '', $uri);

if ($uri === '' || $uri[0] !== '/') {
    $uri = '/' . $uri;
}

// Block directory traversal and the paths Apache forbids.
if (str_contains($uri, '..')) {
    http_response_code(400);
    return true;
}

$blocked = ['/data/', '/application/', '/vendor/', '/custom/', '/bin/', '/install/'];

foreach ($blocked as $prefix) {
    if (str_starts_with($uri, $prefix)) {
        http_response_code(403);
        return true;
    }
}

$forbiddenFiles = ['/.htaccess', '/web.config', '/composer.json', '/composer.lock'];

if (in_array($uri, $forbiddenFiles, true) || str_starts_with($uri, '/install/')) {
    http_response_code(403);
    return true;
}

// Real files (client assets, images, .well-known, ...) are served directly.
$target = $crmRoot . $uri;

if ($uri !== '/' && is_file($target) && pathinfo($target, PATHINFO_EXTENSION) !== 'php') {
    return false;
}

// Walk the path from the root down, dispatching to the first index.php found
// below `public` (e.g. /api/v1/** -> public/api/v1/index.php).
$segments = array_values(array_filter(explode('/', $uri), fn ($v) => $v !== ''));
$accumulated = '';

while ($segments) {
    $accumulated .= '/' . array_shift($segments);
    $indexFile = $crmRoot . '/public' . $accumulated . '/index.php';

    if (is_file($indexFile)) {
        $dispatch($indexFile);
        return true;
    }
}

$dispatch($crmRoot . '/public/index.php');
return true;
