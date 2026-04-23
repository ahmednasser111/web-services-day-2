<?php

namespace App\Controllers;

use App\Auth;
use App\Models\User;
use App\Response;
use App\Validator;

class AuthController
{
    private User $user;
    private Auth $auth;

    public function __construct()
    {
        $this->user = new User();
        $this->auth = new Auth();
    }

    public function register(): void
    {
        $data = $this->getRequestBody();
        $validator = new Validator();

        if (!$validator->validate($data, [
            'name'     => 'required|min:2|max:100',
            'email'    => 'required',
            'password' => 'required|min:6',
        ])) {
            Response::json(422, false, null, 'Validation Failed', $validator->getErrors());
            return;
        }

        if ($this->user->findByEmail($data['email'])) {
            Response::json(422, false, null, 'Validation Failed', [
                'email' => ['The email has already been taken.'],
            ]);
            return;
        }

        $user = $this->user->create($data['name'], $data['email'], $data['password']);
        $token = $this->auth->generateToken($user['id']);

        Response::json(201, true, [
            'user'  => $user,
            'token' => $token,
        ], 'User registered successfully');
    }

    public function login(): void
    {
        $data = $this->getRequestBody();
        $validator = new Validator();

        if (!$validator->validate($data, [
            'email'    => 'required',
            'password' => 'required',
        ])) {
            Response::json(422, false, null, 'Validation Failed', $validator->getErrors());
            return;
        }

        $user = $this->user->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            Response::json(401, false, null, 'Invalid email or password');
            return;
        }

        $token = $this->auth->generateToken($user['id']);

        Response::json(200, true, [
            'user'  => [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
            ],
            'token' => $token,
        ], 'Login successful');
    }

    private function getRequestBody(): array
    {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
}
