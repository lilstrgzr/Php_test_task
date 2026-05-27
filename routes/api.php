<?php

use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\BookController;
use App\Core\Router;

$router = new Router();

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

$router->post('/api/register', [
    AuthController::class,
    'register'
]);

$router->post('/api/login', [
    AuthController::class,
    'login'
]);

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

$router->get('/api/me', [
    UserController::class,
    'profile'
]);

$router->get('/api/users', [
    UserController::class,
    'index'
]);

$router->post('/api/users/access', [
    UserController::class,
    'grantAccess'
]);

$router->get('/api/users/{id}/books', [
    UserController::class,
    'books'
]);

/*
|--------------------------------------------------------------------------
| Books
|--------------------------------------------------------------------------
*/

$router->post('/api/books', [
    BookController::class,
    'create'
]);

$router->get('/api/books', [
    BookController::class,
    'index'
]);

$router->get('/api/books/search', [
    BookController::class,
    'search'
]);

$router->post('/api/books/save-found', [
    BookController::class,
    'saveFound'
]);

$router->get('/api/books/{id}', [
    BookController::class,
    'show'
]);

$router->put('/api/books/{id}', [
    BookController::class,
    'update'
]);

$router->delete('/api/books/{id}', [
    BookController::class,
    'delete'
]);

$router->post('/api/books/{id}/restore', [
    BookController::class,
    'restore'
]);

return $router;