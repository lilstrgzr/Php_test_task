<?php

namespace App\Controllers;

use App\Services\AuthService;
use Exception;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function register(): void
    {
        try {
            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            $result = $this
                ->authService
                ->register($data);

            http_response_code(201);

            echo json_encode($result);

        } catch (Exception $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function login(): void
    {
        try {

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            $result = $this
                ->authService
                ->login($data);

            echo json_encode($result);

        } catch (Exception $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}