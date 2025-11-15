<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Core\Database;

$migrations = [
    __DIR__ . '/../../database/migrations/001_create_users_table.sql',
];

$db = Database::getConnection();

foreach ($migrations as $migration) {
    if (!file_exists($migration)) {
        echo "Migration file not found: $migration\n";
        continue;
    }
    $sql = file_get_contents($migration);
    try {
        $db->exec($sql);
        echo "Migration executed: $migration\n";
    } catch (PDOException $e) {
        echo "Migration failed for $migration: " . $e->getMessage() . "\n";
    }
}