<?php

    declare(strict_types=1);

    $SUPABASE_URL = $_ENV['SUPABASE_URL'] ?? null;
    $SUPABASE_KEY = $_ENV['SUPABASE_SERVICE_ROLE_KEY'] ?? null;

    if (!$SUPABASE_URL || !$SUPABASE_KEY) {
        throw new InvalidArgumentException('Supabase configuration is missing');
    }

    function supabaseRequest(
        string $method, 
        string $endpoint, 
        array $payload = []
    ): array {
        global $SUPABASE_KEY, $SUPABASE_URL;

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $SUPABASE_URL . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'apikey: ' . $SUPABASE_KEY,
                'Authorization: Bearer ' . $SUPABASE_KEY,
                'Prefer: return=representation'
            ],
            CURLOPT_POSTFIELDS => $payload ? json_encode($payload) : null
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false) {
            error_log('Supabase request error: ' . curl_error($ch));
            throw new InvalidArgumentException('Supabase request failed');
        }

        curl_close($ch);

        return[
            'status' => $status,
            'data' => json_decode($response, true)
        ];
    }

?>
 