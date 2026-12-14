<?php

// Greske ne prikazujemo direktno korisniku.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Preuzimamo putanju iz HTTP zahtjeva.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Dozvoljavamo pristup samo pocetnoj stranici i API rutama.
if ($path !== '/' && strpos($path, '/api/') !== 0) {
    http_response_code(404);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Not found.'
    ]);

    exit;
}

// Sve dozvoljene zahtjeve prosljedjujemo FlightPHP aplikaciji.
require_once __DIR__ . '/index.php';