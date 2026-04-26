<?php
require_once __DIR__ . '/app/Env.php';

// Load .env files
Env::load(__DIR__ . '/.env');
Env::load(__DIR__ . '/.env.local');

require_once __DIR__ . '/app/config.php';

global $inspector;
if (!empty($_ENV['INSPECTOR_INGESTION_KEY'])) {
    $configuration = new \Inspector\Configuration($_ENV['INSPECTOR_INGESTION_KEY']);
    $inspector = new \Inspector\Inspector($configuration);
} else {
    $inspector = null; // Fallback
}

// PSR-4 Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
