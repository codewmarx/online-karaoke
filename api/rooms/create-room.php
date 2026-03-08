<?php

    declare(strict_types=1);
 
    require_once __DIR__ . '/../../config/bootstrap.php';
    require_once __DIR__ . '/../../config/app.php';
    require_once BASE_PATH . '/config/supabase.php';
    require_once BASE_PATH . '/config/auth.php';
    require_once BASE_PATH . '/config/response.php';
    require_once BASE_PATH . '/config/validator.php';
    require_once BASE_PATH . '/helpers/rate-limit.php';
    require_once BASE_PATH . '/helpers/room-code.php';

    header('Content-type: application/json');
     
    requireIdentity();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        handleError('METHOD_NOT_ALLOWED');
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        handleError('INVALID_JSON');
    }

    try {
        $roomName = requireString($input, 'room_name');
        $roomCodeInput = optionalString($input, 'room_code');
        $isPrivate = requireBoolean($input, 'is_private');
        $password = $isPrivate ? optionalString($input, 'room_password') : null; 
    } catch (InvalidArgumentException $e) {
        handleError('INTERNAL_ERROR');
    }

    enforceRoomCreationCooldown();
 
    $roomCode = $roomCodeInput && strlen(trim($roomCodeInput)) === 6
        ? strtoupper(trim($roomCodeInput))
        : generateRoomCode(6);

    $roomPasswordHashed = $isPrivate && $password 
        ? password_hash($password, PASSWORD_DEFAULT)
        : null;

    $response = supabaseRequest(
        'POST', 
        '/rest/v1/rooms',
        [
            'room_name' => $roomName,
            'room_code' => $roomCode,
            'is_private' => $isPrivate,
            'room_password' => $roomPasswordHashed
        ]
    );

    if ($response['status'] >= 400) {
        handleError('DUPLICATE_ROOM_CODE');
    }

    markRoomCreated();

    jsonResponse(true, 201, [
        'data' => $response['data'][0] ?? null
    ]);
?>