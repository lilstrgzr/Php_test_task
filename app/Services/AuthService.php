<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Exception;

class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function register(array $data): array
    {
        $login = trim($data['login'] ?? '');
        $password = $data['password'] ?? '';
        $confirmation =
            $data['password_confirmation'] ?? '';

        if (
            !$login ||
            !$password ||
            !$confirmation
        ) {
            throw new Exception(
                'All fields are required'
            );
        }

        if ($password !== $confirmation) {
            throw new Exception(
                'Passwords do not match'
            );
        }

        $existingUser =
            $this->users->findByLogin($login);

        if ($existingUser) {
            throw new Exception(
                'User already exists'
            );
        }

        $hashedPassword =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        $userId = $this->users->create(
            $login,
            $hashedPassword
        );

        $token = bin2hex(
            random_bytes(32)
        );

        $this->users->saveToken(
            $userId,
            $token
        );

        return [
            'success' => true,
            'token' => $token
        ];
    }

    public function login(array $data): array
    {
        $login = trim($data['login'] ?? '');
        $password = $data['password'] ?? '';

        if (!$login || !$password) {
            throw new Exception(
                'Login and password required'
            );
        }

        $user = $this
            ->users
            ->findByLogin($login);

        if (!$user) {
            throw new Exception(
                'Invalid credentials'
            );
        }

        if (
            !password_verify(
                $password,
                $user['password']
            )
        ) {
            throw new Exception(
                'Invalid credentials'
            );
        }

        $token = bin2hex(
            random_bytes(32)
        );

        $this->users->saveToken(
            $user['id'],
            $token
        );

        return [
            'success' => true,
            'token' => $token
        ];
    }
}