<?php

// Prijavljujemo sve PHP greske.
error_reporting(E_ALL);

// Greske ne prikazujemo korisniku direktno.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
// Greske zapisujemo u log umjesto prikazivanja korisniku.
ini_set('log_errors', '1');

// Pokrecemo output buffer.
ob_start();

// CORS konfiguracija za frontend.
$allowedOrigins = [
    'http://127.0.0.1:5500',
    'http://localhost:5500'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}

// Dozvoljavamo HTTP metode koje koristi REST API.
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

// Dozvoljavamo slanje JSON podataka i JWT tokena.
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Obradjujemo preflight zahtjeve browsera.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Ucitavamo FlightPHP, Swagger i JWT biblioteku.
require_once __DIR__ . '/vendor/autoload.php';
// Ucitavamo middleware za logovanje i obradu gresaka.
require_once __DIR__ . '/middleware/LoggingMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';

// Nakon obrade zahtjeva zapisujemo podatke u log.
Flight::after('start', function () {
    LoggingMiddleware::log();
});

// Centralizovana obrada neocekivanih gresaka.
Flight::map('error', function ($error) {
    ErrorMiddleware::handle($error);
});
// Pocetna ruta za provjeru rada backend-a.
Flight::route('GET /', function () {
    Flight::json([
        'message' => 'RaftBook API is running',
        'milestone' => 4
    ]);
});

// Ruta za provjeru dostupnosti backend-a.
Flight::route('GET /api/health', function () {
    Flight::json([
        'status' => 'success',
        'message' => 'RaftBook backend is working'
    ]);
});

// Ruta koja generise OpenAPI dokumentaciju.
Flight::route('GET /api/docs', function () {

    require_once __DIR__ . '/docs/openapi.php';

    $openapi = \OpenApi\Generator::scan([
        __DIR__ . '/docs'
    ]);

    Flight::response()->header(
        'Content-Type',
        'application/json'
    );

    Flight::response()->write($openapi->toJson());
});

// Ruta za Swagger korisnicki interfejs.
Flight::route('GET /api/swagger', function () {

    $html = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RaftBook API Documentation</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
</head>
<body>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>

    <script>
        SwaggerUIBundle({
            url: '/api/docs',
            dom_id: '#swagger-ui',
            deepLinking: true
        });
    </script>

</body>
</html>
HTML;

    Flight::response()->header(
        'Content-Type',
        'text/html; charset=utf-8'
    );

    Flight::response()->write($html);
});

// Ucitavamo sve REST API rute.
require_once __DIR__ . '/routes/ApiRoutes.php';

// Uklanjamo nezeljeni ispis.
ob_end_clean();




// Pokrecemo FlightPHP aplikaciju.
Flight::start();