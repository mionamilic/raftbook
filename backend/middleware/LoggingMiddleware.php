<?php

require_once __DIR__ . '/../utils/Logger.php';

class LoggingMiddleware
{
    // Evidentiramo svaki HTTP zahtjev.
    public static function log()
    {
        $request = Flight::request();
        $response = Flight::response();

        // Preuzimamo podatke prijavljenog korisnika.
        $user = Flight::get('user');

        $userId = $user->user_id ?? 'guest';
        $role = $user->role ?? 'guest';

        // Pripremamo podatke o zahtjevu.
        $method = $request->method;
        $path = parse_url($request->url, PHP_URL_PATH);
        $status = $response->status();

        $message = "$method $path | Status: $status"
            . " | User: $userId | Role: $role";

        // Svaki zahtjev zapisujemo u info.log.
        Logger::info($message);

        // Neuspjesne zahtjeve zapisujemo i u error.log.
        if ($status >= 400) {
            Logger::error($message);
        }
    }
}