<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // First, try to create the migrations table manually
    $pdo->exec('USE crud_simple');
    
    // Check if table exists and drop it if it does
    $tables = $pdo->query("SHOW TABLES LIKE 'migrations'")->fetchAll();
    if (!empty($tables)) {
        echo "migrations table already exists\n";
        exit(0);
    }
    
    // Create the migrations table
    $sql = <<<SQL
    CREATE TABLE `migrations` (
        `id` int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `migration` varchar(255) NOT NULL,
        `batch` int NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL;
    
    $pdo->exec($sql);
    echo "migrations table created successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
