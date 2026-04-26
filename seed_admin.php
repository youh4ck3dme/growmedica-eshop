<?php
require_once __DIR__ . '/bootstrap.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    $db = new PDO($db_dsn, $db_user, $db_pass);
    $stmt = $db->prepare("INSERT OR IGNORE INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);
    echo "Admin user created successfully (username: admin, password: admin123)\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
