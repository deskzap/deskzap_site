<?php
// Root entry point

$uri = $_SERVER['REQUEST_URI'];

// If the request is specifically for the public folder (or rewritten to here for it),
// we should include the app instead of redirecting to prevent loops.
if (strpos($uri, '/public') !== false || strpos($uri, 'public') !== false) {
    require_once __DIR__ . '/public/index.php';
    exit;
}

// Otherwise, force redirect to public
header('Location: ./public/');
exit;
