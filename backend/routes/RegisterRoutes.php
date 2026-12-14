<?php

require_once __DIR__ . '/../services/UserService.php';

// Javna ruta za registraciju novog korisnika.
Flight::route('POST /api/register', function () {

    try {
        // Preuzimamo podatke sa frontenda.
        $data = Flight::request()->data->getData();

        // Servis provjerava podatke i hesuje lozinku.
        $userService = new UserService();
        $userId = $userService->create($data);
        // Podaci novog korisnika za evidentiranje registracije.
        Flight::set('user', (object) [
            'user_id' => $userId,
            'role' => 'customer'
        ]);
        // Uspjesno kreiranje korisnika.
        Flight::json([
            'message' => 'Registration successful!',
            'user_id' => $userId
        ], 201);

    } catch (InvalidArgumentException $e) {

        // Korisnik je poslao neispravne podatke.
        Flight::json([
            'error' => $e->getMessage()
        ], 400);

    } catch (DomainException $e) {

        // Email adresa vec postoji.
        Flight::json([
            'error' => $e->getMessage()
        ], 409);

    } catch (PDOException $e) {

        // MySQL greska 1062 oznacava dupliranu vrijednost.
        if (($e->errorInfo[1] ?? null) == 1062) {
            Flight::json([
                'error' => 'Email is already registered.'
            ], 409);
            return;
        }

        error_log($e->getMessage());

        Flight::json([
            'error' => 'Server error.'
        ], 500);

    } catch (Throwable $e) {

        // Tehnicke detalje zapisujemo u log.
        error_log($e->getMessage());

        Flight::json([
            'error' => 'Server error.'
        ], 500);
    }
});