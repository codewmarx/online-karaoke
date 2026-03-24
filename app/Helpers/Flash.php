<?php

namespace App\Helpers;

class Flash
{
    public static function set(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function pull(string $key): ?string
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return null;
        }
 
        $message = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);

        return $message;
    }
}

?>