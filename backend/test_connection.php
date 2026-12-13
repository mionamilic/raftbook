<?php

// Test mozemo pokrenuti samo kroz terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// Ucitavamo konfiguraciju baze.
require_once __DIR__ . '/config/Database.php';

try {
    // Pokusavamo uspostaviti konekciju sa bazom.
    $pdo = Database::connect();

    echo "SUCCESS! Connected to raftbook database.";

} catch (Throwable $e) {

    // Tehnicke detalje greske zapisujemo u log.
    error_log($e->getMessage());

    echo "ERROR! Could not connect to database.";
    exit(1);
}