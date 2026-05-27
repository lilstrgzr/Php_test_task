<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\BookService;

class BookController
{
    private BookService $bookService;

    public function __construct()
    {
        $this->bookService =
            new BookService();
    }

    public function create(): void
    {
        $user =
            AuthMiddleware::handle();

        /*
        |--------------------------------------------------------------------------
        | Multipart form-data
        |--------------------------------------------------------------------------
        */

        $title =
            trim(
                $_POST['title']
                ?? ''
            );

        $text =
            trim(
                $_POST['text']
                ?? ''
            );

        /*
        |--------------------------------------------------------------------------
        | JSON fallback
        |--------------------------------------------------------------------------
        */

        if (empty($title)) {
            $input =
                json_decode(
                    file_get_contents(
                        'php://input'
                    ),
                    true
                );

            $title =
                trim(
                    $input['title']
                    ?? ''
                );

            $text =
                trim(
                    $input['text']
                    ?? ''
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate title
        |--------------------------------------------------------------------------
        */

        if (empty($title)) {
            http_response_code(
                422
            );

            echo json_encode([
                'success' => false,
                'message' =>
                    'Title required'
            ]);

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | TXT file upload
        |--------------------------------------------------------------------------
        */

        if (
            empty($text)
            && isset($_FILES['file'])
            && $_FILES['file']['error']
                === UPLOAD_ERR_OK
        ) {
            $file =
                $_FILES['file'];

            $extension =
                strtolower(
                    pathinfo(
                        $file['name'],
                        PATHINFO_EXTENSION
                    )
                );

            if (
                $extension !== 'txt'
            ) {
                http_response_code(
                    422
                );

                echo json_encode([
                    'success' => false,
                    'message' =>
                        'Only txt files allowed'
                ]);

                return;
            }

            $rawText =
                file_get_contents(
                    $file['tmp_name']
                );

            /*
            |--------------------------------------------------------------------------
            | Encoding normalize
            |--------------------------------------------------------------------------
            */

            $encoding =
                mb_detect_encoding(
                    $rawText,
                    [
                        'UTF-8',
                        'UTF-16',
                        'UTF-16LE',
                        'UTF-16BE',
                        'Windows-1251',
                        'ASCII'
                    ],
                    true
                );

            if (
                $encoding
                && $encoding
                    !== 'UTF-8'
            ) {
                $rawText =
                    mb_convert_encoding(
                        $rawText,
                        'UTF-8',
                        $encoding
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Remove BOM
            |--------------------------------------------------------------------------
            */

            $rawText =
                preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $rawText
                );

            $text =
                trim(
                    $rawText
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate text
        |--------------------------------------------------------------------------
        */

        if (empty($text)) {
            http_response_code(
                422
            );

            echo json_encode([
                'success' => false,
                'message' =>
                    'Text or txt file required'
            ]);

            return;
        }

        $result =
            $this->bookService
                ->createBook(
                    $user['id'],
                    $title,
                    $text
                );

        echo json_encode(
            $result
        );
    }

    public function index(): void
    {
        $user =
            AuthMiddleware::handle();

        $result =
            $this->bookService
                ->getBooks(
                    $user['id']
                );

        echo json_encode(
            $result
        );
    }

    public function show(
        int $id
    ): void {
        $user =
            AuthMiddleware::handle();

        $result =
            $this->bookService
                ->getBook(
                    $id,
                    $user['id']
                );

        echo json_encode(
            $result
        );
    }

    public function update(
        int $id
    ): void {
        $user =
            AuthMiddleware::handle();

        $data =
            json_decode(
                file_get_contents(
                    'php://input'
                ),
                true
            );

        $result =
            $this->bookService
                ->updateBook(
                    $id,
                    $user['id'],
                    $data['title']
                    ?? '',
                    $data['text']
                    ?? ''
                );

        echo json_encode(
            $result
        );
    }

    public function delete(
        int $id
    ): void {
        $user =
            AuthMiddleware::handle();

        $result =
            $this->bookService
                ->deleteBook(
                    $id,
                    $user['id']
                );

        echo json_encode(
            $result
        );
    }

    public function restore(
        int $id
    ): void {
        $user =
            AuthMiddleware::handle();

        $result =
            $this->bookService
                ->restoreBook(
                    $id,
                    $user['id']
                );

        echo json_encode(
            $result
        );
    }

    public function userBooks(
        int $id
    ): void {
        $user =
            AuthMiddleware::handle();

        $result =
            $this->bookService
                ->getUserBooks(
                    $user['id'],
                    $id
                );

        echo json_encode(
            $result
        );
    }

    public function search(): void
    {
        AuthMiddleware::handle();

        $query =
            trim(
                $_GET['q']
                ?? ''
            );

        $result =
            $this->bookService
                ->searchBooks(
                    $query
                );

        echo json_encode(
            $result
        );
    }

    public function saveFound(): void
    {
        $user =
            AuthMiddleware::handle();

        $data =
            json_decode(
                file_get_contents(
                    'php://input'
                ),
                true
            );

        $result =
            $this->bookService
                ->saveFoundBook(
                    $user['id'],
                    $data['title']
                    ?? '',
                    $data['description']
                    ?? ''
                );

        echo json_encode(
            $result
        );
    }
}