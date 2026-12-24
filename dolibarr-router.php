<?php
/**
 * Development-only router for the PHP built-in server (Dolibarr local preview).
 *
 * The document root must be the Dolibarr `htdocs` directory:
 *   php -S 127.0.0.1:8081 -t /Users/imac/CRM_Eval/dolibarr/htdocs \
 *       /Users/imac/CRM_Eval/dolibarr-router.php
 *
 * Dolibarr itself works with plain file URLs, so this router only:
 *   - blocks the config directory (it holds database credentials)
 *   - serves existing files as-is
 *   - falls back to index.php for unknown paths
 *
 * This file lives OUTSIDE the Dolibarr directory, so the original source stays untouched.
 */

$htdocs = __DIR__ . '/dolibarr/htdocs';

// Apache always sets QUERY_STRING (empty when there is no query); the built-in
// server omits it, which makes Dolibarr raise a warning on every page.
if (!isset($_SERVER['QUERY_STRING'])) {
    $_SERVER['QUERY_STRING'] = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
}

$uri = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rawurldecode($uri);
$uri = str_replace("\0", '', $uri);

if ($uri === '' || $uri[0] !== '/') {
    $uri = '/' . $uri;
}

if (str_contains($uri, '..')) {
    http_response_code(400);
    return true;
}

if (str_starts_with($uri, '/conf/')) {
    http_response_code(403);
    return true;
}

$target = $htdocs . $uri;

if (is_file($target)) {
    return false;
}

if (is_dir($target) && is_file($target . '/index.php')) {
    chdir($target);
    require $target . '/index.php';
    return true;
}

// A ".php" path that does not exist must answer 404, exactly like Apache would.
// The front controller below must not silently render the home page for it -
// that hides broken links, like a page of a module that was moved.
if (str_ends_with(strtolower($uri), '.php')) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "404 Not Found: ".$uri;
    return true;
}

// Unknown path -> front controller.
chdir($htdocs);
require $htdocs . '/index.php';
return true;
