<?php

class RoomController
{
    public function show(string $roomCode): void
    {
        $service = new RoomService();

        $room = $service->validateAndGetRoom($roomCode);

        if (!$room) {
            header('Location: ' . BASE_URL);
            exit;
        }

        // make $room available to the view
        require __DIR__ . '/../../pages/room/index.php';
    }
}

?> 