<?php

class Database
{
    // Funkcija za povezivanje sa MySQL bazom.
    public static function connect()
    {
        // Ucitavamo privatne podatke za pristup bazi.
        $config = require __DIR__ . '/config.php';

        $host = $config['host'];
        $dbname = $config['dbname'];
        $username = $config['username'];
        $password = $config['password'];

        try {
            // Kreiramo PDO konekciju sa bazom podataka.
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    // PDO prijavljuje greske kao izuzetke.
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Podatke vracamo kao asocijativne nizove.
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                    // Koristimo prave prepared statements.
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            // Vracamo uspostavljenu konekciju.
            return $pdo;

        } catch (PDOException $e) {
            // Tehnicku gresku zapisujemo u log.
            error_log($e->getMessage());

            // Korisniku ne otkrivamo detalje o bazi.
            throw new RuntimeException('Database connection failed.');
        }
    }
}