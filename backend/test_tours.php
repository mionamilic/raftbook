<?php

// Test mozemo pokrenuti samo kroz terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// Ucitavamo DAO za rad sa turama.
require_once __DIR__ . '/dao/TourDAO.php';

try {
    // Kreiramo objekat TourDAO klase.
    $tourDAO = new TourDAO();

    // Preuzimamo sve ture iz baze.
    $tours = $tourDAO->getAll();

    // Prikazujemo rezultate u JSON formatu.
    echo json_encode(
        $tours,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

} catch (Throwable $e) {

    // Gresku zapisujemo u log.
    error_log($e->getMessage());

    echo "ERROR: Could not load tours.";
    exit(1);
}