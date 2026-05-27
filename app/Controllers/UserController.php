<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\UserService;

class UserController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService =
            new UserService();
    }

    public function profile(): void
    {
        $user =
            AuthMiddleware::handle();

        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'login' => $user['login']
            ]
        ]);
    }

    public function index(): void
    {
        AuthMiddleware::handle();

        $users =
            $this->userService
                ->getUsers();

        echo json_encode([
            'success' => true,
            'users' => $users
        ]);
    }

    public function grantAccess(): void
    {
        $currentUser =
            AuthMiddleware::handle();

        $data = json_decode(
            file_get_contents(
                'php://input'
            ),
            true
        );

        $userId =
            (int)($data['user_id'] ?? 0);

        $result =
            $this->userService
                ->grantLibraryAccess(
                    $currentUser['id'],
                    $userId
                );

        if (!$result['success']) {
            http_response_code(400);
        }

        echo json_encode($result);
    }

    public function books(
        int $id
    ): void {
        $currentUser =
            AuthMiddleware::handle();

        $result =
            $this->userService
                ->getUserBooks(
                    $id,
                    $currentUser['id']
                );

        if (!$result['success']) {
            http_response_code(403);
        }

        echo json_encode($result);
    }
}