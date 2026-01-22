<?php
// Public entry point

// Display errors for development (switch off in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define Root Path
define('ROOT_PATH', dirname(__DIR__));

// Define Base URL for public assets and routing
$scriptName = $_SERVER['SCRIPT_NAME'];
$dirName = dirname($scriptName);
$baseUrl = str_replace('\\', '/', $dirName);

// Handle "." returned by dirname
if ($baseUrl === '.') {
    $baseUrl = '';
}

// Adjust for running via root index.php rewrite vs direct public access
// If we are essentially at the root but the file is in public, or we need to point to public
// We check if 'public' is already in the path or if we need to append it.
// Simpler approach: If the script is executing from public/index.php, the base usually includes /public
// unless it's rewritten to root. 

// Heuristic: If we are in the 'public' folder physically, but URL doesn't show it (rewrite), we might need to append it for assets?
// Actually, for assets (css/images), they ARE in public. So we almost always want /public in the path 
// UNLESS the webroot is explicitly set to public folder.

// Given the user setup: https://www.deskzap.com.br/public/login
// We WANT /public in the URL.

if (basename($baseUrl) !== 'public') {
    // If we are not seeing public in script path, assume we need to add it 
    // (Common in simple rewrites or root includes)
    $baseUrl .= '/public';
}

// CRITICAL: Ensure exactly ONE leading slash and NO trailing slash
$baseUrl = '/' . ltrim($baseUrl, '/');
$baseUrl = rtrim($baseUrl, '/');

define('BASE_URL', $baseUrl);

// Autoloader (Simple implementation for our structure)
spl_autoload_register(function ($class) {
    // Prefix mapping
    $prefixes = [
        'App\\' => ROOT_PATH . '/app/',
        'Config\\' => ROOT_PATH . '/config/',
    ];

    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require $file;
            return;
        }
    }
    
    // Fallback for non-namespaced or root classes if any (e.g. legacy)
});

// Load Configuration
require_once ROOT_PATH . '/config/config.php';

// Initialize Router
use App\Core\Router;

$router = new Router();

// Load Routes
require_once ROOT_PATH . '/routes/web.php';

// Dispatch
$router->dispatch();
