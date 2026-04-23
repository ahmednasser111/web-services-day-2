<?php

namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class Auth
{
    private string $secret;
    private int $expiry;

    public function __construct()
    {
        $jwtConfig = $GLOBALS['config']['jwt'] ?? [];

        $this->secret = (string) ($jwtConfig['secret']);
        $this->expiry = (int) ($jwtConfig['expiry']);
    }

    public function generateToken(int $userId): string
    {
        $payload = [
            'iss' => 'posts-api',
            'sub' => $userId,
            'iat' => time(),
            'exp' => time() + $this->expiry,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function authenticate(): ?array
    {
        $header = $this->getAuthorizationHeader();

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            Response::json(401, false, null, 'Unauthorized: Token not provided');
            return null;
        }

        $token = substr($header, 7); // Remove "Bearer "

        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            $userId = $decoded->sub;

            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('SELECT id, name, email FROM users WHERE id = :id');
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch();

            if (!$user) {
                Response::json(401, false, null, 'Unauthorized: User not found');
                return null;
            }

            return $user;
        } catch (ExpiredException $e) {
            Response::json(401, false, null, 'Unauthorized: Token has expired');
            return null;
        } catch (\Exception $e) {
            Response::json(401, false, null, 'Unauthorized: Invalid token');
            return null;
        }
    }

    private function getAuthorizationHeader(): ?string
    {
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }

        if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                return $headers['Authorization'];
            }
        }

        return null;
    }
}
