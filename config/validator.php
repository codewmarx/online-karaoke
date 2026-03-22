<?php

    declare(strict_types=1);

    function requireString(array $data, string $key): string
    {
        if (!isset($data[$key]) || !is_string($data[$key]) || trim($data[$key]) === '') {
            throw new InvalidArgumentException("key is required");
        }

        return trim($data[$key]);
    }

    function optionalString(array $data, string $key): ?string
    {
        if (!isset($data[$key]) || trim((string)$data[$key]) === '') {
            return null;
        }

        return trim((string)$data[$key]);
    }

    function requireBoolean(array $data, string $key): bool 
    {
        return filter_var($data[$key] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    function validateRoomCode(?string $code): string
    {
        if (!$code) {
            handleError('ROOM_CODE_REQUIRED');
        }

        $code = strtoupper(trim($code));

        if (!preg_match('/^[A-Z0-9]{6}$/', $code)) {
            handleError('INVALID_ROOM_CODE');
        }

        return $code;
    }

?>