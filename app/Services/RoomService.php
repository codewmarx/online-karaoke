<?php 

class RoomService
{
    private RoomRepository $repository;

    public function __construct(?RoomRepository $repository = null)
    {
        $this->repository = $repository ?? new RoomRepository();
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

    public function getRoomInfo(string $roomCode): ?array
    {
        if (!preg_match('/^[A-Z0-9]{6}$/', $roomCode)) {
            return null;
        }

        $room = $this->repository->findRoomInfoByCode($roomCode);

        if (!$room) {
            return null;
        }

        return [
            'room_code' => $room['room_code'],
            'has_password' => !empty($room['room_password']),
        ];
    }

}

?>