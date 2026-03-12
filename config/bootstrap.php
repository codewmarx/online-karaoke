<?php
    declare(strict_types=1);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once __DIR__ . '/../vendor/autoload.php';

    use Dotenv\Dotenv;

    $envPath = realpath(__DIR__ . '/../.env');

    if (!$envPath || !file_exists($envPath)) {
        echo "Cannot find .env at: " . (__DIR__ . '/../.env');
        exit;
}

$dotenv = Dotenv::createImmutable(dirname($envPath));
$dotenv->load();