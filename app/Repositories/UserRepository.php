<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByLogin(
        string $login
    ): ?array {
        $stmt = $this->db->prepare(
            'SELECT *
             FROM users
             WHERE login = :login'
        );

        $stmt->execute([
            'login' => $login
        ]);

        $user = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $user ?: null;
    }

    public function findById(
        int $id
    ): ?array {
        $stmt = $this->db->prepare(
            'SELECT id, login
             FROM users
             WHERE id = :id'
        );

        $stmt->execute([
            'id' => $id
        ]);

        $user = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $user ?: null;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, login
             FROM users
             ORDER BY id ASC'
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function create(
        string $login,
        string $password
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO users (
                login,
                password
            )
            VALUES (
                :login,
                :password
            )'
        );

        $stmt->execute([
            'login' => $login,
            'password' => $password
        ]);

        return (int)
            $this->db->lastInsertId();
    }

    public function saveToken(
        int $userId,
        string $token
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO auth_tokens (
                user_id,
                token
            )
            VALUES (
                :user_id,
                :token
            )'
        );

        $stmt->execute([
            'user_id' => $userId,
            'token' => $token
        ]);
    }

    public function grantLibraryAccess(
        int $ownerId,
        int $userId
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO library_access (
                owner_id,
                guest_id
            )
            VALUES (
                :owner_id,
                :guest_id
            )'
        );

        $stmt->execute([
            'owner_id' => $ownerId,
            'guest_id' => $userId
        ]);
    }

    public function hasLibraryAccess(
        int $ownerId,
        int $userId
    ): bool {
        $stmt = $this->db->prepare(
            'SELECT id
             FROM library_access
             WHERE owner_id = :owner_id
             AND guest_id = :guest_id'
        );

        $stmt->execute([
            'owner_id' => $ownerId,
            'guest_id' => $userId
        ]);

        return (bool)
            $stmt->fetch();
    }

    public function canViewLibrary(
        int $ownerId,
        int $guestId
    ): bool {
        $stmt = $this->db->prepare(
            'SELECT id
             FROM library_access
             WHERE owner_id = :owner_id
             AND guest_id = :guest_id'
        );

        $stmt->execute([
            'owner_id' => $ownerId,
            'guest_id' => $guestId
        ]);

        return (bool)
            $stmt->fetch();
    }
}