<?php

namespace App\Services;

use App\Repositories\BookRepository;

class BookService
{
    private BookRepository $bookRepository;

    public function __construct()
    {
        $this->bookRepository =
            new BookRepository();
    }

    public function createBook(
        int $userId,
        string $title,
        string $text
    ): array {
        $bookId =
            $this->bookRepository
                ->create(
                    $userId,
                    $title,
                    $text
                );

        return [
            'success' => true,
            'book_id' => $bookId
        ];
    }

    public function getBooks(
        int $userId
    ): array {
        $books =
            $this->bookRepository
                ->getUserBooks(
                    $userId
                );

        return [
            'success' => true,
            'books' => $books
        ];
    }

    public function getBook(
        int $id,
        int $userId
    ): array {
        $book =
            $this->bookRepository
                ->findById(
                    $id,
                    $userId
                );

        if (!$book) {
            return [
                'success' => false,
                'message' =>
                    'Book not found'
            ];
        }

        return [
            'success' => true,
            'book' => $book
        ];
    }

    public function updateBook(
        int $id,
        int $userId,
        string $title,
        string $text
    ): array {
        $book =
            $this->bookRepository
                ->findById(
                    $id,
                    $userId
                );

        if (!$book) {
            return [
                'success' => false,
                'message' =>
                    'Book not found'
            ];
        }

        $this->bookRepository
            ->update(
                $id,
                $userId,
                $title,
                $text
            );

        return [
            'success' => true,
            'message' =>
                'Book updated'
        ];
    }

    public function deleteBook(
        int $id,
        int $userId
    ): array {
        $book =
            $this->bookRepository
                ->findById(
                    $id,
                    $userId
                );

        if (!$book) {
            return [
                'success' => false,
                'message' =>
                    'Book not found'
            ];
        }

        $this->bookRepository
            ->delete(
                $id,
                $userId
            );

        return [
            'success' => true,
            'message' =>
                'Book deleted'
        ];
    }

    public function restoreBook(
        int $id,
        int $userId
    ): array {
        $this->bookRepository
            ->restore(
                $id,
                $userId
            );

        return [
            'success' => true,
            'message' =>
                'Book restored'
        ];
    }

    public function searchBooks(
        string $query
    ): array {
        /*
        |--------------------------------------------------------------------------
        | Google Books API
        |--------------------------------------------------------------------------
        */

        $googleUrl =
            'https://www.googleapis.com/books/v1/volumes?q=' .
            urlencode($query);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $googleUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT =>
                'Mozilla/5.0'
        ]);

        $response =
            curl_exec($ch);

        $httpCode =
            curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

        curl_close($ch);

        if (
            $response &&
            $httpCode === 200
        ) {
            $data = json_decode(
                $response,
                true
            );

            $books = [];

            foreach (
                $data['items'] ?? []
                as $item
            ) {
                $volume =
                    $item['volumeInfo']
                    ?? [];

                $books[] = [
                    'id' =>
                        $item['id']
                        ?? null,

                    'title' =>
                        $volume['title']
                        ?? 'No title',

                    'description' =>
                        $volume['description']
                        ?? '',

                    'authors' =>
                        $volume['authors']
                        ?? []
                ];
            }

            return [
                'success' => true,
                'source' => 'google',
                'books' => $books
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Open Library fallback
        |--------------------------------------------------------------------------
        */

        $openLibraryUrl =
            'https://openlibrary.org/search.json?q=' .
            urlencode($query);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $openLibraryUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT =>
                'Mozilla/5.0'
        ]);

        $response =
            curl_exec($ch);

        $httpCode =
            curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

        curl_close($ch);

        if (
            !$response ||
            $httpCode !== 200
        ) {
            return [
                'success' => false,
                'message' =>
                    'Book search unavailable'
            ];
        }

        $data = json_decode(
            $response,
            true
        );

        $books = [];

        foreach (
            $data['docs'] ?? []
            as $item
        ) {
            $books[] = [
                'id' =>
                    $item['key']
                    ?? null,

                'title' =>
                    $item['title']
                    ?? 'No title',

                'description' =>
                    implode(
                        ', ',
                        $item['author_name']
                        ?? []
                    ),

                'authors' =>
                    $item['author_name']
                    ?? []
            ];
        }

        return [
            'success' => true,
            'source' => 'open_library',
            'books' => array_slice(
                $books,
                0,
                10
            )
        ];
    }

    public function saveFoundBook(
        int $userId,
        string $title,
        string $description
    ): array {
        $bookId =
            $this->bookRepository
                ->create(
                    $userId,
                    $title,
                    $description
                );

        return [
            'success' => true,
            'book_id' => $bookId
        ];
    }
    public function getUserBooks(
    int $requestUserId,
    int $ownerUserId
): array {
    $userRepository =
        new \App\Repositories\UserRepository();

    $hasAccess =
        $userRepository
            ->hasLibraryAccess(
                $ownerUserId,
                $requestUserId
            );

    /*
    |--------------------------------------------------------------------------
    | Access denied
    |--------------------------------------------------------------------------
    */

    if (
        !$hasAccess
        && $requestUserId
            !== $ownerUserId
    ) {
        return [
            'success' => false,
            'message' =>
                'Access denied'
        ];
    }

    $books =
        $this->bookRepository
            ->getUserBooks(
                $ownerUserId
            );

    return [
        'success' => true,
        'books' => $books
        ];
    }
}