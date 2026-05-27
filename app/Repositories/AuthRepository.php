<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class AuthRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findUserByToken(
        string $token
    ): ?array {

        $stmt = $this->db->prepare(
            'SELECT u.*
             FROM auth_tokens at
             JOIN users u
                ON u.id = at.user_id
             WHERE at.token = :token
             LIMIT 1'
        );

        $stmt->execute([
            'token' => $token
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }
}