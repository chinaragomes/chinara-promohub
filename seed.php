<?php
// Seed Database
require_once __DIR__ . '/vendor/autoload.php';

// Load ENV
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

require_once __DIR__ . '/app/core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // Create Tables
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $db->exec($sql);
    echo "Tables created successfully.\n";

    // Seed Admin
    $email = 'admin@admin.com';
    $password = 'admin'; // Change this in production

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if (!$stmt->fetch()) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role, status) VALUES (?, ?, ?, 'admin', 'active')");
        $stmt->execute(['Admin System', $email, $hash]);
        echo "Admin user created: $email / $password\n";
    }
    else {
        echo "Admin user already exists.\n";
    }


}
catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
