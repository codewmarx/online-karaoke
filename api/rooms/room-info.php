<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    handleError('METHOD_NOT_ALLOWED');
}

$roomCode = validateRoomCode($_GET['code'] ?? null);

$roomService = new RoomService();
$room = $roomService->getRoomInfo($roomCode);

if (!$room) {
    handleError('ROOM_NOT_FOUND');
}

jsonResponse(true, 200, [
    'data' => $room
]);

?>                                                                                          