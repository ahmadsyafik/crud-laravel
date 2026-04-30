<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec('DROP DATABASE IF EXISTS crud_simple');
    $pdo->exec('CREATE DATABASE crud_simple CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "Database dropped and recreated successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
