<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

header('Content-Type: application/json');

$dotenv = Dotenv::createImmutable(
    dirname(__DIR__)
);

$dotenv->load();

$router = require dirname(__DIR__)
    . '/routes/api.php';


$router->dispatch();