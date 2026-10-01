<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = __DIR__ . $path;
$fallbackPath = __DIR__ . '/stadium-manager' . $path;

if ($path !== '/' && !is_dir($fullPath) && file_exists($fullPath)) {
    return false;
}

if ($path !== '/' && !is_dir($fallbackPath) && file_exists($fallbackPath) && !is_dir($fallbackPath)) {
    return false;
}

require_once __DIR__ . '/index.php';
