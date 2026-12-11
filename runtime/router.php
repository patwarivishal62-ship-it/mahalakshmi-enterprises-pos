<?php
/**
 * Router for PHP's built-in web server — mimics Apache's DirectoryIndex.
 *
 * The original XAMPP app serves index.htm for "/" (meta-refresh to menu.php).
 * `php -S` only auto-serves index.php/index.html, so without this router the
 * preview root returns 404. Returning false lets the built-in server serve
 * every other requested file normally.
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri === '/' || $uri === '') {
    readfile(dirname(__DIR__) . '/index.htm');
    return true;
}
return false;
