<?php

require_once __DIR__ . '/BaseDao.php';

// DAO klasa za rad sa korisnicima.
class UserDAO extends BaseDao
{
    public function __construct()
    {
        // Definisemo tabelu i njen primarni kljuc.
        parent::__construct('users', 'user_id');
    }

    // Pronalazimo korisnika na osnovu email adrese.
    // Ovu funkciju koristimo za registraciju i login.
    public function getByEmail($email)
    {
        // Pripremamo SQL upit.
        $stmt = $this->connection->prepare(
            'SELECT * FROM users WHERE email = ?'
        );

        // Prosljedjujemo email kao parametar upita.
        $stmt->execute([$email]);

        // Vracamo podatke pronadjenog korisnika.
        // Ako korisnik ne postoji, funkcija vraca false.
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}