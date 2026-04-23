<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router;
use App\Controllers\PostController;
use App\Controllers\AuthController;

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$uri = rtrim($uri, '/') ?: '/';

$router = new Router();

$apiPrefix = '/api/v1';

$router->post($apiPrefix . '/register', [AuthController::class, 'register']);
$router->post($apiPrefix . '/login',    [AuthController::class, 'login']);

$router->get($apiPrefix . '/posts',      [PostController::class, 'index']);
$router->get($apiPrefix . '/posts/{id}', [PostController::class, 'show']);
$router->post($apiPrefix . '/posts',     [PostController::class, 'store', true]);
$router->put($apiPrefix . '/posts/{id}', [PostController::class, 'update', true]);
$router->delete($apiPrefix . '/posts/{id}', [PostController::class, 'destroy', true]);

$router->resolve($method, $uri);
