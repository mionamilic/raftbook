<?php

class WeatherService
{
    // Funkcija koja preuzima vremenske podatke za Focu.
    public function getWeather()
    {
        // Geografske koordinate Foce.
        $latitude = 43.5065;
        $longitude = 18.7785;

        // Adresa eksternog API-ja i podaci koje trazimo.
        $url = "https://api.open-meteo.com/v1/forecast"
            . "?latitude=" . $latitude
            . "&longitude=" . $longitude
            . "&current=temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m"
            . "&timezone=Europe%2FSarajevo";

        // Pokrecemo cURL za komunikaciju sa eksternim API-jem.
        $curl = curl_init($url);

        // Odgovor API-ja cuvamo u promjenljivoj.
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        // Maksimalno vrijeme za uspostavljanje veze je 3 sekunde.
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 3);

        // Maksimalno trajanje cijelog zahtjeva je 5 sekundi.
        curl_setopt($curl, CURLOPT_TIMEOUT, 5);

        // Saljemo zahtjev eksternom API-ju.
        $response = curl_exec($curl);

        // Preuzimamo HTTP status i eventualnu gresku.
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        // Zatvaramo cURL konekciju.
        curl_close($curl);

        // Provjeravamo da li je zahtjev bio uspjesan.
        if ($response === false || $statusCode !== 200) {

            // Gresku zapisujemo u error.log fajl.
            error_log(
                date('Y-m-d H:i:s') .
                " Weather API error: " .
                $statusCode . " " . $error . PHP_EOL,
                3,
                __DIR__ . '/../logs/error.log'
            );

            // Korisniku ne prikazujemo tehnicke detalje greske.
            throw new RuntimeException(
                'Weather service is currently unavailable.'
            );
        }

        // Pretvaramo JSON odgovor u PHP niz.
        $data = json_decode($response, true);

        // Provjeravamo da li odgovor sadrzi vremenske podatke.
        if (!is_array($data) || !isset($data['current'])) {

            error_log(
                date('Y-m-d H:i:s') .
                " Invalid Weather API response" . PHP_EOL,
                3,
                __DIR__ . '/../logs/error.log'
            );

            throw new RuntimeException(
                'Invalid weather data.'
            );
        }

        // Vracamo podatke koje cemo prikazati na frontendu.
        return [
            'location' => 'Foca',
            'temperature' => $data['current']['temperature_2m'],
            'humidity' => $data['current']['relative_humidity_2m'],
            'precipitation' => $data['current']['precipitation'],
            'wind_speed' => $data['current']['wind_speed_10m']
        ];
    }
}
