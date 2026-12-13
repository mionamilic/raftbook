<?php

// Prijavljujemo sve PHP greske.
error_reporting(E_ALL);

// Greske ne prikazujemo korisniku direktno.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');

// Pokrecemo buffer koji cuva eventualni nezeljeni ispis.
ob_start();

// Ucitavamo FlightPHP, Swagger i ostale biblioteke.
require_once __DIR__ . '/vendor/autoload.php';

// Pocetna ruta za provjeru rada backend-a.
Flight::route('GET /', function () {
    Flight::json([
        'message' => 'RaftBook API is running',
        'milestone' => 3
    ]);
});

// Ruta za provjeru dostupnosti backend-a.
Flight::route('GET /api/health', function () {
    Flight::json([
        'status' => 'success',
        'message' => 'RaftBook backend is working'
    ]);
});

// Ruta koja generise OpenAPI dokumentaciju u JSON formatu.
Flight::route('GET /api/docs', function () {

    require_once __DIR__ . '/docs/openapi.php';

    // Swagger cita dokumentaciju iz docs foldera.
    $openapi = \OpenApi\Generator::scan([
        __DIR__ . '/docs'
    ]);

    // FlightPHP salje kompletan JSON odgovor.
    Flight::response()->header(
        'Content-Type',
        'application/json'
    );

    Flight::response()->write($openapi->toJson());
});

// Ruta koja prikazuje Swagger korisnicki interfejs.
Flight::route('GET /api/swagger', function () {

    // HTML stranica za prikaz API dokumentacije.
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

    // FlightPHP salje HTML odgovor browseru.
    Flight::response()->header(
        'Content-Type',
        'text/html; charset=utf-8'
    );

    Flight::response()->write($html);
});

// Ucitavamo sve REST API rute.
require_once __DIR__ . '/routes/ApiRoutes.php';

// Uklanjamo nezeljeni ispis nastao tokom ucitavanja fajlova.
ob_end_clean();

// Pokrecemo FlightPHP aplikaciju.
Flight::start();