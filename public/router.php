<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) {
    if (str_starts_with($path, '/assets/')) {
        $types = [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'pdf' => 'application/pdf',
        ];
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (isset($types[$extension])) header('Content-Type: ' . $types[$extension]);
        header('Cache-Control: public, max-age=2592000, stale-while-revalidate=86400');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . (string) filesize($file));
        readfile($file);
        exit;
    }
    return false;
}
require __DIR__ . '/index.php';
