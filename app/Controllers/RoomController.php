<?php

namespace App\Controllers;

use App\Services\RoomService;
use App\Helpers\Flash;

class RoomController
{
    public function show(string $roomCode): void
    {
        $service = new RoomService();

        $room = $service->validateAndGetRoom($roomCode);

        if (!$room) {
            Flash::set('room_not_found', "Room {$roomCode} does not exist.");
            error_log('FLASH STORED');
            header('Location: ' . BASE_URL);
            exit;
        }

        // make $room available to the view
        require __DIR__ . '/../../pages/room/index.php';
    }
}

?> 