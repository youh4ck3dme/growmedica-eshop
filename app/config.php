<?php
// Konfigurácia načítaná z .env súborov
$app_env = $_ENV['APP_ENV'] ?? 'production';
$base_url = $_ENV['BASE_URL'] ?? '';
$mistral_api_key = $_ENV['MISTRAL_API_KEY'] ?? 'Tvoj_Mistral_API_Key';

// Rozhodnutie o type pripojenia (SQLite vs PostgreSQL/Supabase)
if (!empty($_ENV['DB_HOST'])) {
    // PostgreSQL (Supabase)
    $db_dsn = "pgsql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};port=5432";
    $db_user = $_ENV['DB_USER'] ?? 'postgres';
    $db_pass = $_ENV['DB_PASS'] ?? '';
} else {
    // Lokálna SQLite
    $db_dsn = $_ENV['DB_DSN'] ?? 'sqlite:' . __DIR__ . '/../eshop.sqlite';
    $db_dsn = str_replace('__DIR__', __DIR__, $db_dsn);
    $db_user = null;
    $db_pass = null;
}

// Zapnuté chybové hlásenia pre vývoj
if ($app_env === 'local') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
