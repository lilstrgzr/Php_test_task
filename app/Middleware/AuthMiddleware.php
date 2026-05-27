<?php

namespace App\Middleware;

use App\Repositories\AuthRepository;

class AuthMiddleware
{
    public static function handle(): array
    {
        $headers = getallheaders();

        $authorization =
            $headers['Authorization']
            ?? '';

        if (
            !preg_match(
                '/Bearer\s(\S+)/',
                $authorization,
                $matches
            )
        ) {

            self::unauthorized(
                'Token required'
            );
        }

        $token = $matches[1];

        $authRepository =
            new AuthRepository();

        $user =
            $authRepository
                ->findUserByToken(
                    $token
                );

        if (!$user) {

            self::unauthorized(
                'Invalid token'
            );
        }

        return $user;
    }

    private static function unauthorized(
        string $message
    ): never {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => $message
        ]);

        exit;
    }
}