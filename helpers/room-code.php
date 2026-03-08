<?php 
    declare(strict_types=1);

    function generateRoomCode(int $length = 6): string
    {
        return strtoupper(substr(bin2hex(random_bytes(4)), 0, $length));
    }

?>