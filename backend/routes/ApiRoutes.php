<?php

// Ucitavamo servise.
require_once __DIR__ . '/../services/TourService.php';
require_once __DIR__ . '/../services/CategoryService.php';
require_once __DIR__ . '/../services/BookingService.php';
require_once __DIR__ . '/../services/ReviewService.php';
require_once __DIR__ . '/../services/UserService.php';

// Ucitavamo middleware za autentifikaciju i autorizaciju.
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../middleware/RoleMiddleware.php';

// Funkcija za vracanje JSON odgovora.
function apiResponse($status, $data)
{
    Flight::json($data, $status);
}

// Provjeravamo da li je korisnik prijavljen.
function requireAuthenticatedUser()
{
    return AuthMiddleware::authenticate();
}

// Provjeravamo da li je korisnik administrator.
function requireAdmin()
{
    return requireAuthenticatedUser() &&
        RoleMiddleware::authorize('admin');
}

// Provjeravamo ulogu trenutno prijavljenog korisnika.
function isAdmin()
{
    $user = Flight::get('user');

    return $user && $user->role === 'admin';
}

// Provjeravamo vlasnistvo nad rezervacijom ili recenzijom.
function isOwner($item)
{
    $user = Flight::get('user');

    return $user &&
        isset($item['user_id']) &&
        (int) $item['user_id'] === (int) $user->user_id;
}

// Zadrzavamo samo dozvoljena polja iz zahtjeva.
function allowedFields($data, $fields)
{
    if (!is_array($data)) {
        throw new InvalidArgumentException('Invalid request data.');
    }

    return array_intersect_key($data, array_flip($fields));
}

// Provjeravamo da li je ID pozitivan cijeli broj.
function validateId($id)
{
    if (filter_var($id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]) === false) {
        throw new InvalidArgumentException('Invalid ID.');
    }
}

// Zajednicka obrada gresaka API-ja.
function handleApiError($e)
{
    if ($e instanceof InvalidArgumentException) {
        apiResponse(400, ['error' => $e->getMessage()]);

    } elseif ($e instanceof DomainException) {
        apiResponse(409, ['error' => $e->getMessage()]);

    } elseif ($e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1062) {

        apiResponse(409, ['error' => 'Record already exists.']);

    } elseif ($e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1451) {

        apiResponse(409, [
            'error' => 'Record is used by another record.'
        ]);

    } elseif ($e instanceof PDOException &&
        ($e->errorInfo[1] ?? null) == 1452) {

        apiResponse(400, [
            'error' => 'Related record does not exist.'
        ]);

    } else {
        // Interne greske ne prikazujemo korisniku.
        error_log($e->getMessage());

        apiResponse(500, ['error' => 'Server error.']);
    }
}

