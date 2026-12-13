<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDAO.php';

// Servis za upravljanje korisnicima.
class UserService extends BaseService
{
    private $userDao;

    public function __construct()
    {
        $this->userDao = new UserDAO();

        parent::__construct($this->userDao);
    }

    // Registracija novog korisnika.
    public function create($data)
    {
        if (!is_string($data['full_name'] ?? null) ||
            !is_string($data['email'] ?? null) ||
            !is_string($data['password'] ?? null)) {
            throw new InvalidArgumentException(
                'Invalid registration data.'
            );
        }

        $fullName = trim($data['full_name']);
        $email = trim($data['email']);
        $password = $data['password'];

        // Provjeravamo ime korisnika.
        if ($fullName === '' || mb_strlen($fullName) > 100) {
            throw new InvalidArgumentException(
                'Invalid full name.'
            );
        }

        // Provjeravamo email adresu.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150) {
            throw new InvalidArgumentException(
                'Valid email is required.'
            );
        }

        // Provjeravamo duzinu i ispravnost lozinke.
        if (strlen($password) < 8 ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false) {
            throw new InvalidArgumentException(
                'Password must contain between 8 and 72 bytes.'
            );
        }

        // Provjeravamo da li email vec postoji.
        if ($this->userDao->getByEmail($email)) {
            throw new DomainException(
                'Email is already registered.'
            );
        }

        // Hesujemo lozinku i dodjeljujemo ulogu customer.
        $userData = [
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            'role' => 'customer'
        ];

        return parent::create($userData);
    }

    // Izmjena osnovnih podataka korisnika.
    public function update($id, $data)
    {
        // Ne dozvoljavamo direktnu izmjenu uloge i lozinke.
        $data = array_intersect_key(
            $data,
            array_flip(['full_name', 'email'])
        );

        if (array_key_exists('full_name', $data)) {
            if (!is_string($data['full_name']) ||
                trim($data['full_name']) === '' ||
                mb_strlen($data['full_name']) > 100) {
                throw new InvalidArgumentException(
                    'Invalid full name.'
                );
            }

            $data['full_name'] = trim($data['full_name']);
        }

        if (array_key_exists('email', $data)) {
            if (!is_string($data['email'])) {
                throw new InvalidArgumentException('Invalid email.');
            }

            $data['email'] = trim($data['email']);

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
                strlen($data['email']) > 150) {
                throw new InvalidArgumentException(
                    'Invalid email.'
                );
            }

            $existingUser = $this->userDao->getByEmail($data['email']);

            if ($existingUser &&
                (int) $existingUser['user_id'] !== (int) $id) {
                throw new DomainException(
                    'Email is already registered.'
                );
            }
        }

        return parent::update($id, $data);
    }

    // Preuzimamo sve korisnike bez hesiranih lozinki.
    public function getAll()
    {
        $users = parent::getAll();

        foreach ($users as $index => $user) {
            $users[$index] = $this->hidePassword($user);
        }

        return $users;
    }

    // Preuzimamo jednog korisnika bez lozinke.
    public function getById($id)
    {
        $user = parent::getById($id);

        return $user ? $this->hidePassword($user) : null;
    }

    // Uklanjamo hesiranu lozinku iz odgovora.
    private function hidePassword($user)
    {
        unset($user['password_hash']);

        return $user;
    }
}