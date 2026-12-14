<?php

require_once __DIR__ . '/../utils/Logger.php';

class ErrorMiddleware
{
    // Centralizovana obrada neocekivanih gresaka.
    public static function handle($error)
    {
        // Tehnicke detalje zapisujemo u log.
        Logger::error($error->getMessage());

        // Postavljamo HTTP status 500.
        http_response_code(500);

        // Saljemo odgovor u JSON formatu.
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => 'Internal server error.'
        ]);

        exit;
    }
}