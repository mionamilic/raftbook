<?php

// Ucitavamo servis za autentifikaciju korisnika.
require_once __DIR__ . '/../services/AuthService.php';

// POST ruta koja prima podatke za prijavljivanje.
Flight::route('POST /api/login', function () {

    try {
        // Preuzimamo podatke koje je korisnik poslao.
        $data = Flight::request()->data->getData();

        // Preuzimamo email i lozinku iz zahtjeva.
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Provjeravamo da li su uneseni ispravni podaci.
        if (!is_string($email) || !is_string($password)) {
            Flight::json(['error' => 'Invalid request data.'], 400);
            return;
        }

        $email = trim($email);
        // Provjeravamo da li su oba polja popunjena.
        if ($email === '' || $password === '') {
            Flight::json([
                'error' => 'Email and password are required.'
            ], 400);
            return;
        }

        // Kreiramo objekat servisa za autentifikaciju.
        $authService = new AuthService();

        // Servis provjerava lozinku i generise JWT token.
        $result = $authService->login($email, $password);

        // Ako podaci nisu ispravni, vracamo status 401.
        if ($result === null) {
            Flight::json([
                'error' => 'Invalid email or password.'
            ], 401);
            return;
        }

        // Ako je prijava uspjesna, vracamo token
        // i osnovne podatke korisnika.
        // Cuvamo podatke prijavljenog korisnika za logovanje.
        Flight::set('user', (object) $result['user']);

        // Vracamo token i podatke korisnika.
        Flight::json($result, 200);

    } catch (Throwable $e) {

        // Gresku zapisujemo u log, a ne prikazujemo korisniku.
        error_log(
            date('Y-m-d H:i:s') . ' Login error: ' .
            $e->getMessage() . PHP_EOL,
            3,
            __DIR__ . '/../logs/error.log'
        );

        // Korisniku vracamo samo opstu poruku o gresci.
        Flight::json([
            'error' => 'Server error.'
        ], 500);
    }
});