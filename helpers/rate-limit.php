<?php

    declare(strict_types=1);
    require_once __DIR__ . '/../config/error-handler.php';

    /**
     * Enforces a cooldown between room creation so users dont spam.
     * Users can create unlimited rooms but must wait until a specified cooldown 
     * period to prevent spamming 
     */
    function enforceRoomCreationCooldown(int $cooldownSeconds = 10): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $now = time();
        $lastCreated = $_SESSION['last_room_created_at'] ?? 0;
        $timeSinceLast = $now - $lastCreated;

        if ($timeSinceLast < $cooldownSeconds) {
            $waitTime = $cooldownSeconds - $timeSinceLast;
            handleError('COOLDOWN_ACTIVE', ['retry_after' => $waitTime], 429);
        }
    }

    /**
     * Function is called after 
     * room is created
     */
    function markRoomCreated(): void 
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION['last_room_created_at'] = time();
    }


?>