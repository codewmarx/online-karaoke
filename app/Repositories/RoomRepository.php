<?php

require_once __DIR__ . '/../../config/supabase.php';

class RoomRepository
{
    public function findByCode(string $roomCode): ?array
    {
        $response = supabaseRequest(
            'GET',
            '/rest/v1/rooms?room_code=eq.' . urlencode($roomCode) . '&select=*'
        );

        if ($response['status'] >= 400 || empty($response['data'])) {
            return null;
        }

        return $response['data'][0];
    }
}

?>