<?php

    declare(strict_types=1);

    function requireIdentity(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['visitor_id'])) {
            $_SESSION['visitor_id'] = bin2hex(random_bytes(16));
        }

        return [
            'visitor_id' => $_SESSION['visitor_id']
        ];
    }

?>