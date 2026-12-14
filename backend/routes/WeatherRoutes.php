<?php

// Ucitavamo servis koji komunicira sa eksternim API-jem.
require_once __DIR__ . '/../services/WeatherService.php';

// Kreiramo GET rutu za preuzimanje vremenskih podataka.
Flight::route('GET /api/weather', function () {

    try {
        // Kreiramo objekat WeatherService klase.
        $weatherService = new WeatherService();

        // Pozivamo funkciju koja preuzima vremenske podatke.
        $weather = $weatherService->getWeather();

        // Vracamo podatke u JSON formatu i HTTP status 200.
        Flight::json($weather, 200);

    } catch (RuntimeException $e) {

        // Ako eksterni API nije dostupan, vracamo status 503.
        Flight::json([
            'error' => 'Weather service is currently unavailable.'
        ], 503);

    } catch (Throwable $e) {

        // Neocekivanu gresku zapisujemo u log fajl.
        error_log(
            date('Y-m-d H:i:s') . " " .
            $e->getMessage() . PHP_EOL,
            3,
            __DIR__ . '/../logs/error.log'
        );

        // Korisniku ne prikazujemo tehnicke detalje greske.
        Flight::json([
            'error' => 'Server error'
        ], 500);
    }
});