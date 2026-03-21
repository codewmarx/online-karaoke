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

}

?>