<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/supabase.php';
require_once __DIR__ . '/../../config/response.php';
require_once __DIR__ . '/../../config/validator.php';

header('Content-Type: application/json');

/**
 * This endpoint is used to get the room info, such as whether the room is password protected.
 */

/**
 * only allow GET requests to this endpoint, since we're just fetching data. 
 */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    handleError('METHOD_NOT_ALLOWED');
}

$roomCode = $_GET['code'] ?? null;

/**
 * validate the room code, it should be a 6 character string. 
 */
if (!$roomCode || strlen($roomCode) !==  6) {
    handleError('INVALID_ROOM_CODE');
}

/**
 * fetch the room info from the database, we only need to select the room code and whether the room is password protected. 
 */
$response = supabaseRequest(
    'GET',
    '/rest/v1/rooms?room_code=eq.' . $roomCode . '&select=room_code,room_password',
);

if ($response['status'] >= 400) {
    handleError('INTERNAL_ERROR');
}

$room = $response['data'][0] ?? null;

/**
 * if the room doesn't exist, we return a 404 error. 
 */
if (!$room) {
    jsonResponse(false, 404, [
        'message' => 'Room not found',
    ]);
}

/**
 * we only expose what the frontend needs, which is the room code and whether the room is password protected
 */
$hasPassword = !empty($room['room_password']);

jsonResponse(true, 200, [
    'data' => [
        'room_code' => $room['room_code'],
        'has_password' => $hasPassword,
    ]
]);

?>                                                                                          