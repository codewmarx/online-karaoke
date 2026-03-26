<?php

    declare(strict_types=1);

    function handleError(string $type, array $context = [], int $httpCode = 400): void 
    {
        $messages = [
            'DUPLICATE_ROOM_CODE' => 'Room code already exists. Please try another.',
            'INVALID_JSON' => 'Invalid JSON body',
            'METHOD_NOT_ALLOWED' => 'Method not allowed',
            'COOLDOWN_ACTIVE' => 'Please wait before creating another room',
            'INTERNAL_ERROR' => 'Failed to create room',

            'ROOM_NOT_FOUND' => 'Room not found. Check the code and try again.',
            'ROOM_CODE_REQUIRED' => 'Room code is required',
            'INVALID_ROOM_CODE' => 'Invalid room code format.',
        ];

        $error = $messages[$type] ?? $messages['INTERNAL_ERROR'];
        $payload = ['error' => $error];

        if (isset($context['retry_after'])) {
            $payload['retry_after'] = $context['retry_after'];
        }

        jsonResponse(false, $httpCode, $payload);
    }

?>