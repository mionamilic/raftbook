<?php

require_once __DIR__ . '/../config/JwtConfig.php';
require_once __DIR__ . '/../dao/UserDAO.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Middleware za provjeru autentifikacije korisnika.
class AuthMiddleware
{
    public static function authenticate()
    {
        // Uklanjamo eventualne prethodne podatke korisnika.
        Flight::set('user', null);

        // Preuzimamo Authorization header iz zahtjeva.
        $authorization = Flight::request()->getHeader('Authorization');

        // Provjeravamo da li je Bearer token poslan.
        if (!$authorization ||
            !preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches)) {

            Flight::json([
                'error' => 'Authentication required.'
            ], 401);

            return false;
        }

        // Izdvajamo JWT token iz headera.
        $token = $matches[1];

        try {
            // Ucitavamo tajni kljuc.
            $secret = JwtConfig::getSecret();

        } catch (RuntimeException $e) {
            error_log($e->getMessage());

            Flight::json([
                'error' => 'Server error.'
            ], 500);

            return false;
        }

        try {
            // Provjeravamo potpis i vrijeme isteka tokena.
            $decoded = JWT::decode(
                $token,
                new Key($secret, JwtConfig::ALGORITHM)
            );

            // Provjeravamo obavezne podatke unutar tokena.
            if (!isset($decoded->user_id, $decoded->role, $decoded->exp) ||
                filter_var(
                    $decoded->user_id,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                ) === false ||
                !in_array($decoded->role, ['admin', 'customer'], true)) {

                Flight::json([
                    'error' => 'Invalid token.'
                ], 401);

                return false;
            }

        } catch (Exception $e) {
            // Token je neispravan ili je istekao.
            Flight::json([
                'error' => 'Invalid or expired token.'
            ], 401);

            return false;
        }

        try {
            // Provjeravamo da li korisnik jos postoji u bazi.
            $userDao = new UserDAO();
            $user = $userDao->getById($decoded->user_id);

            // Provjeravamo trenutnu ulogu korisnika.
            if (!$user || $user['role'] !== $decoded->role) {
                Flight::json([
                    'error' => 'Invalid user or changed role.'
                ], 401);

                return false;
            }

            // Cuvamo samo potrebne podatke korisnika.
            Flight::set('user', (object) [
                'user_id' => (int) $user['user_id'],
                'role' => $user['role']
            ]);

            return true;

        } catch (Throwable $e) {
            // Greske baze zapisujemo u log.
            error_log($e->getMessage());

            Flight::json([
                'error' => 'Server error.'
            ], 500);

            return false;
        }
    }
}