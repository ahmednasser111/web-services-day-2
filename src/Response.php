<?php

namespace App;

class Response
{
    public static function json(int $statusCode, bool $success, mixed $data = null, string $message = '', array $errors = []): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        $body = [
            'success' => $success,
            'message' => $message,
        ];

        if ($success && $data !== null) {
            $body['data'] = $data;
        }

        if (!$success && !empty($errors)) {
            $body['errors'] = $errors;
        }

        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
