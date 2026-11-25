
<?php

$configPath = __DIR__ . '/database.local.php';

if (!file_exists($configPath)) {
    throw new RuntimeException(
        'File database.local.php tidak ditemukan.'
    );
}

$config = require $configPath;

$dsn = "mysql:host={$config['host']};"
    . "port={$config['port']};"
    . "dbname={$config['dbname']};"
    . "charset={$config['charset']}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    PDO::ATTR_EMULATE_PREPARES => false
];

$pdo = new PDO(
    $dsn,
    $config['username'],
    $config['password'],
    $options
);

return $pdo;
