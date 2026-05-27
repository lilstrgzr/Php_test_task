<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\BookRepository;

class UserService
{
    private UserRepository $userRepository;
    private BookRepository $bookRepository;

    public function __construct()
    {
        $this->userRepository =
            new UserRepository();

        $this->bookRepository =
            new BookRepository();
    }

    public function getUsers(): array
    {
        return $this->userRepository
            ->getAll();
    }

    public function getUserById(
        int $id
    ): ?array {
        return $this->userRepository
            ->findById($id);
    }

    public function grantLibraryAccess(
        int $ownerId,
        int $userId
    ): array {
        $user = $this->userRepository
            ->findById($userId);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        if ($ownerId === $userId) {
            return [
                'success' => false,
                'message' =>
                    'Cannot grant access to yourself'
            ];
        }

        $hasAccess =
            $this->userRepository
                ->hasLibraryAccess(
                    $ownerId,
                    $userId
                );

        if ($hasAccess) {
            return [
                'success' => false,
                'message' =>
                    'Access already granted'
            ];
        }

        $this->userRepository
            ->grantLibraryAccess(
                $ownerId,
                $userId
            );

        return [
            'success' => true,
            'message' =>
                'Library access granted'
        ];
    }

    public function getUserBooks(
        int $ownerId,
        int $currentUserId
    ): array {
        $owner = $this->userRepository
            ->findById($ownerId);

        if (!$owner) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        $hasAccess =
            $this->userRepository
                ->canViewLibrary(
                    $ownerId,
                    $currentUserId
                );

        if (
            !$hasAccess
            && $ownerId !== $currentUserId
        ) {
            return [
                'success' => false,
                'message' =>
                    'Access denied'
            ];
        }

        $books =
            $this->bookRepository
                ->getBooksByUserId(
                    $ownerId
                );

        return [
            'success' => true,
            'books' => $books
        ];
    }
}