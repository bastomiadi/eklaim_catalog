<?php
// Load environment variables
function loadEnv($path = null) {
    if ($path === null) {
        $path = __DIR__ . '/../.env';
    }
    
    if (!file_exists($path)) {
        throw new Exception("Environment file not found at: " . $path);
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Load .env file
loadEnv();

// Set configuration constants
define('ENCRYPTION_KEY', $_ENV['ENCRYPTION_KEY'] ?? '');
define('API_URL', $_ENV['API_URL'] ?? 'http://10.10.1.1/eklaim/ws.php');