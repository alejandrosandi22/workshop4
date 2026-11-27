<?php
require __DIR__ . '/../app/bootstrap.php';

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

$router = new Router();
$router->get('/', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/profile', [ProfileController::class, 'index']);
$router->get('/courses', [CourseController::class, 'index']);
$router->get('/courses/create', [CourseController::class, 'create']);
$router->post('/courses', [CourseController::class, 'store']);
$router->get('/courses/{id}/edit', [CourseController::class, 'edit']);
$router->post('/courses/{id}/update', [CourseController::class, 'update']);
$router->post('/courses/{id}/delete', [CourseController::class, 'destroy']);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = '/' . trim(substr($uri, strlen(BASE_URL)), '/');
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);
