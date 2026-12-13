<?php
require_once __DIR__ . '/../utils/Logger.php';
// Servis za komunikaciju sa eksternim Weather API-jem.
class WeatherService
{
    public function getWeather()
    {
        // Koordinate Foce.
        $latitude = 43.5065;
        $longitude = 18.7785;

        // Parametri koje saljemo eksternom API-ju.
        $params = http_build_query([
            'latitude' => $latitude,
            'longitude' => $longitude,
            'current' => 'temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m',
            'timezone' => 'Europe/Sarajevo'
        ]);

        $url = 'https://api.open-meteo.com/v1/forecast?' . $params;

        // Pokrecemo cURL konekciju.
        $curl = curl_init($url);

        if ($curl === false) {
            throw new RuntimeException(
                'Weather service is currently unavailable.'
            );
        }

        // Podesavamo maksimalno trajanje zahtjeva.
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 5
        ]);
// Evidentiramo poziv eksternog API-ja.
Logger::info('Calling Open-Meteo Weather API.');
        // Saljemo zahtjev eksternom API-ju.
        $response = curl_exec($curl);

        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        curl_close($curl);

        // Obradjujemo greske eksternog API-ja.
        if ($response === false || $statusCode !== 200) {
            $this->logError(
                'Weather API error: ' . $statusCode . ' ' . $error
            );

            throw new RuntimeException(
                'Weather service is currently unavailable.'
            );
        }

        // Pretvaramo JSON odgovor u PHP niz.
        $data = json_decode($response, true);

        $current = $data['current'] ?? null;

        // Provjeravamo da li smo dobili sve potrebne podatke.
        $fields = [
            'temperature_2m',
            'relative_humidity_2m',
            'precipitation',
            'wind_speed_10m'
        ];

        foreach ($fields as $field) {
            if (!is_array($current) ||
                !isset($current[$field]) ||
                !is_numeric($current[$field])) {
                $this->logError('Invalid Weather API response.');

                throw new RuntimeException(
                    'Invalid weather data.'
                );
            }
        }

        // Vracamo podatke potrebne frontendu.
        return [
            'location' => 'Foca',
            'temperature' => $current['temperature_2m'],
            'humidity' => $current['relative_humidity_2m'],
            'precipitation' => $current['precipitation'],
            'wind_speed' => $current['wind_speed_10m']
        ];
    }

    // Zapisujemo tehnicke greske u log fajl.
    private function logError($message)
    {
        error_log(
            date('Y-m-d H:i:s') . ' ' . $message . PHP_EOL,
            3,
            __DIR__ . '/../logs/error.log'
        );
    }
}