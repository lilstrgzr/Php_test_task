<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class BookRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(
        int $userId,
        string $title,
        string $text
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO books (
                user_id,
                title,
                text
            )
            VALUES (
                :user_id,
                :title,
                :text
            )'
        );

        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'text' => $text
        ]);

        return (int)
            $this->db->lastInsertId();
    }

    public function getUserBooks(
        int $userId
    ): array {
        $stmt = $this->db->prepare(
            'SELECT
                id,
                title
             FROM books
             WHERE user_id = :user_id
             AND deleted_at IS NULL
             ORDER BY id DESC'
        );

        $stmt->execute([
            'user_id' => $userId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function findById(
        int $id,
        int $userId
    ): ?array {
        $stmt = $this->db->prepare(
            'SELECT *
             FROM books
             WHERE id = :id
             AND user_id = :user_id'
        );

        $stmt->execute([
            'id' => $id,
            'user_id' => $userId
        ]);

        $book = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        return $book ?: null;
    }

    public function update(
        int $id,
        int $userId,
        string $title,
        string $text
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE books
             SET
                title = :title,
                text = :text,
                updated_at = NOW()
             WHERE id = :id
             AND user_id = :user_id'
        );

        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'title' => $title,
            'text' => $text
        ]);
    }

    public function delete(
        int $id,
        int $userId
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE books
             SET deleted_at = NOW()
             WHERE id = :id
             AND user_id = :user_id'
        );

        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId
        ]);
    }

    public function restore(
        int $id,
        int $userId
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE books
             SET deleted_at = NULL
             WHERE id = :id
             AND user_id = :user_id'
        );

        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId
        ]);
    }

    public function getBooksByUserId(
        int $userId
    ): array {
        $stmt = $this->db->prepare(
            'SELECT
                id,
                title
             FROM books
             WHERE user_id = :user_id
             AND deleted_at IS NULL
             ORDER BY id DESC'
        );

        $stmt->execute([
            'user_id' => $userId
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}