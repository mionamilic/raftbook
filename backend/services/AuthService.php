<?php

require_once __DIR__ . '/../dao/UserDAO.php';
require_once __DIR__ . '/../config/JwtConfig.php';

use Firebase\JWT\JWT;

// Servis za autentifikaciju korisnika.
class AuthService
{
    private $userDao;

    public function __construct()
    {
        $this->userDao = new UserDAO();
    }

    // Prijavljivanje korisnika i generisanje JWT tokena.
    public function login($email, $password)
    {
        // Provjeravamo unesene podatke.
        if (!is_string($email) || !is_string($password)) {
            return null;
        }

        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false) {
            return null;
        }

        // Trazimo korisnika prema email adresi.
        $user = $this->userDao->getByEmail($email);

        // Provjeravamo korisnika i njegovu lozinku.
        if (!$user ||
            !password_verify($password, $user['password_hash'])) {
            return null;
        }

        // Dozvoljavamo samo postojece korisnicke uloge.
        if (!in_array($user['role'], ['admin', 'customer'], true)) {
            return null;
        }

        // Vrijeme kreiranja tokena.
        $issuedAt = time();

        // Podaci koje smjestamo u JWT token.
        $payload = [
            'user_id' => (int) $user['user_id'],
            'role' => $user['role'],
            'iat' => $issuedAt,
            'exp' => $issuedAt + JwtConfig::EXPIRATION
        ];

        // Potpisujemo token tajnim kljucem.
        $token = JWT::encode(
            $payload,
            JwtConfig::getSecret(),
            JwtConfig::ALGORITHM
        );

        // Vracamo token i podatke korisnika bez lozinke.
        return [
            'message' => 'Login successful!',
            'token' => $token,
            'user' => [
                'user_id' => (int) $user['user_id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
    }
}