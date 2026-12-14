<?php

class JwtConfig
{
    // Ucitavamo tajni kljuc iz sistemske varijable.
    // Kljuc koristimo za potpisivanje i provjeru JWT tokena.
    public static function getSecret()
    {
        $secret = getenv('JWT_SECRET');

        // Provjeravamo da li je tajni kljuc postavljen.
        if (!$secret || strlen($secret) < 32) {
            throw new RuntimeException('JWT secret is not configured.');
        }

        return $secret;
    }

    // Algoritam kojim potpisujemo JWT token.
    public const ALGORITHM = 'HS256';

    // Token vrijedi 3600 sekundi, odnosno jedan sat.
    public const EXPIRATION = 3600;
}