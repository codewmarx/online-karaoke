<?php

    declare(strict_types=1);

    function jsonResponse(
        bool $success,
        int $statusCode,
        array $data = []
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        $response = array_merge(
            ['success' => $success],
            $data
        );

        $json = json_encode($response, JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            http_response_code(500);
            echo '{"success":false, "error":"JSON encoding failed"}';
            exit;
        }

        echo $json;
        exit;
    }

?>