// Funkcija koja registruje CRUD rute za svaki entitet.
function registerCrudRoutes($resource, $serviceClass)
{
    // GET - prikaz svih zapisa.
    Flight::route("GET /api/$resource", function ()
        use ($resource, $serviceClass) {

        try {
            // Samo administrator vidi sve korisnike.
            if ($resource === 'users' && !requireAdmin()) {
                return;
            }

            // Pregled rezervacija zahtijeva prijavu.
            if ($resource === 'bookings' &&
                !requireAuthenticatedUser()) {
                return;
            }

            $service = new $serviceClass();
            $items = $service->getAll();

            // Customer vidi samo svoje rezervacije.
            if ($resource === 'bookings' && !isAdmin()) {
                $items = array_values(
                    array_filter($items, function ($item) {
                        return isOwner($item);
                    })
                );
            }

            apiResponse(200, $items);

        } catch (Throwable $e) {
            handleApiError($e);
        }
    });

    // GET - prikaz jednog zapisa prema ID-u.
    Flight::route("GET /api/$resource/@id", function ($id)
        use ($resource, $serviceClass) {

        try {
            if ($resource === 'users' && !requireAdmin()) {
                return;
            }

            if ($resource === 'bookings' &&
                !requireAuthenticatedUser()) {
                return;
            }

            validateId($id);

            $service = new $serviceClass();
            $item = $service->getById($id);

            // Provjeravamo da li zapis postoji.
            if (!$item) {
                apiResponse(404, ['error' => 'Not found.']);
                return;
            }

            // Customer ne moze pregledati tudju rezervaciju.
            if ($resource === 'bookings' &&
                !isAdmin() && !isOwner($item)) {

                apiResponse(403, ['error' => 'Access denied.']);
                return;
            }

            apiResponse(200, $item);

        } catch (Throwable $e) {
            handleApiError($e);
        }
    });

    // POST - kreiranje novog zapisa.
    Flight::route("POST /api/$resource", function ()
        use ($resource, $serviceClass) {

        try {
            // Ture, kategorije i korisnike dodaje admin.
            if (in_array($resource, [
                'tours', 'categories', 'users'
            ], true)) {

                if (!requireAdmin()) {
                    return;
                }

            } else {
                // Rezervacije i recenzije zahtijevaju prijavu.
                if (!requireAuthenticatedUser()) {
                    return;
                }
            }

            $data = Flight::request()->data->getData();

            // Dozvoljena polja za kreiranje zapisa.
            $fields = [
                'tours' => [
                    'category_id', 'title', 'description',
                    'price', 'duration', 'location'
                ],
                'categories' => [
                    'name', 'description'
                ],
                'bookings' => [
                    'tour_id', 'booking_date', 'participants'
                ],
                'reviews' => [
                    'tour_id', 'rating', 'comment'
                ],
                'users' => [
                    'full_name', 'email', 'password'
                ]
            ];

            $data = allowedFields($data, $fields[$resource]);

            // ID vlasnika uzimamo iz autentifikacije,
            // a ne iz podataka koje korisnik salje.
            if (in_array($resource, [
                'bookings', 'reviews'
            ], true)) {

                $user = Flight::get('user');
                $data['user_id'] = $user->user_id;
            }

            // Service sloj provjerava i upisuje podatke.
            $service = new $serviceClass();
            $id = $service->create($data);

            apiResponse(201, [
                'message' => 'Created successfully',
                'id' => $id
            ]);

        } catch (Throwable $e) {
            handleApiError($e);
        }
    });

    // PUT/PATCH - izmjena postojeceg zapisa.
    Flight::route("PUT|PATCH /api/$resource/@id", function ($id)
        use ($resource, $serviceClass) {

        try {
            // Recenziju mijenja vlasnik ili administrator.
            if ($resource === 'reviews') {
                if (!requireAuthenticatedUser()) {
                    return;
                }

            } else {
                // Ostale zapise mijenja administrator.
                if (!requireAdmin()) {
                    return;
                }
            }

            validateId($id);

            $service = new $serviceClass();
            $item = $service->getById($id);

            if (!$item) {
                apiResponse(404, ['error' => 'Not found.']);
                return;
            }

            // Provjeravamo vlasnistvo nad recenzijom.
            if ($resource === 'reviews' &&
                !isAdmin() && !isOwner($item)) {

                apiResponse(403, ['error' => 'Access denied.']);
                return;
            }

            // Preuzimamo JSON podatke iz zahtjeva.
            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            // Dozvoljena polja za izmjenu svakog entiteta.
            $fields = [
                'tours' => [
                    'category_id', 'title', 'description',
                    'price', 'duration', 'location'
                ],
                'categories' => [
                    'name', 'description'
                ],
                'bookings' => [
                    'booking_date', 'participants', 'status'
                ],
                'reviews' => [
                    'rating', 'comment'
                ],
                'users' => [
                    'full_name', 'email'
                ]
            ];

            $data = allowedFields($data, $fields[$resource]);

            // Provjeravamo da li postoje podaci za izmjenu.
            if (empty($data)) {
                apiResponse(400, [
                    'error' => 'No valid fields to update.'
                ]);
                return;
            }

            // Service sloj provjerava vrijednosti.
            $service->update($id, $data);

            apiResponse(200, [
                'message' => 'Updated successfully'
            ]);

        } catch (Throwable $e) {
            handleApiError($e);
        }
    });

    // DELETE - brisanje postojeceg zapisa.
    Flight::route("DELETE /api/$resource/@id", function ($id)
        use ($resource, $serviceClass) {

        try {
            // Recenziju brise vlasnik ili administrator.
            if ($resource === 'reviews') {
                if (!requireAuthenticatedUser()) {
                    return;
                }

            } else {
                // Ostale zapise brise administrator.
                if (!requireAdmin()) {
                    return;
                }
            }

            validateId($id);

            $service = new $serviceClass();
            $item = $service->getById($id);

            if (!$item) {
                apiResponse(404, ['error' => 'Not found.']);
                return;
            }

            // Customer ne moze obrisati tudju recenziju.
            if ($resource === 'reviews' &&
                !isAdmin() && !isOwner($item)) {

                apiResponse(403, ['error' => 'Access denied.']);
                return;
            }

            $service->delete($id);

            apiResponse(200, [
                'message' => 'Deleted successfully'
            ]);

        } catch (Throwable $e) {
            handleApiError($e);
        }
    });
}

// Registrujemo CRUD rute za svih pet entiteta.
// Servis se kreira tek kada je odgovarajuca ruta pozvana.
registerCrudRoutes('tours', TourService::class);
registerCrudRoutes('categories', CategoryService::class);
registerCrudRoutes('bookings', BookingService::class);
registerCrudRoutes('reviews', ReviewService::class);
registerCrudRoutes('users', UserService::class);

// Ucitavamo javne rute.
require_once __DIR__ . '/WeatherRoutes.php';
require_once __DIR__ . '/RegisterRoutes.php';
require_once __DIR__ . '/LoginRoutes.php';

// Zasticena ruta za podatke prijavljenog korisnika.
Flight::route('GET /api/me', function () {

    try {
        if (!requireAuthenticatedUser()) {
            return;
        }

        // Preuzimamo ID autentifikovanog korisnika.
        $tokenUser = Flight::get('user');

        // Preuzimamo kompletne podatke bez lozinke.
        $userService = new UserService();
        $user = $userService->getById($tokenUser->user_id);

        if (!$user) {
            apiResponse(401, ['error' => 'User not found.']);
            return;
        }

        apiResponse(200, $user);

    } catch (Throwable $e) {
        handleApiError($e);
    }
});