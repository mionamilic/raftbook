<?php

class Logger
{
    // Zapisujemo informacije o uspjesnim operacijama.
    public static function info($message)
    {
        self::write('info', $message);
    }

    // Zapisujemo informacije o greskama.
    public static function error($message)
    {
        self::write('error', $message);
    }

    // Zajednicka funkcija za upis u log fajlove.
    private static function write($level, $message)
    {
        $file = __DIR__ . '/../logs/' . $level . '.log';

        // Svaki zapis sadrzi vrijeme, nivo i poruku.
        $message = str_replace(["\r", "\n"], ' ', $message);

        $entry = '[' . date('Y-m-d H:i:s') . '] '
            . strtoupper($level) . ' '
            . $message . PHP_EOL;

        error_log($entry, 3, $file);
    }
}