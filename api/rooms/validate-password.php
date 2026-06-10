<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/validator.php';
require_once __DIR__ . '/../../config/response.php';

use App\Services\RoomService;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    handleError('METHOD_NOT_ALLOWED');
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    handleError('INVALID_JSON');
}

try {
    $roomCode = requireString($input, 'room_code');
    $password = optionalString($input, 'password');
} catch (InvalidArgumentException $e) {
    handleError('INVALID_INPUT');
}

$roomService = new RoomService();
$isValid = $roomService->validatePassword($roomCode, $password ?? '');

if (!$isValid) {
    jsonResponse(false, 401, [
        'error' => 'INVALID_PASSWORD'
    ]);
}

jsonResponse(true, 200, [
    'valid' => true
]);