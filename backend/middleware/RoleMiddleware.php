<?php

// Middleware za provjeru korisnickih dozvola.
class RoleMiddleware
{
    public static function authorize($requiredRole)
    {
        // Preuzimamo autentifikovanog korisnika.
        $user = Flight::get('user');

        // Provjeravamo da li je korisnik prijavljen.
        if (!$user || !isset($user->role)) {
            Flight::json([
                'error' => 'Authentication required.'
            ], 401);

            return false;
        }

        // Provjeravamo da li korisnik ima potrebnu ulogu.
        if ($user->role !== $requiredRole) {
            Flight::json([
                'error' => 'Access denied.'
            ], 403);

            return false;
        }

        // Korisnik ima potrebnu dozvolu.
        return true;
    }
}