<?php 

class RoomService
{
    private RoomRepository $repository;

    public function __construct()
    {
        $this->repository = new RoomRepository();
    }

    public function validateAndGetRoom(string $roomCode): ?array
    {
        if (strlen($roomCode) !== 6) {
            return null;
        }

        $room = $this->repository->findByCode($roomCode);
 
        if (!$room) {
            return null;
        }

        return $room;
    }

    public function findRoomInfoByCode(string $roomCode): ?array
    {
        $response = supabaseRequest(
            'GET',
            '/rest/v1/rooms?room_code=eq.' . urlencode($roomCode) . '&select=room_code,room_password',
        );

        if ($response['status'] >= 400 || empty($response['data'])) {
            return null;
        }

        return $response['data'][0];
    }
}

?>