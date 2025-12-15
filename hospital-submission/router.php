<?php
// router.php - PHP Built-in Server Router for Railway
// This file routes requests properly for Railway's PHP built-in server

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Remove query string for file checking
$filePath = __DIR__ . $path;

// If the file exists, serve it directly
if ($path !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    // Check if it's a PHP file
    if (pathinfo($filePath, PATHINFO_EXTENSION) === 'php') {
        include $filePath;
        return true;
    }
    // Let the built-in server handle static files
    return false;
}

// Handle directory requests (serve index.php or index.html)
if (is_dir($filePath)) {
    if (file_exists($filePath . '/index.php')) {
        include $filePath . '/index.php';
        return true;
    }
    if (file_exists($filePath . '/index.html')) {
        include $filePath . '/index.html';
        return true;
    }
}

// Default: serve index.html or index.php from root
if (file_exists(__DIR__ . '/index.php')) {
    include __DIR__ . '/index.php';
    return true;
}
if (file_exists(__DIR__ . '/index.html')) {
    readfile(__DIR__ . '/index.html');
    return true;
}

// 404 for everything else
http_response_code(404);
echo json_encode(['error' => 'Not Found']);
?>
